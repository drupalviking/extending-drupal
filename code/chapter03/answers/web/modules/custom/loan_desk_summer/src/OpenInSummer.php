<?php

declare(strict_types=1);

namespace Drupal\loan_desk_summer;

use Drupal\loan_desk\ClosedDays;

/**
 * Open every day from June to August, and as usual the rest of the year.
 */
class OpenInSummer extends ClosedDays {

  /**
   * {@inheritdoc}
   */
  public function isClosed(\DateTimeImmutable $day): bool {
    $month = (int) $day->format('n');
    return ($month < 6 || $month > 8) && parent::isClosed($day);
  }

}
