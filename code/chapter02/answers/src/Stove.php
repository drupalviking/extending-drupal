<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * A camping stove.
 */
class Stove extends GearBase {

  protected const DEFAULT_DAYS = 5;

  /**
   * {@inheritdoc}
   */
  protected function kind(): string {
    return 'stove';
  }

}
