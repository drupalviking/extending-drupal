<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * What all gear has in common.
 */
abstract class GearBase implements BorrowableInterface {

  /**
   * The number of days for gear that doesn't say anything else.
   */
  protected const DEFAULT_DAYS = 7;

  public function __construct(
    protected readonly string $name,
    protected Condition $condition = Condition::Good,
  ) {}

  /**
   * {@inheritdoc}
   */
  public function label(): string {
    return $this->name . ' (' . $this->kind() . ')';
  }

  /**
   * {@inheritdoc}
   */
  public function loanDays(): int {
    return static::DEFAULT_DAYS;
  }

  /**
   * Says whether the item can be lent out now.
   */
  public function isAvailable(): bool {
    return $this->condition->canBeLent();
  }

  /**
   * Writes down that the item is broken.
   */
  public function markBroken(): void {
    $this->condition = Condition::Broken;
  }

  /**
   * Gets the kind of gear, such as "tent".
   */
  abstract protected function kind(): string;

}
