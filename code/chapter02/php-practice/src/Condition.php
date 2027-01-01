<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * The state that an item is in.
 */
enum Condition: string {

  case Good = 'good';
  case Worn = 'worn';
  case Broken = 'broken';

  /**
   * Says whether an item in this state can be lent out.
   */
  public function canBeLent(): bool {
    return $this !== self::Broken;
  }

}
