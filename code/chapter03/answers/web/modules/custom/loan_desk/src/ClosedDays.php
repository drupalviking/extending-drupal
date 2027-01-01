<?php

declare(strict_types=1);

namespace Drupal\loan_desk;

/**
 * The library is closed on weekends and holidays.
 */
class ClosedDays implements ClosedDaysInterface {

  /**
   * The holidays that are on the same date every year: month and day.
   */
  protected const HOLIDAYS = ['01-01', '12-24', '12-25', '12-26', '12-31'];

  /**
   * {@inheritdoc}
   */
  public function isClosed(\DateTimeImmutable $day): bool {
    return $this->isWeekend($day)
      || in_array($day->format('m-d'), self::HOLIDAYS, TRUE)
      || $this->isEaster($day);
  }

  /**
   * Says whether a day is a Saturday (6) or a Sunday (7).
   */
  protected function isWeekend(\DateTimeImmutable $day): bool {
    return (int) $day->format('N') >= 6;
  }

  /**
   * Says whether a day is between Good Friday and Easter Monday.
   */
  protected function isEaster(\DateTimeImmutable $day): bool {
    $sunday = $this->easterSunday((int) $day->format('Y'));
    $date = $day->format('Y-m-d');
    return $date >= $sunday->modify('-2 days')->format('Y-m-d')
      && $date <= $sunday->modify('+1 day')->format('Y-m-d');
  }

  /**
   * Works out the date of Easter Sunday in the Gregorian calendar.
   *
   * This is the method known as the anonymous Gregorian algorithm.
   */
  protected function easterSunday(int $year): \DateTimeImmutable {
    $a = $year % 19;
    $b = intdiv($year, 100);
    $c = $year % 100;
    $d = intdiv($b, 4);
    $e = $b % 4;
    $f = intdiv($b + 8, 25);
    $g = intdiv($b - $f + 1, 3);
    $h = (19 * $a + $b - $d - $g + 15) % 30;
    $i = intdiv($c, 4);
    $k = $c % 4;
    $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
    $m = intdiv($a + 11 * $h + 22 * $l, 451);
    $month = intdiv($h + $l - 7 * $m + 114, 31);
    $day = ($h + $l - 7 * $m + 114) % 31 + 1;
    return new \DateTimeImmutable("$year-$month-$day");
  }

}
