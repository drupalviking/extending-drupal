<?php

/**
 * @file
 * Reading an attribute, as Drupal does when it looks for plugins and hooks.
 */

declare(strict_types=1);

require __DIR__ . '/autoload.php';

use GearLibrary\Practice\LendingRule;
use GearLibrary\Practice\OneCameraEach;

$class = new ReflectionClass(OneCameraEach::class);
foreach ($class->getAttributes(LendingRule::class) as $attribute) {
  $rule = $attribute->newInstance();
  print $rule->id . ': ' . $rule->label . "\n";
}
