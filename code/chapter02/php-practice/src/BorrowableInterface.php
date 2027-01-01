<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * Something that the gear library lends out.
 */
interface BorrowableInterface {

  /**
   * Gets the name that people know it by.
   */
  public function label(): string;

  /**
   * Gets the number of days that it can be borrowed for.
   */
  public function loanDays(): int;

}
