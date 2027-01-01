<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * A camera. Everybody wants one, so they go out for a shorter time.
 */
class Camera extends GearBase {

  use SerialNumberTrait;

  protected const DEFAULT_DAYS = 3;

  /**
   * {@inheritdoc}
   */
  public function label(): string {
    return parent::label() . ', no. ' . $this->getSerialNumber();
  }

  /**
   * {@inheritdoc}
   */
  protected function kind(): string {
    return 'camera';
  }

}
