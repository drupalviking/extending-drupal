<?php

/**
 * @file
 * Answers to Chapter 2's exercises 1, 2 and 3.
 */

declare(strict_types=1);

require __DIR__ . '/autoload.php';

use GearLibrary\Practice\Camera;
use GearLibrary\Practice\Condition;
use GearLibrary\Practice\FixedClock;
use GearLibrary\Practice\GearBase;
use GearLibrary\Practice\Loan;
use GearLibrary\Practice\Stove;
use GearLibrary\Practice\Tent;

/**
 * Gets the labels of everything that can be lent out, in order.
 *
 * @param \GearLibrary\Practice\GearBase[] $gear
 *   The gear.
 *
 * @return string[]
 *   The labels.
 */
function available_labels(array $gear): array {
  $available = array_filter($gear, fn (GearBase $item) => $item->isAvailable());
  $labels = array_map(fn (GearBase $item) => $item->label(), $available);
  sort($labels);
  return $labels;
}

$gear = [
  new Tent('Two-person tent'),
  new Stove('Gas stove'),
  new Camera('Old camera', Condition::Broken),
];
print implode("\n", available_labels($gear)) . "\n";

$loan = new Loan(new Stove('Gas stove'), new DateTimeImmutable('2037-02-02'));
print 'Due ' . $loan->due()->format('F j, Y') . "\n";
var_dump($loan->isOverdue(new FixedClock('2037-02-07')));
var_dump($loan->isOverdue(new FixedClock('2037-02-08')));
