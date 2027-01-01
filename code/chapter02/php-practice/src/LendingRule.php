<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * An attribute that marks a class as a rule for lending.
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
class LendingRule {

  public function __construct(
    public readonly string $id,
    public readonly string $label,
  ) {}

}
