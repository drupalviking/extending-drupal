<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * Knows when things are due back.
 */
class ReturnDesk {

  public function __construct(
    protected readonly ClockInterface $clock,
  ) {}

  /**
   * Works out when an item is due, if it's borrowed today.
   */
  public function dueDate(BorrowableInterface $item): \DateTimeImmutable {
    return $this->clock->today()->modify('+' . $item->loanDays() . ' days');
  }

}
