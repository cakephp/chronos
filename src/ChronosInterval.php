<?php
declare(strict_types=1);

/**
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @license       https://www.opensource.org/licenses/mit-license.php MIT License
 */
namespace Cake\Chronos;

use DateInterval;
use Stringable;

/**
 * A wrapper around DateInterval that provides additional convenience methods.
 *
 * This class uses the decorator pattern to wrap a native DateInterval,
 * providing ISO 8601 duration string formatting and factory methods.
 *
 * @phpstan-consistent-constructor
 */
class ChronosInterval implements Stringable
{
    /**
     * The wrapped DateInterval instance.
     */
    protected DateInterval $interval;

    // PHPCS sniffs do not support property hooks yet.
    // phpcs:disable PSR2.Classes.PropertyDeclaration,Squiz.Scope.MemberVarScope
    /**
     * Years
     */
    public int $y {
        get => $this->interval->y;
    }

    /**
     * Months
     */
    public int $m {
        get => $this->interval->m;
    }

    /**
     * Days
     */
    public int $d {
        get => $this->interval->d;
    }

    /**
     * Hours
     */
    public int $h {
        get => $this->interval->h;
    }

    /**
     * Minutes
     */
    public int $i {
        get => $this->interval->i;
    }

    /**
     * Seconds
     */
    public int $s {
        get => $this->interval->s;
    }

    /**
     * Microseconds as a fraction of a second
     */
    public float $f {
        get => $this->interval->f;
    }

    /**
     * 1 if the interval is negative
     */
    public int $invert {
        get => $this->interval->invert;
    }

    /**
     * Total days if created from diff(), false otherwise
     */
    public int|false $days {
        get => $this->interval->days;
    }

    // phpcs:enable

    /**
     * Create a new ChronosInterval instance.
     *
     * @param \DateInterval $interval The interval to wrap.
     */
    public function __construct(DateInterval $interval)
    {
        $this->interval = $interval;
    }

    /**
     * Create an interval from a specification string.
     *
     * @param string $spec An interval specification (e.g., 'P1Y2M3D').
     * @return static
     */
    public static function create(string $spec): static
    {
        return new static(new DateInterval($spec));
    }

    /**
     * Create an interval from individual components.
     *
     * @param int|null $years Years
     * @param int|null $months Months
     * @param int|null $weeks Weeks (converted to days)
     * @param int|null $days Days
     * @param int|null $hours Hours
     * @param int|null $minutes Minutes
     * @param int|null $seconds Seconds
     * @param int|null $microseconds Microseconds
     * @return static
     */
    public static function createFromValues(
        ?int $years = null,
        ?int $months = null,
        ?int $weeks = null,
        ?int $days = null,
        ?int $hours = null,
        ?int $minutes = null,
        ?int $seconds = null,
        ?int $microseconds = null,
    ): static {
        $interval = Chronos::createInterval(
            $years,
            $months,
            $weeks,
            $days,
            $hours,
            $minutes,
            $seconds,
            $microseconds,
        );

        return new static($interval);
    }

    /**
     * Create an interval from a DateInterval instance.
     *
     * @param \DateInterval $interval The interval to wrap.
     * @return static
     */
    public static function instance(DateInterval $interval): static
    {
        return new static($interval);
    }

    /**
     * Create an interval from a relative date string.
     *
     * This wraps DateInterval::createFromDateString() which accepts
     * relative date/time formats like "1 year + 2 days" or "3 months".
     *
     * @param string $datetime A relative date/time string.
     * @return static
     * @throws \DateMalformedStringException If an invalid string is passed
     * @see https://www.php.net/manual/en/dateinterval.createfromdatestring.php
     */
    public static function createFromDateString(string $datetime): static
    {
        return new static(DateInterval::createFromDateString($datetime));
    }

    /**
     * Get the underlying DateInterval instance.
     *
     * Use this when you need to pass the interval to code that expects
     * a native DateInterval.
     *
     * @return \DateInterval
     */
    public function toNative(): DateInterval
    {
        return $this->interval;
    }

    /**
     * Format the interval as an ISO 8601 duration string.
     *
     * @return string
     */
    public function toIso8601String(): string
    {
        $spec = 'P';

        if ($this->interval->y) {
            $spec .= $this->interval->y . 'Y';
        }
        if ($this->interval->m) {
            $spec .= $this->interval->m . 'M';
        }
        if ($this->interval->d) {
            $spec .= $this->interval->d . 'D';
        }

        if ($this->interval->h || $this->interval->i || $this->interval->s || $this->interval->f) {
            $spec .= 'T';

            if ($this->interval->h) {
                $spec .= $this->interval->h . 'H';
            }
            if ($this->interval->i) {
                $spec .= $this->interval->i . 'M';
            }
            if ($this->interval->s || $this->interval->f) {
                $seconds = (string)$this->interval->s;
                if ($this->interval->f) {
                    $fraction = rtrim(sprintf('%06d', (int)round($this->interval->f * 1_000_000.0)), '0');
                    if ($fraction !== '') {
                        $seconds .= '.' . $fraction;
                    }
                }
                $spec .= $seconds . 'S';
            }
        }

        // Handle empty interval
        if ($spec === 'P') {
            $spec = 'PT0S';
        }

        return ($this->interval->invert ? '-' : '') . $spec;
    }

    /**
     * Format the interval using DateInterval::format().
     *
     * @param string $format The format string.
     * @return string
     * @see https://www.php.net/manual/en/dateinterval.format.php
     */
    public function format(string $format): string
    {
        return $this->interval->format($format);
    }

    /**
     * Get the total number of seconds in the interval.
     *
     * Note: This calculation assumes 30 days per month and 365 days per year,
     * which is an approximation. For precise calculations, use diff() between
     * specific dates.
     *
     * @return int
     */
    public function totalSeconds(): int
    {
        $seconds = $this->interval->s;
        $seconds += $this->interval->i * 60;
        $seconds += $this->interval->h * 3600;
        $seconds += $this->interval->d * 86400;
        $seconds += $this->interval->m * 30 * 86400;
        $seconds += $this->interval->y * 365 * 86400;

        return $this->interval->invert ? -$seconds : $seconds;
    }

    /**
     * Get the total number of days in the interval.
     *
     * If the interval was created from a diff(), this returns the exact
     * total days. Otherwise, it approximates using 30 days per month
     * and 365 days per year.
     *
     * @return int
     */
    public function totalDays(): int
    {
        if ($this->interval->days !== false) {
            return $this->interval->invert ? -$this->interval->days : $this->interval->days;
        }

        $days = $this->interval->d;
        $days += $this->interval->m * 30;
        $days += $this->interval->y * 365;

        return $this->interval->invert ? -$days : $days;
    }

    /**
     * Check if this interval is negative.
     *
     * @return bool
     */
    public function isNegative(): bool
    {
        return $this->interval->invert === 1;
    }

    /**
     * Check if this interval is zero (no duration).
     *
     * @return bool
     */
    public function isZero(): bool
    {
        return $this->interval->y === 0
            && $this->interval->m === 0
            && $this->interval->d === 0
            && $this->interval->h === 0
            && $this->interval->i === 0
            && $this->interval->s === 0
            && $this->interval->f === 0.0;
    }

    /**
     * Add another interval to this one.
     *
     * Returns a new ChronosInterval with the combined values.
     * Note: This performs simple addition of each component and does not
     * normalize overflow (e.g., 70 minutes stays as 70 minutes).
     * Intervals marked as inverted (negative) are subtracted instead of added.
     *
     * @param \DateInterval|\Cake\Chronos\ChronosInterval $interval The interval to add.
     * @return static
     */
    public function add(DateInterval|self $interval): static
    {
        return $this->combine($interval, 1);
    }

    /**
     * Subtract another interval from this one.
     *
     * Returns a new ChronosInterval with the subtracted values.
     * Note: This performs simple subtraction of each component. If any
     * component becomes negative, the result may be unexpected.
     * Intervals marked as inverted (negative) are added instead of subtracted.
     *
     * @param \DateInterval|\Cake\Chronos\ChronosInterval $interval The interval to subtract.
     * @return static
     */
    public function sub(DateInterval|self $interval): static
    {
        return $this->combine($interval, -1);
    }

    /**
     * Combine this interval with another one, taking the invert flag of both into account.
     *
     * @param \DateInterval|\Cake\Chronos\ChronosInterval $interval The other interval.
     * @param int $direction 1 to add the other interval, -1 to subtract it.
     * @return static
     */
    protected function combine(DateInterval|ChronosInterval $interval, int $direction): static
    {
        if ($interval instanceof ChronosInterval) {
            $interval = $interval->toNative();
        }

        $left = $this->interval->invert ? -1 : 1;
        $right = $direction * ($interval->invert ? -1 : 1);

        $values = [];
        foreach (['y', 'm', 'd', 'h', 'i', 's', 'f'] as $unit) {
            $values[$unit] = $left * $this->interval->{$unit} + $right * $interval->{$unit};
        }

        // Express an all negative result as an inverted interval so the output is
        // canonical (e.g. "-PT1H" rather than the invalid "PT-1H"). Mixed-sign
        // results cannot be represented this way and are left as-is.
        $invert = 0;
        if (max($values) <= 0 && min($values) < 0) {
            $invert = 1;
            $values = array_map(fn(float|int $value): float|int => -$value, $values);
        }

        $result = new DateInterval('P0D');
        $result->y = (int)$values['y'];
        $result->m = (int)$values['m'];
        $result->d = (int)$values['d'];
        $result->h = (int)$values['h'];
        $result->i = (int)$values['i'];
        $result->s = (int)$values['s'];
        $result->f = (float)$values['f'];
        $result->invert = $invert;

        return new static($result);
    }

    /**
     * Format the interval as a strtotime()-compatible string.
     *
     * Returns a relative date/time string that can be used with strtotime()
     * or DateInterval::createFromDateString().
     *
     * @return string
     */
    public function toDateString(): string
    {
        $parts = [];

        if ($this->interval->y) {
            $parts[] = $this->interval->y . ' ' . ($this->interval->y === 1 ? 'year' : 'years');
        }
        if ($this->interval->m) {
            $parts[] = $this->interval->m . ' ' . ($this->interval->m === 1 ? 'month' : 'months');
        }
        if ($this->interval->d) {
            $parts[] = $this->interval->d . ' ' . ($this->interval->d === 1 ? 'day' : 'days');
        }
        if ($this->interval->h) {
            $parts[] = $this->interval->h . ' ' . ($this->interval->h === 1 ? 'hour' : 'hours');
        }
        if ($this->interval->i) {
            $parts[] = $this->interval->i . ' ' . ($this->interval->i === 1 ? 'minute' : 'minutes');
        }
        if ($this->interval->s) {
            $parts[] = $this->interval->s . ' ' . ($this->interval->s === 1 ? 'second' : 'seconds');
        }
        $microseconds = (int)$this->interval->format('%f');
        if ($microseconds !== 0) {
            $parts[] = $microseconds . ' ' . ($microseconds === 1 ? 'microsecond' : 'microseconds');
        }

        if ($parts === []) {
            return '0 seconds';
        }

        // Each unit needs its own sign, otherwise "-1 day 2 hours" adds the hours
        if ($this->interval->invert) {
            $parts = array_map(fn(string $part): string => '-' . $part, $parts);
        }

        return implode(' ', $parts);
    }

    /**
     * Return the interval as an ISO 8601 duration string.
     *
     * @return string
     */
    public function __toString(): string
    {
        return $this->toIso8601String();
    }

    /**
     * Debug info.
     *
     * @return array<string, mixed>
     */
    public function __debugInfo(): array
    {
        return [
            'interval' => $this->toIso8601String(),
            'years' => $this->interval->y,
            'months' => $this->interval->m,
            'days' => $this->interval->d,
            'hours' => $this->interval->h,
            'minutes' => $this->interval->i,
            'seconds' => $this->interval->s,
            'microseconds' => $this->interval->f,
            'invert' => $this->interval->invert,
        ];
    }
}
