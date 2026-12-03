<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=tools
[END_COT_EXT]
==================== */

/**
 * Overloads standard cot_url() function and loads URL
 * transformation rules
 *
 * path: plugins/urleditor/urleditor.admin.php
 *
 * @package URLEditor
 * @copyright (c) Cotonti Team
 * @license https://github.com/Cotonti/Cotonti/blob/master/License.txt
 */

(defined('COT_CODE') && defined('COT_ADMIN')) or die('Wrong URL.');

list($usr['auth_read'], $usr['auth_write'], $usr['isadmin']) = cot_auth('plug', 'urleditor');
cot_block($usr['isadmin']);

$t = new XTemplate(cot_tplfile('urleditor.admin', 'plug', true));

require_once cot_incfile('forms');
require_once cot_langfile('urleditor', 'plug');

$adminHelp = Cot::$L['adm_help_urls'];
$adminTitle = Cot::$L['adm_urls'];

$a = cot_import('a', 'G', 'ALP');

$site_uri = COT_SITE_URI;

// Server type detection
if (mb_stripos($_SERVER['SERVER_SOFTWARE'], 'apache') !== false) {
	$serv_type = 'apache';
	$conf_name = '.htaccess';
	$hta_prefix = <<<END
# Rewrite engine options
Options +FollowSymLinks -Indexes
RewriteEngine On
# Server-relative path to Cotonti:
RewriteBase "$site_uri"
END;
	$hta_flags = '[QSA,NC,NE,L]';
	$hta_rule = 'RewriteRule';
	$hta_postfix = '';
	$rb = '^';
	$re = '';
	$loc = '';
	$hta_error = 'ErrorDocument';
} elseif (mb_stripos($_SERVER['SERVER_SOFTWARE'], 'iis') !== false) {
	$serv_type = 'iis';
	$conf_name = 'IsapiRewrite4.ini';
	$hta_prefix = '';
	$hta_flags = '[I,L]';
	$hta_rule = 'RewriteRule';
	$hta_postfix = '';
	$rb = '^/';
	$re = '';
	$loc = '/';
} elseif (mb_stripos($_SERVER['SERVER_SOFTWARE'], 'nginx') !== false) {
	$serv_type = 'nginx';
	$conf_name = 'nginx.conf';
	$loc = $site_uri;
	if($site_uri[0] != '/') $loc = '/'.$loc;
	if($site_uri[mb_strlen($site_uri) - 1] != '/') $loc .= '/';
	$hta_prefix = '';
	$hta_flags = 'last;';
	$hta_rule = 'rewrite';
	$rb = '"^'.$loc;
	$re = '"';
	$hta_error = 'error_page';
} else {
	$serv_type = 'unknown';
}

/* === Hook === */
foreach (cot_getextplugins('admin.urls.first') as $pl) {
	include $pl;
}
/* ===== */




/* ============================================================
 * PRESETS TAB — работа с файлами plugins/urleditor/presets/*.dat
 *
 * Блок состоит из 6 частей:
 *   1. Пути и значения по умолчанию
 *   2. Сканирование каталога пресетов — список .dat
 *   3. Определение активной вкладки (presets или custom)
 *   4. Определение выбранного пресета
 *   5. Обработка сохранения пресета (a=save_preset)
 *   6. Чтение содержимого выбранного пресета для textarea
 * ============================================================ */


/* ------------------------------------------------------------
 * СЕКЦИЯ 1. Пути и значения по умолчанию
 * presetDirReal — реальный путь (realpath) до каталога пресетов.
 * Нужен, чтобы потом проверять, что файл лежит именно внутри.
 * ------------------------------------------------------------ */

$presetDir     = Cot::$cfg['plugins_dir'] . '/urleditor/presets';
$presetDirReal = realpath($presetDir);
$presetFiles   = [];


/* ------------------------------------------------------------
 * СЕКЦИЯ 2. Сканирование каталога: собираем имена .dat-файлов
 *
 * Каждый найденный файл проходит проверку:
 *   - realpath() не вернул false (файл существует)
 *   - путь файла начинается с пути каталога пресетов
 *     (защита от симлинков, указывающих за пределы каталога)
 * ------------------------------------------------------------ */

if ($presetDirReal !== false && is_dir($presetDirReal)) {

	// Нормализуем слэши: в Windows realpath возвращает "\\", сравнивать с "/" нельзя
	$presetDirNorm = str_replace('\\', '/', $presetDirReal);

	$found = glob($presetDirReal . '/*.dat');
	if (is_array($found)) {
		foreach ($found as $f) {
			$real = realpath($f);
			if ($real === false) {
				continue;                       // файл исчез или битый симлинк
			}

			$realNorm = str_replace('\\', '/', $real);
			if (strpos($realNorm, $presetDirNorm . '/') !== 0) {
				continue;                       // файл вне каталога пресетов
			}

			$presetFiles[] = basename($real, '.dat');  // имя без ".dat"
		}
		sort($presetFiles);                     // алфавитный порядок
	}
}


/* ------------------------------------------------------------
 * СЕКЦИЯ 3. Определение активной вкладки
 *
 * Значение приходит из GET-параметра ?tab=...
 * Допустимо только 'presets' или 'custom'. Иначе — 'presets'.
 * ------------------------------------------------------------ */

$activeTab = cot_import('tab', 'G', 'ALP');
if (!in_array($activeTab, ['presets', 'custom'], true)) {
	$activeTab = 'presets';
}


/* ------------------------------------------------------------
 * СЕКЦИЯ 4. Определение выбранного пресета
 *
 * Значение приходит из GET-параметра ?preset=...
 * Разрешены только имена, реально найденные в каталоге (whitelist).
 * Если параметра нет или он невалидный — берём первый из списка.
 * ------------------------------------------------------------ */

$selectedPreset = cot_import('preset', 'G', 'ALP');
if (!in_array($selectedPreset, $presetFiles, true)) {
	$selectedPreset = $presetFiles[0] ?? '';
}


/* ------------------------------------------------------------
 * СЕКЦИЯ 5. Обработка сохранения пресета (a=save_preset)
 *
 * Срабатывает при POST из формы сохранения.
 * Проверяет CSRF-токен, имя пресета (whitelist), путь (realpath)
 * и права на запись. Перед записью делает .bak-копию.
 * После успеха — редирект обратно на тот же пресет.
 * ------------------------------------------------------------ */

if ($a === 'save_preset') {
	cot_check_xg();

	$savePreset = cot_import('preset', 'P', 'ALP');

	// Имя пресета должно быть в списке реально существующих
	if (!in_array($savePreset, $presetFiles, true)) {
		cot_error('Invalid preset name');

	} else {
		$presetPath     = $presetDirReal . '/' . $savePreset . '.dat';
		$presetPathReal = realpath($presetPath);

		// Нормализация слэшей (Windows) для проверки пути
		$realNorm = ($presetPathReal === false) ? '' : str_replace('\\', '/', $presetPathReal);
		$dirNorm  = str_replace('\\', '/', $presetDirReal);

		if ($presetPathReal === false || strpos($realNorm, $dirNorm . '/') !== 0) {
			// Файл не существует или лежит вне каталога пресетов
			cot_error('Invalid preset path');

		} elseif (!is_writable($presetPathReal)) {
			// Нет прав на запись
			cot_error('Preset file is not writable');

		} else {
			$newContent = cot_import('preset_content', 'P', 'NOC');

			// Резервная копия (.bak) перед перезаписью
			@copy($presetPathReal, $presetPathReal . '.bak');

			if (file_put_contents($presetPathReal, $newContent) === false) {
				cot_error('Failed to write preset file');
			} else {
				cot_message('Preset saved: ' . $savePreset);

				// Сброс кэша URL-преобразований
				if (!empty($cache)) {
					$cache->db->remove('cot_urltrans', 'system');
				}
			}
		}
	}

	// Возврат на ту же страницу с тем же выбранным пресетом
	cot_redirect(cot_url(
		'admin',
		['m' => 'other', 'p' => 'urleditor', 'tab' => 'presets', 'preset' => $savePreset],
		'',
		true
	));
}


/* ------------------------------------------------------------
 * СЕКЦИЯ 6. Чтение содержимого выбранного пресета для textarea
 *
 * Работает только на вкладке 'presets' и только если пресет выбран.
 * Читает файл, проверяя тот же путь и права на запись.
 * Результат уходит в шаблон как {PRESET_CONTENT} и {PRESET_WRITABLE}.
 * ------------------------------------------------------------ */

$presetContent  = '';
$presetWritable = false;

if ($activeTab === 'presets' && $selectedPreset !== '') {
	$presetPath     = $presetDirReal . '/' . $selectedPreset . '.dat';
	$presetPathReal = realpath($presetPath);

	// Нормализация слэшей (Windows)
	$realNorm = ($presetPathReal === false) ? '' : str_replace('\\', '/', $presetPathReal);
	$dirNorm  = str_replace('\\', '/', $presetDirReal);

	if (
		$presetPathReal !== false
		&& strpos($realNorm, $dirNorm . '/') === 0
		&& is_readable($presetPathReal)
	) {
		$presetContent  = (string) file_get_contents($presetPathReal);
		$presetWritable = is_writable($presetPathReal);
	}
}

/* ============================================================
 * END PRESETS TAB — работа с файлами plugins/urleditor/presets/*.dat
 * ============================================================ */


/* ============================================================
 * CUSTOM TAB — существующий обработчик a=save для urltrans.dat
 * ============================================================ */

if ($a === 'save' && is_writable('./datas/urltrans.dat')) {
    cot_check_xg();
	// Fetch data
	$ut_area = cot_import('area', 'P', 'ARR');
	$ut_params = cot_import('params', 'P', 'ARR');
	$ut_format = cot_import('format', 'P', 'ARR');
	$ut_area = array_map(static function ($v) {
		$v = preg_replace('#[\r\n\t\x00]#', '', (string)$v);
		return preg_match('#^[A-Za-z0-9_\-*]+$#', $v) ? $v : '';
	}, (array)$ut_area);
	$ut_params = array_map(static fn($v) => preg_replace('#[\r\n\t\x00]#', '', (string)$v), (array)$ut_params);
	$ut_format = array_map(static fn($v) => preg_replace('#[\r\n\t\x00]#', '', (string)$v), (array)$ut_format);
	$htaccess = cot_import('htaccess', 'P', 'BOL');

	/* === Hook === */
	foreach (cot_getextplugins('admin.urls.save') as $pl) {
		include $pl;
	}
	/* ===== */

	// Write header
	$fp = fopen('./datas/urltrans.dat', 'w');
	// Process and write
	$count = count($ut_area);
	// If the table is empty, restore the default rule
	if ($count == 0) {
		$ut_area = ['*'];
		$ut_params = ['*'];
		$ut_format = ['{$_area}.php'];
		$count = 1;
	}
	// Continue processing
	$hta = empty($hta_prefix) ? '' : $hta_prefix . "\n";
	$var_pattern = '[^/&?#]+';
	$mainurl = parse_url($cfg['mainurl']);
	$host = preg_quote($mainurl['host']);
	$path = preg_quote(COT_SITE_URI);
	// Pepend rules to fix static data when using dynamic categories
	if ($serv_type != 'nginx') {
		$hta .= $hta_rule . ' ' . $rb . '(datas|images|js|themes)/(.*)$' . $re . ' ' . $loc . '$1/$2' . ' ' . $hta_flags . "\n";
	}
	for ($i = 0; $i < $count; $i++) {
		if (empty($ut_format[$i]) || empty($ut_params[$i])) {
			// Ignore empty rules
			continue;
		}
		// Write the rule to urltrans.dat
		fputs($fp, $ut_area[$i] . "\t" . $ut_params[$i] . "\t" . $ut_format[$i] . "\n");
		if ($ut_area[$i] == '*' && $ut_params[$i] == '*' && $ut_format[$i] == '{$_area}.php') {
			// Default rule doesn't need any rewrite rules
			continue;
		}
        $has_callbacks = false;
		if (preg_match('#\{[\w_]+\(\)\}#', $ut_format[$i])) {
			// Rule with callback, requires custom rewrite
			cot_message($L['adm_urls_callbacks'] . ': ' . htmlspecialchars($ut_format[$i]), 'warning');
            $has_callbacks = true;
			continue;
		}
        if ($has_callbacks) {
            cot_message('adm_urls_errors');
        }
		// Remove unsets
		$ut_format[$i] = preg_replace('#\{\!\$.+?\}#', '', $ut_format[$i]);
		// Set some defaults
		$hta_line = $hta_rule . ' ' . $rb;
		$format = $ut_format[$i];
		$area = $ut_area[$i] == '*' ? $var_pattern : $ut_area[$i];
		mb_parse_str($ut_params[$i], $params);
		$j = 0;
		$k = 0;
		$m_count = 0;
		$qs = '';
		$area_sub = '';
		if (preg_match('#^https?\://([^/]+)/(.*)$#', $format, $mt)/* && $serv_type == 'apache'*/) {
			// Subdomains support
			$format = $mt[2];
			$pattern = preg_quote($mt[2]);
			$rhost = $mt[1];
			$hta_host = preg_quote($rhost);
			if (preg_match_all('#\{\$(\w+)\}#', $rhost, $mt, PREG_SET_ORDER)) {
				// Perform domain submask substitutions
				$mm_count = count($mt);
				$jj = 0;
				$kk = 0;
				for ($jj = 0; $jj < $mm_count; $jj++) {
					$key = $mt[$jj][1];
					if ($key == '_area') {
						if ($area != $var_pattern) {
							$hta_host = str_replace(preg_quote($mt[$jj][0]), preg_quote($area), $hta_host);
							$kk++;
						} else {
							$hta_host = str_replace(preg_quote($mt[$jj][0]), '('.$area.')', $hta_host);
							$area_sub = '%' . ($jj - $kk + 1);
						}
					} elseif ($key == '_host') {
						$hta_host = str_replace(preg_quote($mt[$jj][0]), $host, $hta_host);
						$kk++;
					} else {
						$hta_host = str_replace(preg_quote($mt[$jj][0]), '('.$var_pattern.')', $hta_host);
						$qs .= '&' . $key . '=%' . ($jj - $kk + 1);
						unset($params[$key]);
					}
				}
			}
			$hta .= "RewriteCond %{HTTP_HOST} ^$hta_host$ [NC]\n";
		} else {
			$pattern = preg_quote($format);
		}
		if (preg_match_all('#\{\$(\w+)\}#', $format, $mt, PREG_SET_ORDER)) {
			// Perform substitutions for variables used in format
			$m_count = count($mt);
			for ($j = 0; $j < $m_count; $j++) {
				$key = $mt[$j][1];
				if ($key == '_area') {
					if ($area != $var_pattern) {
						$pattern = str_replace(preg_quote($mt[$j][0]), preg_quote($area), $pattern);
						$k++;
					} else {
						$pattern = str_replace(preg_quote($mt[$j][0]), '('.$area.')', $pattern);
						$area_sub = '$' . ($j - $k + 1);
					}
				} elseif($key == '_host') {
					$pattern = str_replace(preg_quote($mt[$j][0]), $host, $pattern);
					$k++;
				} elseif($key == '_rhost') {
					$pattern = str_replace(preg_quote($mt[$j][0]), $var_pattern, $pattern);
					$k++;
				} elseif($key == '_path') {
					$pattern = str_replace(preg_quote($mt[$j][0]), $path, $pattern);
					$k++;
				} else {
					$pattern = str_replace(preg_quote($mt[$j][0]), '('.$var_pattern.')', $pattern);
					$qs .= '&' . $key . '=$' . ($j - $k + 1);
					unset($params[$key]);
				}
			}
		}
		// Complete the query string with static paramaters set but not used in format
		if (count($params) > 0) {
			foreach ($params as $key => $val) {
				if ($key != '*' && $val != '*' && mb_strpos($val, '|') === false) {
					$qs .= '&' . $key . '=' . urlencode($val);
				}
			}
		}
		// Correct the query string
		if (mb_strpos($format, '?') !== false) {
			if (empty($qs)) {
				$qs = mb_substr($format, mb_strpos($format, '?'));
			} else {
				$qs = mb_substr($format, mb_strpos($format, '?')) . $qs;
			}
		} elseif(!empty($qs)) {
			$qs[0] = '?';
		}
		// Finalize the rewrite rule
		$pattern .= '(.*)$';
		$qs .= '$'. ($m_count - $k + 1);
		$area = empty($area_sub) ? $area : $area_sub;
		$hta_line .= $pattern . $re . ' ' . $loc . $area . '.php' . $qs . ' ' . $hta_flags;
		$hta .= $hta_line . "\n";
	}
	fclose($fp);
	if ($htaccess) {
		$custom_htaccess = cot_import('custom_htaccess', 'P', 'NOC');
		if ($custom_htaccess !== '' && preg_match(
			'#(php_value|php_flag|php_admin_value|php_admin_flag|AddHandler|AddType|RemoveHandler|SetHandler|ForceType|auto_prepend_file|auto_append_file|ScriptAlias|ScriptAliasMatch|Action\s|LoadModule|XBitHack|SSI|Options\b[^\n]*ExecCGI|<Files|<Directory|<Location|<IfModule|<If\b|Redirect)#i',
			$custom_htaccess
		)) {
			$custom_htaccess = '';
			cot_error('Invalid custom .htaccess content rejected (dangerous directive detected)', 'custom_htaccess', false);
		}
		$htdata = file_get_contents('.htaccess');
		if (mb_strpos($htdata, "\n### COTONTI URLTRANS ###\n") !== false) {
			$htparts = explode("\n### COTONTI URLTRANS ###\n", $htdata);
			$htparts[1] = $hta;
			if (count($htparts) == 3) {
				$htparts[3] = $htparts[2];
			}
			$htparts[2] = $custom_htaccess;
		} else {
			$htparts[0] = $htdata;
			$htparts[1] = $hta;
			$htparts[2] = $custom_htaccess;
			$htparts[3] = '';
		}
		$htdata = implode("\n### COTONTI URLTRANS ###\n", $htparts);
		file_put_contents('.htaccess', $htdata);
		$hta = $htdata;
	}

	$t->assign([
		'ADMIN_URLS_CONF_NAME' => $conf_name,
		'ADMIN_URLS_HTA' => htmlspecialchars($hta, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
	]);
	$t->parse('MAIN.HTA');

	$cache && $cache->db->remove('cot_urltrans', 'system');
}

// Check urltrans.dat
// Check urltrans.dat — только для вкладки custom
if ($activeTab === 'custom' && !is_writeable('./datas/urltrans.dat')) {
	cot_error('adm_urls_error_dat');
}

// Get list of valid areas
$areas = ['*', 'plug', 'login'];
$res = Cot::$db->query("SELECT ct_code FROM $db_core WHERE ct_plug = 0 ORDER BY ct_code");
foreach ($res->fetchAll() as $row) {
	$areas[] = $row['ct_code'];
}
sort($areas);

/* FIXME: check block / actualize as not exists in template --------------------- */
// New rule contents
foreach ($areas as $ar) {
	$t->assign([
		'ADMIN_URLS_AREABOX_SELECTED' => ($ar == '*') ? ' selected="selected"' : '',
		'ADMIN_URLS_AREABOX_ITEM' => $ar,
	]);
	$t->parse('MAIN.AREABOX');
}
/* FIXME: [end_of_block] --------------------------------------------- */

$ii = 0;
if (is_readable('./datas/urltrans.dat')) {
	$fp = fopen('./datas/urltrans.dat', 'r');

	// Rules
	/* === Hook - Part1 : Set === */
	$extp = cot_getextplugins('admin.urls.loop');
	/* ===== */
	while ($line = trim(fgets($fp), " \t\r\n")) {
		$parts = preg_split('#\s+#', $line);

		$t->assign([
			'ADMIN_URLS_ROW_I' => $ii,
			'ADMIN_URLS_ROW_AREAS' => cot_selectbox($parts[0], 'area[]', $areas, $areas, false),
			'ADMIN_URLS_ROW_PARTS1' => cot_inputbox('text', 'params[]', $parts[1]),
			'ADMIN_URLS_ROW_PARTS2' => cot_inputbox('text', 'format[]', $parts[2]),
			'ADMIN_URLS_ROW_ODDEVEN' => cot_build_oddeven($ii),
		]);

		/* === Hook - Part2 : Include === */
		foreach ($extp as $pl) {
			include $pl;
		}
		/* ===== */

		$t->parse('MAIN.ROW');
		$ii++;
	}
	fclose($fp);
}

$htaccess = ($serv_type == 'apache' && is_writeable('./'.$conf_name)) ? true : false;
if ($htaccess) {
	$htdata = file_get_contents('.htaccess');
	$htparts = explode("\n### COTONTI URLTRANS ###\n", $htdata);
	if (count($htparts) == 4) {
		$t->assign('ADMIN_URLS_CUSTOM_HTACCESS', htmlspecialchars($htparts[2], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
	}
}



// Селектор пресетов для вкладки presets.
if (empty($presetFiles)) {
	$presetSelector = '';
} else {
	$presetSelector = cot_selectbox(
		$selectedPreset,
		'preset',
		$presetFiles,
		$presetFiles,
		false,
		['onchange' => 'this.form.submit()']
	);
}

$t->assign([
	'ADMIN_URLS_II' => $ii,
    'ADMIN_URLS_FORM_URL' => cot_url('admin', 'm=other&p=urleditor&a=save&'.cot_xg()),
	'ADMIN_URLS_ROW_AREAS' => cot_selectbox('*', 'area[]', $areas, $areas, false),
	'ADMIN_URLS_ROW_PARTS1' => cot_inputbox('text', 'params[]', ''),
	'ADMIN_URLS_ROW_PARTS2' => cot_inputbox('text', 'format[]', ''),
	'ADMIN_URLS_ROW_ODDEVEN' => cot_build_oddeven($ii),

	// Вкладки
	'IS_PRESETS_TAB'  => ($activeTab === 'presets'),
	'IS_CUSTOM_TAB'   => ($activeTab === 'custom'),
	'TAB_PRESETS_URL' => cot_url('admin', ['m' => 'other', 'p' => 'urleditor', 'tab' => 'presets']),
	'TAB_CUSTOM_URL'  => cot_url('admin', ['m' => 'other', 'p' => 'urleditor', 'tab' => 'custom']),

	// Вкладка presets
	'PRESET_SELECTOR'         => $presetSelector,
	'PRESET_SELECT_FORM_URL'  => cot_url('admin', ['m' => 'other', 'p' => 'urleditor', 'tab' => 'presets']),
	'PRESET_NAME'             => htmlspecialchars($selectedPreset, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
	'PRESET_CONTENT'          => htmlspecialchars($presetContent, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
	'PRESET_WRITABLE'         => $presetWritable,
	'PRESET_FORM_URL'         => cot_url(
		'admin',
		['m' => 'other', 'p' => 'urleditor', 'tab' => 'presets', 'a' => 'save_preset', 'x' => Cot::$sys['xk']]
	),
	'HAS_PRESETS'             => !empty($presetFiles),
	'HAS_SELECTED_PRESET'     => ($selectedPreset !== ''),
]);

/* === Hook  === */
foreach (cot_getextplugins('admin.urls.tags') as $pl) {
	include $pl;
}
/* ===== */
// Error and message reporting — ПОСЛЕДНИМ, перед parse('MAIN').
// Так сообщения, добавленные в хуке admin.urls.tags, тоже попадут в вывод.
cot_display_messages($t);
$t->parse('MAIN');
$adminMain = $t->text('MAIN');