<?php

/**
 * @file
 * Arrays: lists, dictionaries, and what happens when you copy one.
 */

declare(strict_types=1);

// A list. PHP numbers the values from 0.
$shelf = ['tripod', 'tent', 'stove'];
$shelf[] = 'camera';
print count($shelf) . ' items, the first is the ' . $shelf[0] . "\n";

// A dictionary: we choose the keys.
$days = [
  'camera' => 3,
  'tent' => 7,
];
$days['stove'] = 7;
foreach ($days as $item => $number) {
  print "$item: $number days\n";
}

// Is the key there, and what if it isn't?
var_dump(isset($days['kayak']));
print ($days['kayak'] ?? 1) . " day for anything else\n";

// Assigning an array makes a copy.
$copy = $shelf;
$copy[] = 'kayak';
print count($shelf) . ' on the shelf, ' . count($copy) . " in the copy\n";

// Arrays have no methods. Functions do the work.
$long = array_filter($days, fn (int $number) => $number > 3);
print implode(', ', array_keys($long)) . "\n";
