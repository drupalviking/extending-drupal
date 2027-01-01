<?php

/**
 * @file
 * Types on functions, and what PHP does when they don't match.
 */

declare(strict_types=1);

/**
 * Describes a loan.
 *
 * @param string $item
 *   What was borrowed.
 * @param int $days
 *   For how many days.
 * @param string|null $note
 *   A note from the desk, if there is one.
 *
 * @return string
 *   The description.
 */
function describe_loan(string $item, int $days, ?string $note = NULL): string {
  $text = "$item for $days days";
  return $note === NULL ? $text : "$text ($note)";
}

print describe_loan('Tent', 7) . "\n";
print describe_loan('Tent', 7, 'one peg missing') . "\n";

// Named arguments: say which one you mean.
print describe_loan(days: 3, item: 'Camera') . "\n";

// A text where there should be a number.
try {
  print describe_loan('Stove', '7') . "\n";
}
catch (TypeError $error) {
  print get_class($error) . ': ' . $error->getMessage() . "\n";
}
