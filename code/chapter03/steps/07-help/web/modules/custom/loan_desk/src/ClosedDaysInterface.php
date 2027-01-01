<?php

declare(strict_types=1);

namespace Drupal\loan_desk;

/**
 * Knows when the library is closed.
 */
interface ClosedDaysInterface {

  /**
   * Says whether the library is closed on a certain day.
   */
  public function isClosed(\DateTimeImmutable $day): bool;

}
