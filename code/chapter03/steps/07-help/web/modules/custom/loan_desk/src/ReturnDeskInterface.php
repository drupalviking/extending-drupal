<?php

declare(strict_types=1);

namespace Drupal\loan_desk;

/**
 * Knows when things are due back.
 */
interface ReturnDeskInterface {

  /**
   * Works out when something that's borrowed today is due back.
   *
   * If the library is closed on that day, it's due on the next day that the
   * library is open.
   *
   * @param int $days
   *   The number of days it's borrowed for, at least one.
   *
   * @return \DateTimeImmutable
   *   The day it's due, at midnight when the day begins.
   *
   * @throws \InvalidArgumentException
   *   If the number of days is less than one.
   */
  public function dueDate(int $days = 7): \DateTimeImmutable;

}
