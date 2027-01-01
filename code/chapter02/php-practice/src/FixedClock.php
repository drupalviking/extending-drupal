<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * Always says the same day, for trying things out.
 */
class FixedClock implements ClockInterface {

  public function __construct(
    protected readonly string $date,
  ) {}

  /**
   * {@inheritdoc}
   */
  public function today(): \DateTimeImmutable {
    return new \DateTimeImmutable($this->date);
  }

}
