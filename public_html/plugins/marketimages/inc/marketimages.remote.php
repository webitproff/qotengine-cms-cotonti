<?php
/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.remote.php
 *
 * Path:     plugins/marketimages/inc/marketimages.remote.php
 * Purpose:  Safe download of an image by URL (used only by the edit form of a market item, AJAX action "upload_url").
 *           The server never trusts the URL, the DNS answer, the redirects, the headers or the content type:
 *             - only http(s), no user:password@, only the ports 80 / 443, no IP literals in private / reserved ranges;
 *             - the host is resolved by us, EVERY address must be public (IPv4, IPv6, IPv4-mapped, NAT64, 6to4, Teredo);
 *               curl is then pinned to the checked address (CURLOPT_RESOLVE), so a second DNS answer cannot redirect it (DNS rebinding);
 *             - redirects are followed by hand (max 3) and each hop goes through the same checks; HTTPS -> HTTP downgrade is refused;
 *             - environment proxies are switched off (they would bypass the pinning); TLS certificates are verified;
 *             - no compression is requested; the body is written to a private temp file and the transfer is aborted as soon as
 *               it exceeds the size limit (also by Content-Length); total time and connect time are limited;
 *             - the result is only a file on disk: its format is decided later by cot_marketimages_ingest() from the magic bytes,
 *               decoded and re-encoded to WebP (the downloaded bytes are never published as they are).
 *
 * Source and updates   https://github.com/webitproff/marketimages-cotonti
 *
 * Date: Dec 3, 2026
 *
 * @package marketimages
 * @version 1.1.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

/**
 * Is the setting "upload by URL" on and is cURL available?
 */
function cot_marketimages_remote_enabled(): bool
{
    return (int) cot_marketimages_cfg('url_upload', 1) === 1 && function_exists('curl_init');
}

/**
 * Compares the first $bits bits of two packed addresses.
 */
function cot_marketimages_ip_in(string $bin, string $net, int $bits): bool
{
    if (strlen($bin) !== strlen($net)) {
        return false;
    }
    $bytes = intdiv($bits, 8);
    if ($bytes > 0 && substr($bin, 0, $bytes) !== substr($net, 0, $bytes)) {
        return false;
    }
    $rest = $bits % 8;
    if ($rest === 0) {
        return true;
    }
    $mask = (0xFF << (8 - $rest)) & 0xFF;
    return (ord($bin[$bytes]) & $mask) === (ord($net[$bytes]) & $mask);
}

/**
 * True only for a globally routable unicast address. Anything else (private, loopback, link-local, CGNAT, documentation,
 * multicast, reserved, and IPv6 forms that embed an IPv4 address that is not public) is refused.
 */
function cot_marketimages_ip_public(string $ip): bool
{
    $bin = @inet_pton($ip);
    if ($bin === false) {
        return false;
    }

    if (strlen($bin) === 4) {
        $blocked = [
            ['0.0.0.0', 8], ['10.0.0.0', 8], ['100.64.0.0', 10], ['127.0.0.0', 8], ['169.254.0.0', 16],
            ['172.16.0.0', 12], ['192.0.0.0', 24], ['192.0.2.0', 24], ['192.88.99.0', 24], ['192.168.0.0', 16],
            ['198.18.0.0', 15], ['198.51.100.0', 24], ['203.0.113.0', 24], ['224.0.0.0', 4], ['240.0.0.0', 4],
        ];
        foreach ($blocked as [$net, $bits]) {
            if (cot_marketimages_ip_in($bin, (string) inet_pton($net), $bits)) {
                return false;
            }
        }
        return (bool) filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
    }

    // IPv6. Forms that carry an IPv4 address: judge by that address.
    $embedded = null;
    if (cot_marketimages_ip_in($bin, (string) inet_pton('::ffff:0:0'), 96)) {          // IPv4-mapped
        $embedded = substr($bin, 12, 4);
    } elseif (cot_marketimages_ip_in($bin, (string) inet_pton('64:ff9b::'), 96)) {     // NAT64
        $embedded = substr($bin, 12, 4);
    } elseif (cot_marketimages_ip_in($bin, (string) inet_pton('2002::'), 16)) {        // 6to4
        $embedded = substr($bin, 2, 4);
    } elseif (cot_marketimages_ip_in($bin, (string) inet_pton('::'), 96)) {            // IPv4-compatible, :: and ::1
        return false;
    }
    if ($embedded !== null) {
        return cot_marketimages_ip_public((string) inet_ntop($embedded));
    }

    $blocked6 = [
        ['::', 8], ['100::', 64], ['2001::', 32], ['2001:2::', 48], ['2001:10::', 28], ['2001:db8::', 32],
        ['fc00::', 7], ['fe80::', 10], ['fec0::', 10], ['ff00::', 8],
    ];
    foreach ($blocked6 as [$net, $bits]) {
        if (cot_marketimages_ip_in($bin, (string) inet_pton($net), $bits)) {
            return false;
        }
    }
    // only the global unicast block 2000::/3 is routable
    return cot_marketimages_ip_in($bin, (string) inet_pton('2000::'), 3);
}

/**
 * Resolves a host name to all of its IPv4 / IPv6 addresses (an IP literal is returned as it is).
 *
 * @return string[]
 */
function cot_marketimages_remote_resolve(string $host): array
{
    $bare = trim($host, '[]');
    if (filter_var($bare, FILTER_VALIDATE_IP)) {
        return [$bare];
    }
    $ips = [];
    foreach ([DNS_A => 'ip', DNS_AAAA => 'ipv6'] as $type => $field) {
        $recs = @dns_get_record($host, $type);
        foreach ((array) $recs as $r) {
            if (!empty($r[$field])) {
                $ips[] = (string) $r[$field];
            }
        }
    }
    return array_values(array_unique($ips));
}

/**
 * Parses and checks a URL. Returns the parts needed for the request or an error code.
 *
 * @param array{ports?:int[],resolver?:callable,ip_check?:callable,allow_http?:bool} $opts (resolver / ip_check / ports exist for tests)
 * @return array{ok:true,url:string,scheme:string,host:string,port:int,ip:string}|array{ok:false,error:string}
 */
function cot_marketimages_remote_check_url(string $url, array $opts = []): array
{
    $opts += [
        'ports' => [80, 443],
        'resolver' => 'cot_marketimages_remote_resolve',
        'ip_check' => 'cot_marketimages_ip_public',
        'allow_http' => (int) cot_marketimages_cfg('url_http', 0) === 1,
    ];
    $bad = static fn(string $e): array => ['ok' => false, 'error' => $e];

    $url = trim($url);
    if ($url === '' || strlen($url) > 2048 || preg_match('/[\x00-\x20\x7F\\\\]/', $url)) {
        return $bad('url_bad');
    }
    $p = parse_url($url);
    if (!is_array($p) || empty($p['host']) || empty($p['scheme'])) {
        return $bad('url_bad');
    }
    $scheme = strtolower((string) $p['scheme']);
    if ($scheme !== 'https' && !($scheme === 'http' && $opts['allow_http'])) {
        return $bad($scheme === 'http' ? 'url_http' : 'url_bad');
    }
    if (isset($p['user']) || isset($p['pass'])) {
        return $bad('url_bad');
    }
    $port = (int) ($p['port'] ?? ($scheme === 'https' ? 443 : 80));
    if (!in_array($port, $opts['ports'], true)) {
        return $bad('url_port');
    }
    $host = strtolower(rtrim((string) $p['host'], '.'));
    if ($host === '' || strlen($host) > 253 || preg_match('/[^a-z0-9.\-:\[\]]/', $host)) {
        // IDN hosts must be sent in punycode; anything else is not a valid host name
        return $bad('url_bad');
    }
    if ($host === 'localhost' || str_ends_with($host, '.localhost') || str_ends_with($host, '.local') || str_ends_with($host, '.internal')) {
        return $bad('url_private');
    }
    // decimal / octal / hex IPv4 tricks ("2130706433", "0x7f.1") are not valid names for us
    // (a real top-level domain is never numeric and never starts with 0x)
    if (!str_contains($host, ':') && !filter_var($host, FILTER_VALIDATE_IP) && preg_match('/(^|\.)(0x[0-9a-f]*|[0-9]+)$/', $host)) {
        return $bad('url_bad');
    }

    $ips = (array) call_user_func($opts['resolver'], $host);
    if (!$ips) {
        return $bad('url_dns');
    }
    foreach ($ips as $ip) {
        if (!call_user_func($opts['ip_check'], (string) $ip)) {
            return $bad('url_private');
        }
    }

    return ['ok' => true, 'url' => $url, 'scheme' => $scheme, 'host' => $host, 'port' => $port, 'ip' => (string) $ips[0]];
}

/**
 * Downloads an image by URL into a private temporary file.
 * On success the caller owns the file and MUST delete it.
 *
 * @param array<string, mixed> $opts max_bytes, timeout, ports, resolver, ip_check, allow_http (the last three for tests only)
 * @return array{ok:true,path:string,name:string,bytes:int}|array{ok:false,error:string,args?:array}
 */
function cot_marketimages_remote_fetch(string $url, array $opts = []): array
{
    $opts += ['max_bytes' => cot_marketimages_max_bytes(), 'timeout' => 20, 'max_redirects' => 3];
    if (!function_exists('curl_init')) {
        return ['ok' => false, 'error' => 'url_nocurl'];
    }
    $checkOpts = array_intersect_key($opts, array_flip(['ports', 'resolver', 'ip_check', 'allow_http']));
    $maxBytes = (int) $opts['max_bytes'];
    $deadline = microtime(true) + (float) $opts['timeout'];

    $tmp = @tempnam(sys_get_temp_dir(), 'mimurl_');
    if ($tmp === false) {
        return ['ok' => false, 'error' => 'save_failed'];
    }
    @chmod($tmp, 0600);
    $drop = static function () use ($tmp): void {
        if (is_file($tmp)) {
            @unlink($tmp);
        }
    };

    $current = $url;
    $startScheme = '';
    for ($hop = 0; $hop <= (int) $opts['max_redirects']; $hop++) {
        $chk = cot_marketimages_remote_check_url($current, $checkOpts);
        if (!$chk['ok']) {
            $drop();
            return ['ok' => false, 'error' => $chk['error']];
        }
        if ($startScheme === '') {
            $startScheme = $chk['scheme'];
        } elseif ($startScheme === 'https' && $chk['scheme'] !== 'https') {
            $drop();
            return ['ok' => false, 'error' => 'url_redirect'];
        }
        $left = $deadline - microtime(true);
        if ($left < 1) {
            $drop();
            return ['ok' => false, 'error' => 'url_timeout'];
        }

        $fh = @fopen($tmp, 'wb');
        if (!$fh) {
            $drop();
            return ['ok' => false, 'error' => 'save_failed'];
        }
        $written = 0;
        $tooBig = false;
        $location = '';
        $contentType = '';
        $ipForCurl = str_contains($chk['ip'], ':') ? '[' . $chk['ip'] . ']' : $chk['ip'];

        $ch = curl_init($chk['url']);
        curl_setopt_array($ch, [
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_RESOLVE => [$chk['host'] . ':' . $chk['port'] . ':' . $ipForCurl],
            CURLOPT_PROXY => '',
            CURLOPT_NOPROXY => '*',
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => (int) max(2, ceil($left)),
            CURLOPT_HTTPGET => true,
            CURLOPT_FAILONERROR => false,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; marketimages-fetch)',
            CURLOPT_HTTPHEADER => ['Accept: image/*', 'Connection: close'],
            CURLOPT_COOKIEFILE => '',          // no cookie jar, nothing is sent from the outside
            CURLOPT_HEADERFUNCTION => static function ($c, string $line) use (&$location, &$contentType, &$tooBig, $maxBytes): int {
                if (stripos($line, 'Location:') === 0) {
                    $location = trim(substr($line, 9));
                } elseif (stripos($line, 'Content-Type:') === 0) {
                    $contentType = trim(substr($line, 13));
                } elseif (stripos($line, 'Content-Length:') === 0 && (int) trim(substr($line, 15)) > $maxBytes) {
                    $tooBig = true;
                    return 0;                   // abort before the body
                }
                return strlen($line);
            },
            CURLOPT_WRITEFUNCTION => static function ($c, string $chunk) use ($fh, &$written, &$tooBig, $maxBytes): int {
                $written += strlen($chunk);
                if ($written > $maxBytes) {
                    $tooBig = true;
                    return 0;
                }
                return (int) fwrite($fh, $chunk) === strlen($chunk) ? strlen($chunk) : 0;
            },
        ]);
        curl_exec($ch);
        $errno = curl_errno($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        fclose($fh);

        if ($tooBig) {
            $drop();
            return ['ok' => false, 'error' => 'too_large_cfg', 'args' => [(int) round($maxBytes / 1048576)]];
        }
        if ($code >= 300 && $code < 400 && $location !== '') {
            // resolve a relative Location against the current URL, then run all checks again on the next round
            $next = $location;
            if (!preg_match('~^https?://~i', $next)) {
                $base = parse_url($chk['url']);
                $origin = $base['scheme'] . '://' . $base['host'] . (isset($base['port']) ? ':' . $base['port'] : '');
                if (str_starts_with($next, '//')) {
                    $next = $base['scheme'] . ':' . $next;
                } elseif (str_starts_with($next, '/')) {
                    $next = $origin . $next;
                } else {
                    $dir = preg_replace('~/[^/]*$~', '/', (string) ($base['path'] ?? '/'));
                    $next = $origin . $dir . $next;
                }
            }
            $current = $next;
            continue;
        }
        if ($errno !== 0) {
            $drop();
            return ['ok' => false, 'error' => in_array($errno, [CURLE_OPERATION_TIMEDOUT], true) ? 'url_timeout' : 'url_fetch'];
        }
        if ($code !== 200) {
            $drop();
            return ['ok' => false, 'error' => 'url_http_code', 'args' => [$code]];
        }
        if ($written < 1) {
            $drop();
            return ['ok' => false, 'error' => 'no_file'];
        }

        return ['ok' => true, 'path' => $tmp, 'name' => cot_marketimages_remote_name($chk['url'], $contentType), 'bytes' => $written];
    }

    $drop();
    return ['ok' => false, 'error' => 'url_redirect'];
}

/**
 * A harmless file name for the downloaded file: only a plain image extension is kept, the rest is replaced.
 * (The name is only validated by cot_marketimages_ingest(); it never becomes a path.)
 */
function cot_marketimages_remote_name(string $url, string $contentType = ''): string
{
    $path = (string) parse_url($url, PHP_URL_PATH);
    $base = basename(str_replace('\\', '/', rawurldecode($path)));
    $ext = strtolower((string) pathinfo($base, PATHINFO_EXTENSION));
    $whitelist = array_keys(cot_marketimages_formats()['whitelist']);
    if (!in_array($ext, $whitelist, true)) {
        $map = ['jpeg' => 'jpg', 'png' => 'png', 'gif' => 'gif', 'webp' => 'webp', 'avif' => 'avif', 'bmp' => 'bmp'];
        $ext = 'jpg';
        foreach ($map as $needle => $e) {
            if (stripos($contentType, $needle) !== false) {
                $ext = $e;
                break;
            }
        }
    }
    return 'remote-image.' . $ext;
}

/**
 * Handles the "upload by URL" request for the item being EDITED (itemId > 0). Returns the same structure as
 * cot_marketimages_ingest().
 *
 * @param array<string, mixed> $fetchOpts passed to cot_marketimages_remote_fetch() (tests only)
 * @return array<string, mixed>
 */
function cot_marketimages_handle_url(int $itemId, string $typeCode, string $url, array $fetchOpts = []): array
{
    if (!cot_marketimages_remote_enabled()) {
        return ['ok' => false, 'error' => 'url_disabled'];
    }
    if ($itemId < 1) {
        // the add form (draft) does not get this feature
        return ['ok' => false, 'error' => 'url_edit_only'];
    }
    if (!isset(cot_marketimages_types()[$typeCode])) {
        return ['ok' => false, 'error' => 'bad_type'];
    }
    if (!cot_marketimages_remote_rate_ok((int) (Cot::$usr['id'] ?? 0))) {
        return ['ok' => false, 'error' => 'rate'];
    }
    // a download is expensive: refuse early when a multi-image type is already full (the ingest checks it again)
    $max = cot_marketimages_type_max(cot_marketimages_types()[$typeCode]);
    if ($max > 1) {
        $have = 0;
        foreach (cot_marketimages_scope_rows($itemId, '') as $r) {
            $have += $r['mim_type'] === $typeCode ? 1 : 0;
        }
        if ($have >= $max) {
            return ['ok' => false, 'error' => 'quota', 'args' => [$max]];
        }
    }

    $got = cot_marketimages_remote_fetch($url, $fetchOpts);
    if (!$got['ok']) {
        return $got;
    }
    try {
        return cot_marketimages_ingest($itemId, $typeCode, $got['path'], $got['name'], ['check_rate' => true]);
    } finally {
        if (is_file($got['path'])) {
            @unlink($got['path']);
        }
    }
}

/**
 * Own limit for downloads by URL (per user and hour, in the session): they cost a network request.
 */
function cot_marketimages_remote_rate_ok(int $userId): bool
{
    $limit = (int) cot_marketimages_cfg('url_per_hour', 20);
    if ($limit <= 0) {
        return true;
    }
    $now = (int) Cot::$sys['now'];
    $win = array_filter((array) ($_SESSION['mim_urls'] ?? []), static fn($t): bool => (int) $t > $now - 3600);
    if (count($win) >= $limit) {
        $_SESSION['mim_urls'] = array_values($win);
        return false;
    }
    $win[] = $now;
    $_SESSION['mim_urls'] = array_values($win);
    return true;
}
