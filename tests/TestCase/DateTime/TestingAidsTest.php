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

namespace Cake\Chronos\Test\TestCase\DateTime;

use Cake\Chronos\Chronos;
use Cake\Chronos\ChronosDate;
use Cake\Chronos\Test\TestCase\TestCase;
use DateTimeZone;
use Exception;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;

class TestingAidsTest extends TestCase
{
    public function testTestingAidsWithTestNowNotSet(): void
    {
        Chronos::setTestNow();

        $this->assertFalse(Chronos::hasTestNow());
        $this->assertNull(Chronos::getTestNow());
    }

    public function testTestingAidsWithTestNowSet(): void
    {
        $notNow = Chronos::yesterday();
        Chronos::setTestNow($notNow);

        $this->assertTrue(Chronos::hasTestNow());
        $this->assertSame($notNow, Chronos::getTestNow());
    }

    public function testTestingAidsWithTestNowSetToString(): void
    {
        Chronos::setTestNow('2016-11-23');
        $this->assertTrue(Chronos::hasTestNow());
        $this->assertSame((string)Chronos::getTestNow(), (string)Chronos::parse('2016-11-23'));
    }

    public function testConstructorWithTestValueSet(): void
    {
        $notNow = Chronos::yesterday();
        Chronos::setTestNow($notNow);

        $this->assertSame((string)$notNow, (string)new Chronos());
        $this->assertSame((string)$notNow, (string)new Chronos(null));
        $this->assertSame((string)$notNow, (string)new Chronos(''));
        $this->assertSame((string)$notNow, (string)new Chronos('now'));
    }

    public function testNowWithTestValueSet(): void
    {
        $notNow = Chronos::yesterday();
        Chronos::setTestNow($notNow);

        $this->assertSame((string)$notNow, (string)Chronos::now());
    }

    /**
     * Ensure that using test now doesn't mutate test now.
     */
    public function testNowNoMutateDateTime(): void
    {
        $value = '2018-06-21 10:11:12';
        $notNow = new Chronos($value);
        Chronos::setTestNow($notNow);

        $instance = new Chronos('-10 minutes');
        $this->assertSame('10:01:12', $instance->format('H:i:s'));

        $instance = new Chronos('-10 minutes');
        $this->assertSame('10:01:12', $instance->format('H:i:s'));
    }

    /**
     * Ensure that using test now doesn't mutate test now.
     */
    public function testNowNoMutateDate(): void
    {
        $value = '2018-06-21 10:11:12';
        $notNow = new Chronos($value);
        Chronos::setTestNow($notNow);

        $instance = new ChronosDate('-1 day');
        $this->assertSame('2018-06-20 00:00:00', $instance->format('Y-m-d H:i:s'));

        $instance = new ChronosDate('-1 day');
        $this->assertSame('2018-06-20 00:00:00', $instance->format('Y-m-d H:i:s'));

        $instance = new ChronosDate('-23 hours');
        $this->assertSame('2018-06-20 00:00:00', $instance->format('Y-m-d H:i:s'));
    }

    public function testParseWithTestValueSet(): void
    {
        $notNow = Chronos::yesterday();
        Chronos::setTestNow($notNow);

        $this->assertSame((string)$notNow, (string)Chronos::parse());
        $this->assertSame((string)$notNow, (string)Chronos::parse(null));
        $this->assertSame((string)$notNow, (string)Chronos::parse(''));
        $this->assertSame((string)$notNow, (string)Chronos::parse('now'));
    }

    public function testParseRelativeWithTestValueSet(): void
    {
        $notNow = Chronos::parse('2013-09-01 05:15:05');
        Chronos::setTestNow($notNow);

        $this->assertSame('2013-09-01 06:30:00', Chronos::parse('6:30')->toDateTimeString());
        $this->assertSame('2013-09-01 06:30:00', Chronos::parse('6:30:00')->toDateTimeString());
        $this->assertSame('2013-09-01 06:30:00', Chronos::parse('06:30:00')->toDateTimeString());

        $this->assertSame('2013-09-01 05:10:05', Chronos::parse('5 minutes ago')->toDateTimeString());

        $this->assertSame('2013-08-25 05:15:05', Chronos::parse('1 week ago')->toDateTimeString());

        $this->assertSame('2013-09-02 00:00:00', Chronos::parse('tomorrow')->toDateTimeString());
        $this->assertSame('2013-09-01 00:00:00', Chronos::parse('today')->toDateTimeString());
        $this->assertSame('2013-09-01 00:00:00', Chronos::parse('midnight')->toDateTimeString());
        $this->assertSame('2013-08-31 00:00:00', Chronos::parse('yesterday')->toDateTimeString());

        $this->assertSame('2013-09-02 05:15:05', Chronos::parse('+1 day')->toDateTimeString());
        $this->assertSame('2013-08-31 05:15:05', Chronos::parse('-1 day')->toDateTimeString());

        $this->assertSame('2013-09-02 00:00:00', Chronos::parse('next monday')->toDateTimeString());
        $this->assertSame('2013-09-03 00:00:00', Chronos::parse('next tuesday')->toDateTimeString());
        $this->assertSame('2013-09-04 00:00:00', Chronos::parse('next wednesday')->toDateTimeString());
        $this->assertSame('2013-09-05 00:00:00', Chronos::parse('next thursday')->toDateTimeString());
        $this->assertSame('2013-09-06 00:00:00', Chronos::parse('next friday')->toDateTimeString());
        $this->assertSame('2013-09-07 00:00:00', Chronos::parse('next saturday')->toDateTimeString());
        $this->assertSame('2013-09-08 00:00:00', Chronos::parse('next sunday')->toDateTimeString());

        $this->assertSame('2013-08-26 00:00:00', Chronos::parse('last monday')->toDateTimeString());
        $this->assertSame('2013-08-27 00:00:00', Chronos::parse('last tuesday')->toDateTimeString());
        $this->assertSame('2013-08-28 00:00:00', Chronos::parse('last wednesday')->toDateTimeString());
        $this->assertSame('2013-08-29 00:00:00', Chronos::parse('last thursday')->toDateTimeString());
        $this->assertSame('2013-08-30 00:00:00', Chronos::parse('last friday')->toDateTimeString());
        $this->assertSame('2013-08-31 00:00:00', Chronos::parse('last saturday')->toDateTimeString());
        $this->assertSame('2013-08-25 00:00:00', Chronos::parse('last sunday')->toDateTimeString());

        $this->assertSame('2013-09-02 00:00:00', Chronos::parse('this monday')->toDateTimeString());
        $this->assertSame('2013-09-03 00:00:00', Chronos::parse('this tuesday')->toDateTimeString());
        $this->assertSame('2013-09-04 00:00:00', Chronos::parse('this wednesday')->toDateTimeString());
        $this->assertSame('2013-09-05 00:00:00', Chronos::parse('this thursday')->toDateTimeString());
        $this->assertSame('2013-09-06 00:00:00', Chronos::parse('this friday')->toDateTimeString());
        $this->assertSame('2013-09-07 00:00:00', Chronos::parse('this saturday')->toDateTimeString());
        $this->assertSame('2013-09-01 00:00:00', Chronos::parse('this sunday')->toDateTimeString());

        $this->assertSame('2013-10-01 05:15:05', Chronos::parse('first day of next month')->toDateTimeString());
        $this->assertSame('2013-09-30 05:15:05', Chronos::parse('last day of this month')->toDateTimeString());
    }

    public function testParseRelativeWithMinusSignsInDate(): void
    {
        $notNow = Chronos::parse('2013-09-01 05:15:05');
        Chronos::setTestNow($notNow);

        $this->assertSame('2000-01-03 00:00:00', Chronos::parse('2000-1-3')->toDateTimeString());
        $this->assertSame('2000-10-10 00:00:00', Chronos::parse('2000-10-10')->toDateTimeString());
    }

    /**
     * @return array<array{string, string}>
     */
    public static function incompleteStringProvider(): array
    {
        return [
            ['noon', '2013-09-01 12:00:00'],
            ['3pm', '2013-09-01 15:00:00'],
            ['10:00am', '2013-09-01 10:00:00'],
            ['monday', '2013-09-02 00:00:00'],
            ['sat 10:00', '2013-09-07 10:00:00'],
            ['2 days', '2013-09-03 05:15:05'],
            ['1 week', '2013-09-08 05:15:05'],
            ['March 10', '2013-03-10 00:00:00'],
            ['15:00 March 10', '2013-03-10 15:00:00'],
            ['last day of february', '2013-02-28 00:00:00'],
            ['January 3pm 2005', '2005-01-01 15:00:00'],
            ['10:00 2005', '2005-09-01 10:00:00'],
        ];
    }

    #[DataProvider('incompleteStringProvider')]
    public function testParseIncompleteStringWithTestValueSet(string $time, string $expected): void
    {
        Chronos::setTestNow('2013-09-01 05:15:05');

        $this->assertSame($expected, Chronos::parse($time)->toDateTimeString());
    }

    /**
     * Strings with a complete date give the same result with and without a test now.
     */
    public function testParseCompleteDateWithTestValueSet(): void
    {
        Chronos::setTestNow('2013-09-01 05:15:05');

        $this->assertSame('2005-08-15T15:52:01+00:00', Chronos::parse('Mon, 15 Aug 2005 15:52:01 +0000')->toIso8601String());
        $this->assertSame('2005-08-15T15:52:01+02:00', Chronos::parse('20050815T155201+0200')->toIso8601String());
        $this->assertSame('2005-08-16 00:00:00', Chronos::parse('08/15/2005 +1 day')->toDateTimeString());
        $this->assertSame('2020-01-01 00:00:00', Chronos::parse('first day of january 2020')->toDateTimeString());
    }

    public function testParseInvalidStringWithTestValueSet(): void
    {
        Chronos::setTestNow('2013-09-01 05:15:05');

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Failed to parse time string (next foo)');
        Chronos::parse('next foo');
    }

    public function testParseWithTimeZone(): void
    {
        $notNow = Chronos::parse('2013-07-01 12:00:00', 'America/New_York');
        Chronos::setTestNow($notNow);

        $this->assertSame('2013-07-01T12:00:00-04:00', Chronos::parse('now')->toIso8601String());
        $this->assertSame('2013-07-01T11:00:00-05:00', Chronos::parse('now', 'America/Mexico_City')->toIso8601String());
        $this->assertSame('2013-07-01T09:00:00-07:00', Chronos::parse('now', 'America/Vancouver')->toIso8601String());
    }

    public function testParseRelativeWithTimeZone(): void
    {
        $notNow = Chronos::parse('2013-07-01 12:00:00', 'America/New_York');
        Chronos::setTestNow($notNow);

        $this->assertSame('2013-07-01T10:55:00-05:00', Chronos::parse('5 minutes ago', 'America/Mexico_City')->toIso8601String());
        $this->assertSame('2013-07-01 10:55:00', Chronos::parse('5 minutes ago', 'America/Mexico_City')->toDateTimeString());
    }

    /**
     * Test parse() with relative values and timezones
     */
    public function testParseRelativeWithTimezoneAndTestValueSet(): void
    {
        $notNow = Chronos::parse('2013-07-01 12:00:00', 'America/New_York');
        Chronos::setTestNow($notNow);

        $this->assertSame('06:30:00', Chronos::parse('2013-07-01 06:30:00', 'America/Mexico_City')->toTimeString());
        $this->assertSame('06:30:00', Chronos::parse('6:30', 'America/Mexico_City')->toTimeString());

        $this->assertSame('2013-07-01T06:30:00-04:00', Chronos::parse('2013-07-01 06:30:00')->toIso8601String());
        $this->assertSame('2013-07-01T06:30:00-05:00', Chronos::parse('2013-07-01 06:30:00', 'America/Mexico_City')->toIso8601String());

        $this->assertSame('2013-07-01T06:30:00-04:00', Chronos::parse('06:30')->toIso8601String());
        $this->assertSame('2013-07-01T06:30:00-04:00', Chronos::parse('6:30')->toIso8601String());
        $this->assertSame('2013-07-01T06:30:00-05:00', Chronos::parse('6:30', 'America/Mexico_City')->toIso8601String());

        $this->assertSame('2013-07-01T06:30:00-05:00', Chronos::parse('6:30:00', 'America/Mexico_City')->toIso8601String());
        $this->assertSame('2013-07-01T06:30:00-05:00', Chronos::parse('06:30:00', 'America/Mexico_City')->toIso8601String());
    }

    /**
     * The day is the one in the time zone of the result, not the one of the test now.
     */
    public function testParseTimeOnAnotherDayWithTimezoneAndTestValueSet(): void
    {
        Chronos::setTestNow(new Chronos('2013-07-01 23:00:00', 'UTC'));

        $this->assertSame('2013-07-02T10:00:00+09:00', Chronos::parse('10:00', 'Asia/Tokyo')->toIso8601String());
        $this->assertSame('2013-07-02T10:00:00+02:00', Chronos::parse('10:00 Europe/Paris')->toIso8601String());
        $this->assertSame('2013-07-03T00:00:00+02:00', Chronos::parse('tomorrow Europe/Paris')->toIso8601String());

        // PHP takes the day from the time zone argument or the default time zone here.
        $this->assertSame('2013-07-02T10:00:00+00:00', Chronos::parse('10:00 UTC', 'Asia/Tokyo')->toIso8601String());
        $this->assertSame('2013-07-01T10:00:00+02:00', Chronos::parse('10:00 +02:00')->toIso8601String());
    }

    public function testNullTimezone(): void
    {
        $c = new Chronos('2016-01-01 00:00:00', 'Europe/Copenhagen');
        Chronos::setTestNow($c);

        $result = new Chronos('now');
        $this->assertSame((new DateTimeZone('America/Toronto'))->getName(), $result->tz->getName());
        $this->assertSame('2015-12-31 18:00:00', $result->format('Y-m-d H:i:s'));
        $this->assertSame((new DateTimeZone('Europe/Copenhagen'))->getName(), Chronos::getTestNow()->tz->getName());
    }

    /**
     * Test that setting testNow() on one class sets it on all of the chronos classes.
     */
    public function testSetTestNowSingular(): void
    {
        $c = new Chronos('2016-01-03 00:00:00', 'Europe/Copenhagen');
        Chronos::setTestNow($c);

        $this->assertSame($c, Chronos::getTestNow());
    }

    public function testWithTestNowSetsAndRestoresNull(): void
    {
        $this->assertNull(Chronos::getTestNow());

        $result = Chronos::withTestNow('2023-06-15 12:00:00', function (): string {
            $this->assertNotNull(Chronos::getTestNow());
            $this->assertSame('2023-06-15', Chronos::now()->format('Y-m-d'));

            return 'callback result';
        });

        $this->assertSame('callback result', $result);
        $this->assertNull(Chronos::getTestNow());
    }

    public function testWithTestNowRestoresPreviousTestNow(): void
    {
        $original = new Chronos('2020-01-01 00:00:00');
        Chronos::setTestNow($original);

        Chronos::withTestNow('2023-06-15 12:00:00', function (): void {
            $this->assertSame('2023-06-15', Chronos::now()->format('Y-m-d'));
        });

        $this->assertSame($original, Chronos::getTestNow());
        $this->assertSame('2020-01-01', Chronos::now()->format('Y-m-d'));
    }

    public function testWithTestNowNested(): void
    {
        Chronos::setTestNow('2020-01-01 00:00:00');

        Chronos::withTestNow('2021-06-15 00:00:00', function (): void {
            $this->assertSame('2021-06-15', Chronos::now()->format('Y-m-d'));

            Chronos::withTestNow('2022-12-25 00:00:00', function (): void {
                $this->assertSame('2022-12-25', Chronos::now()->format('Y-m-d'));
            });

            $this->assertSame('2021-06-15', Chronos::now()->format('Y-m-d'));
        });

        $this->assertSame('2020-01-01', Chronos::now()->format('Y-m-d'));
    }

    public function testWithTestNowRestoresOnException(): void
    {
        $original = new Chronos('2020-01-01 00:00:00');
        Chronos::setTestNow($original);

        try {
            Chronos::withTestNow('2023-06-15 12:00:00', function (): void {
                throw new RuntimeException('Test exception');
            });
            $this->fail('Exception should have been thrown');
        } catch (RuntimeException $e) {
            $this->assertSame('Test exception', $e->getMessage());
        }

        $this->assertSame($original, Chronos::getTestNow());
    }

    public function testWithTestNowWithChronosInstance(): void
    {
        $testTime = new Chronos('2023-06-15 14:30:00');

        $result = Chronos::withTestNow($testTime, function (): string {
            return Chronos::now()->format('Y-m-d H:i:s');
        });

        $this->assertSame('2023-06-15 14:30:00', $result);
        $this->assertNull(Chronos::getTestNow());
    }

    public function testWithTestNowWithNull(): void
    {
        Chronos::setTestNow('2020-01-01 00:00:00');

        Chronos::withTestNow(null, function (): void {
            $this->assertNull(Chronos::getTestNow());
        });

        $this->assertSame('2020-01-01', Chronos::now()->format('Y-m-d'));
    }
}
