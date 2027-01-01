<?php

/**
 * @file
 * Functions without a name.
 */

declare(strict_types=1);

$days = ['tent' => 7, 'camera' => 3, 'stove' => 7];
$extra = 2;

// An arrow function sees the variables around it.
$longer = array_map(fn (int $number) => $number + $extra, $days);
print implode(', ', $longer) . "\n";

// A closure only sees what "use" gives it.
$describe = function (string $item) use ($days): string {
  return "$item: {$days[$item]} days";
};
print $describe('camera') . "\n";

// Sort by the number of days, and keep the keys.
uasort($days, fn (int $a, int $b) => $a <=> $b);
print implode(', ', array_keys($days)) . "\n";

// The function itself, as a value.
print implode(', ', array_map(strtoupper(...), array_keys($days))) . "\n";
