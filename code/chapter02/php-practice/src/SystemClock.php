<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * Asks the computer.
 */
class SystemClock implements ClockInterface {

  /**
   * {@inheritdoc}
   */
  public function today(): \DateTimeImmutable {
    return new \DateTimeImmutable('today');
  }

}
