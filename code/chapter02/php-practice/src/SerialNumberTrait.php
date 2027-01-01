<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * For gear with a serial number.
 */
trait SerialNumberTrait {

  /**
   * The serial number, if somebody has written it down.
   */
  protected ?string $serialNumber = NULL;

  /**
   * Sets the serial number.
   */
  public function setSerialNumber(string $number): static {
    $this->serialNumber = strtoupper($number);
    return $this;
  }

  /**
   * Gets the serial number.
   */
  public function getSerialNumber(): string {
    return $this->serialNumber ?? 'unknown';
  }

}
