<?php
declare(strict_types=1);

/**
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @copyright     Copyright (c) Brian Nesbitt <brian@nesbot.com>
 * @link          https://cakephp.org CakePHP(tm) Project
 * @license       https://www.opensource.org/licenses/mit-license.php MIT License
 */

namespace Cake\Chronos\Test\TestCase\Date;

use Cake\Chronos\ChronosDate;
use Cake\Chronos\Test\TestCase\TestCase;

class ComparisonTest extends TestCase
{
    public function testEqualToTrue(): void
    {
        $this->assertTrue(ChronosDate::create(2000, 1, 1)->equals(ChronosDate::create(2000, 1, 1)));
    }

    public function testEqualToFalse(): void
    {
        $this->assertFalse(ChronosDate::create(2000, 1, 1)->equals(ChronosDate::create(2000, 1, 2)));
    }

    public function testNotEqualToTrue(): void
    {
        $this->assertTrue(ChronosDate::create(2000, 1, 1)->notEquals(ChronosDate::create(2000, 1, 2)));
    }

    public function testNotEqualToFalse(): void
    {
        $this->assertFalse(ChronosDate::create(2000, 1, 1)->notEquals(ChronosDate::create(2000, 1, 1)));
    }

    public function testGreaterThanTrue(): void
    {
        $this->assertTrue(ChronosDate::create(2000, 1, 1)->greaterThan(ChronosDate::create(1999, 12, 31)));
    }

    public function testGreaterThanFalse(): void
    {
        $this->assertFalse(ChronosDate::create(2000, 1, 1)->greaterThan(ChronosDate::create(2000, 1, 2)));
    }

    public function testGreaterThanOrEqualTrue(): void
    {
        $this->assertTrue(ChronosDate::create(2000, 1, 1)->greaterThanOrEquals(ChronosDate::create(1999, 12, 31)));
    }

    public function testGreaterThanOrEqualTrueEqual(): void
    {
        $this->assertTrue(ChronosDate::create(2000, 1, 1)->greaterThanOrEquals(ChronosDate::create(2000, 1, 1)));
    }

    public function testGreaterThanOrEqualFalse(): void
    {
        $this->assertFalse(ChronosDate::create(2000, 1, 1)->greaterThanOrEquals(ChronosDate::create(2000, 1, 2)));
    }

    public function testLessThanTrue(): void
    {
        $this->assertTrue(ChronosDate::create(2000, 1, 1)->lessThan(ChronosDate::create(2000, 1, 2)));
    }

    public function testLessThanFalse(): void
    {
        $this->assertFalse(ChronosDate::create(2000, 1, 1)->lessThanOrEquals(ChronosDate::create(1999, 12, 31)));
    }

    public function testLessThanOrEqualTrue(): void
    {
        $this->assertTrue(ChronosDate::create(2000, 1, 1)->lessThanOrEquals(ChronosDate::create(2000, 1, 2)));
    }

    public function testLessThanOrEqualTrueEqual(): void
    {
        $this->assertTrue(ChronosDate::create(2000, 1, 1)->lessThanOrEquals(ChronosDate::create(2000, 1, 1)));
    }

    public function testLessThanOrEqualFalse(): void
    {
        $this->assertFalse(ChronosDate::create(2000, 1, 1)->lessThanOrEquals(ChronosDate::create(1999, 12, 31)));
    }

    public function testBetweenEqualTrue(): void
    {
        $this->assertTrue(ChronosDate::create(2000, 1, 15)->between(
            ChronosDate::create(2000, 1, 1),
            ChronosDate::create(2000, 1, 31),
            true,
        ));
    }

    public function testBetweenNotEqualTrue(): void
    {
        $this->assertTrue(ChronosDate::create(2000, 1, 15)->between(
            ChronosDate::create(2000, 1, 1),
            ChronosDate::create(2000, 1, 31),
            false,
        ));
    }

    public function testBetweenEqualFalse(): void
    {
        $this->assertFalse(ChronosDate::create(1999, 12, 31)->between(
            ChronosDate::create(2000, 1, 1),
            ChronosDate::create(2000, 1, 31),
            true,
        ));
    }

    public function testBetweenNotEqualFalse(): void
    {
        $this->assertFalse(ChronosDate::create(2000, 1, 1)->between(
            ChronosDate::create(2000, 1, 1),
            ChronosDate::create(2000, 1, 31),
            false,
        ));
    }

    public function testBetweenEqualSwitchTrue(): void
    {
        $this->assertTrue(ChronosDate::create(2000, 1, 15)->between(
            ChronosDate::create(2000, 1, 31),
            ChronosDate::create(2000, 1, 1),
            true,
        ));
    }

    public function testBetweenNotEqualSwitchTrue(): void
    {
        $this->assertTrue(ChronosDate::create(2000, 1, 15)->between(
            ChronosDate::create(2000, 1, 31),
            ChronosDate::create(2000, 1, 1),
            false,
        ));
    }

    public function testBetweenEqualSwitchFalse(): void
    {
        $this->assertFalse(ChronosDate::create(1999, 12, 31)->between(
            ChronosDate::create(2000, 1, 31),
            ChronosDate::create(2000, 1, 1),
            true,
        ));
    }

    public function testBetweenNotEqualSwitchFalse(): void
    {
        $this->assertFalse(ChronosDate::create(2000, 1, 1)->between(
            ChronosDate::create(2000, 1, 31),
            ChronosDate::create(2000, 1, 1),
            false,
        ));
    }

    public function testClosest(): void
    {
        $instance = ChronosDate::create(2015, 5, 10);
        $dt1 = ChronosDate::create(2015, 5, 4);
        $dt2 = ChronosDate::create(2015, 5, 20);
        $closest = $instance->closest($dt1, $dt2);
        $this->assertSame($dt1, $closest);
    }

    public function testClosestWithEquals(): void
    {
        $instance = ChronosDate::create(2015, 5, 10);
        $dt1 = ChronosDate::create(2015, 5, 10);
        $dt2 = ChronosDate::create(2015, 5, 11);
        $closest = $instance->closest($dt1, $dt2);
        $this->assertSame($dt1, $closest);
    }

    public function testClosestWithOthers(): void
    {
        $instance = ChronosDate::create(2015, 5, 10);
        $dt1 = ChronosDate::create(2015, 5, 4);
        $dt2 = ChronosDate::create(2015, 5, 20);
        $dt3 = ChronosDate::create(2015, 5, 21);
        $dt4 = ChronosDate::create(2015, 5, 22);
        $closest = $instance->closest($dt4, $dt3, $dt1, $dt2);
        $this->assertSame($dt1, $closest);
    }

    public function testFarthest(): void
    {
        $instance = ChronosDate::create(2015, 5, 10);
        $dt1 = ChronosDate::create(2015, 5, 4);
        $dt2 = ChronosDate::create(2015, 5, 20);
        $Farthest = $instance->farthest($dt1, $dt2);
        $this->assertSame($dt2, $Farthest);
    }

    public function testFarthestWithEquals(): void
    {
        $instance = ChronosDate::create(2015, 5, 10);
        $dt1 = ChronosDate::create(2015, 5, 10);
        $dt2 = ChronosDate::create(2015, 5, 20);
        $Farthest = $instance->farthest($dt1, $dt2);
        $this->assertSame($dt2, $Farthest);
    }

    public function testFarthestWithOthers(): void
    {
        $instance = ChronosDate::create(2015, 5, 10);
        $dt1 = ChronosDate::create(2015, 5, 4);
        $dt2 = ChronosDate::create(2015, 5, 20);
        $dt3 = ChronosDate::create(2015, 5, 21);
        $dt4 = ChronosDate::create(2015, 5, 22);
        $dt5 = ChronosDate::create(2015, 5, 23);
        $Farthest = $instance->farthest($dt1, $dt2, $dt3, $dt4, $dt5);
        $this->assertSame($dt5, $Farthest);
    }

    public function testCompareWithMidnightHappeningTwice(): void
    {
        // Clocks went back from 01:00 to 00:00
        $this->withTimezone('America/Havana', function (): void {
            $date = new ChronosDate('2024-11-03');
            foreach ([$date->addDays(1)->subDays(1), $date->subDays(1)->addDays(1)] as $same) {
                $this->assertSame('2024-11-03', (string)$same);
                $this->assertTrue($date->equals($same));
                $this->assertFalse($date->notEquals($same));
                $this->assertFalse($date->greaterThan($same));
                $this->assertFalse($date->lessThan($same));
                $this->assertTrue($date->greaterThanOrEquals($same));
                $this->assertTrue($date->lessThanOrEquals($same));
                $this->assertTrue($date->between($same, $same));
            }
        });
    }

    public function testCompareAfterChangingDefaultTimezone(): void
    {
        $toronto = new ChronosDate('2024-06-15');
        $this->withTimezone('Asia/Tokyo', function () use ($toronto): void {
            $tokyo = new ChronosDate('2024-06-15');
            $this->assertTrue($toronto->equals($tokyo));
            $this->assertFalse($toronto->greaterThan($tokyo));
            $this->assertSame(0, $toronto->diffInDays($tokyo));
            $this->assertSame(1, $toronto->diffInDays($tokyo->addDays(1)));
        });
    }
}
