<?php

declare(strict_types=1);

namespace Drupal\loan_desk;

use Drupal\Component\Datetime\TimeInterface;

/**
 * Works out return dates, and skips the weekends.
 */
class ReturnDesk implements ReturnDeskInterface {

  public function __construct(
    protected readonly TimeInterface $time,
  ) {}

  /**
   * {@inheritdoc}
   */
  public function dueDate(int $days = 7): \DateTimeImmutable {
    if ($days < 1) {
      throw new \InvalidArgumentException('A loan is for at least one day.');
    }
    $due = $this->today()->modify("+$days days");
    // 6 is Saturday, and 7 is Sunday.
    while ((int) $due->format('N') >= 6) {
      $due = $due->modify('+1 day');
    }
    return $due;
  }

  /**
   * Gets today's date, in the time zone of the visitor or the site.
   */
  protected function today(): \DateTimeImmutable {
    return (new \DateTimeImmutable())
      ->setTimestamp($this->time->getRequestTime())
      ->setTime(0, 0);
  }

}
