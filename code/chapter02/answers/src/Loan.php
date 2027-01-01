<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * One item, borrowed on one day.
 */
class Loan {

  public function __construct(
    public readonly BorrowableInterface $item,
    public readonly \DateTimeImmutable $borrowed,
  ) {}

  /**
   * Gets the day that the item is due back.
   */
  public function due(): \DateTimeImmutable {
    return $this->borrowed->modify('+' . $this->item->loanDays() . ' days');
  }

  /**
   * Says whether the item should have been back already.
   */
  public function isOverdue(ClockInterface $clock): bool {
    return $clock->today() > $this->due();
  }

}
