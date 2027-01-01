<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * A tent.
 */
class Tent extends GearBase {

  /**
   * {@inheritdoc}
   */
  protected function kind(): string {
    return 'tent';
  }

}
