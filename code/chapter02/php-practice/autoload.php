<?php

/**
 * @file
 * Tells PHP where our classes are. In Drupal, Composer does this for us.
 */

declare(strict_types=1);

spl_autoload_register(function (string $class): void {
  $prefix = 'GearLibrary\\Practice\\';
  if (str_starts_with($class, $prefix)) {
    $name = substr($class, strlen($prefix));
    require __DIR__ . '/src/' . str_replace('\\', '/', $name) . '.php';
  }
});
