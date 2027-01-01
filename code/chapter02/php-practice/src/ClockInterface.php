<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * Knows what day it is.
 */
interface ClockInterface {

  /**
   * Gets today's date.
   */
  public function today(): \DateTimeImmutable;

}
