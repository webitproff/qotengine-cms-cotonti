<?php
declare(strict_types=1);

/**
 * File: crontools.expression.php
 * Path: plugins/crontools/inc/crontools.expression.php
 *
 * Cron Tools - parser and calculator of five-field cron expressions ("minute hour day-of-month month day-of-week").
 * Pure logic, no Cotonti calls: it can be tested on its own.
 *
 * Supported syntax per field: "*", "?" (same as "*"), a number, a range "a-b", a list "a,b,c", steps "*\/n", "a-b/n", "a/n";
 * month names jan..dec and weekday names sun..sat (any case); weekday 0 and 7 are both Sunday;
 * macros @yearly @annually @monthly @weekly @daily @midnight @hourly.
 * When both day-of-month and day-of-week are restricted, a day matches if EITHER of them matches (classic cron rule).
 * Calculation is done in the given time zone (daylight saving time safe: a run time that does not exist is skipped).
 *
 * @package CronTools
 * @version 1.0.0
 * @author webitproff
 * @copyright webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

final class CronToolsExpression
{
    private const MACROS = [
        '@yearly'   => '0 0 1 1 *',
        '@annually' => '0 0 1 1 *',
        '@monthly'  => '0 0 1 * *',
        '@weekly'   => '0 0 * * 0',
        '@daily'    => '0 0 * * *',
        '@midnight' => '0 0 * * *',
        '@hourly'   => '0 * * * *',
    ];

    private const MONTHS = ['jan' => 1, 'feb' => 2, 'mar' => 3, 'apr' => 4, 'may' => 5, 'jun' => 6, 'jul' => 7, 'aug' => 8, 'sep' => 9, 'oct' => 10, 'nov' => 11, 'dec' => 12];
    private const DAYS   = ['sun' => 0, 'mon' => 1, 'tue' => 2, 'wed' => 3, 'thu' => 4, 'fri' => 5, 'sat' => 6];

    /**
     * @param array<int,true> $minutes
     * @param array<int,true> $hours
     * @param array<int,true> $dom
     * @param array<int,true> $months
     * @param array<int,true> $dow
     */
    private function __construct(
        private readonly array $minutes,
        private readonly array $hours,
        private readonly array $dom,
        private readonly array $months,
        private readonly array $dow,
        private readonly bool $domAny,
        private readonly bool $dowAny,
        public readonly string $source,
    ) {
    }

    /** @throws InvalidArgumentException when the expression is not valid */
    public static function parse(string $expression): self
    {
        $expr = trim(preg_replace('/\s+/', ' ', $expression) ?? '');
        if ($expr === '' || strlen($expr) > 100) {
            throw new InvalidArgumentException('empty or too long');
        }
        $lower = strtolower($expr);
        if ($lower[0] === '@') {
            if (!isset(self::MACROS[$lower])) {
                throw new InvalidArgumentException('unknown macro');
            }
            $expr = self::MACROS[$lower];
        }
        $parts = explode(' ', $expr);
        if (count($parts) !== 5) {
            throw new InvalidArgumentException('five fields expected');
        }
        [$mi, $ho, $dm, $mo, $dw] = $parts;
        $dowSet = [];
        foreach (self::field($dw, 0, 7, self::DAYS) as $d => $_) {
            $dowSet[$d === 7 ? 0 : $d] = true;
        }
        return new self(
            self::field($mi, 0, 59),
            self::field($ho, 0, 23),
            self::field($dm, 1, 31),
            self::field($mo, 1, 12, self::MONTHS),
            $dowSet,
            self::isAny($dm),
            self::isAny($dw),
            $expr,
        );
    }

    /** True when the expression is valid. */
    public static function isValid(string $expression): bool
    {
        try {
            self::parse($expression);
            return true;
        } catch (InvalidArgumentException) {
            return false;
        }
    }

    private static function isAny(string $field): bool
    {
        return $field[0] === '*' || $field === '?';
    }

    /**
     * @param array<string,int> $names
     * @return array<int,true> sorted set of allowed values
     */
    private static function field(string $field, int $min, int $max, array $names = []): array
    {
        $set = [];
        foreach (explode(',', $field) as $part) {
            if ($part === '') {
                throw new InvalidArgumentException('empty list item');
            }
            $step    = 1;
            $hasStep = false;
            if (str_contains($part, '/')) {
                $pieces = explode('/', $part);
                if (count($pieces) !== 2 || !ctype_digit($pieces[1]) || (int) $pieces[1] < 1) {
                    throw new InvalidArgumentException('bad step');
                }
                $part = $pieces[0];
                $step    = (int) $pieces[1];
                $hasStep = true;
            }
            if ($part === '*' || $part === '?') {
                $from = $min;
                $to   = $max;
            } elseif (str_contains($part, '-')) {
                $r = explode('-', $part);
                if (count($r) !== 2) {
                    throw new InvalidArgumentException('bad range');
                }
                $from = self::value($r[0], $names);
                $to   = self::value($r[1], $names);
                if ($from > $to) {
                    throw new InvalidArgumentException('range is reversed');
                }
            } else {
                $from = self::value($part, $names);
                // "a/n" means "from a to the end with step n"; a plain number is just that number
                $to = $hasStep ? $max : $from;
            }
            if ($from < $min || $to > $max) {
                throw new InvalidArgumentException('value out of range');
            }
            for ($v = $from; $v <= $to; $v += $step) {
                $set[$v] = true;
            }
        }
        ksort($set);
        return $set;
    }

    /** @param array<string,int> $names */
    private static function value(string $raw, array $names): int
    {
        if ($raw !== '' && ctype_digit($raw)) {
            return (int) $raw;
        }
        $key = strtolower($raw);
        if (isset($names[$key])) {
            return $names[$key];
        }
        throw new InvalidArgumentException('bad value');
    }

    private function dayMatches(DateTimeImmutable $t): bool
    {
        $domOk = isset($this->dom[(int) $t->format('j')]);
        $dowOk = isset($this->dow[(int) $t->format('w')]);
        if ($this->domAny && $this->dowAny) {
            return true;
        }
        if ($this->domAny) {
            return $dowOk;
        }
        if ($this->dowAny) {
            return $domOk;
        }
        return $domOk || $dowOk;
    }

    /** Does the minute that contains $timestamp match the expression? */
    public function matches(int $timestamp, DateTimeZone $tz): bool
    {
        $t = (new DateTimeImmutable('@' . $timestamp))->setTimezone($tz);
        return isset($this->months[(int) $t->format('n')])
            && $this->dayMatches($t)
            && isset($this->hours[(int) $t->format('G')])
            && isset($this->minutes[(int) $t->format('i')]);
    }

    /**
     * The first matching minute strictly after $timestamp, as a Unix timestamp, or null when there is none within five years.
     */
    public function nextAfter(int $timestamp, DateTimeZone $tz): ?int
    {
        $t = (new DateTimeImmutable('@' . $timestamp))->setTimezone($tz);
        $t = $t->setTime((int) $t->format('G'), (int) $t->format('i'), 0)->modify('+1 minute');
        $limit = $timestamp + 5 * 366 * 86400;
        for ($guard = 0; $guard < 30000; $guard++) {
            if ($t->getTimestamp() > $limit) {
                return null;
            }
            if (!isset($this->months[(int) $t->format('n')])) {
                $t = $t->modify('first day of next month')->setTime(0, 0);
                continue;
            }
            if (!$this->dayMatches($t)) {
                $t = $t->modify('tomorrow');
                continue;
            }
            $h = (int) $t->format('G');
            if (!isset($this->hours[$h])) {
                $t = $t->setTime($h, 0)->modify('+1 hour');
                continue;
            }
            if (!isset($this->minutes[(int) $t->format('i')])) {
                $t = $t->modify('+1 minute');
                continue;
            }
            return $t->getTimestamp();
        }
        return null;
    }

    /**
     * The next $count run times after $timestamp.
     * @return list<int>
     */
    public function nextRuns(int $timestamp, DateTimeZone $tz, int $count = 5): array
    {
        $out = [];
        $at  = $timestamp;
        while (count($out) < $count) {
            $n = $this->nextAfter($at, $tz);
            if ($n === null) {
                break;
            }
            $out[] = $n;
            $at    = $n;
        }
        return $out;
    }
}
