<?php

/**
 * @file
 * Variables, strings and comparisons.
 */

declare(strict_types=1);

$item = 'Tripod';
$days = 3;

// A dot joins strings. A plus sign only adds numbers.
print 'Item: ' . $item . "\n";

// Double quotes fill in variables. Single quotes don't.
print "The $item is out for $days days.\n";
print 'The $item is out for $days days.' . "\n";

// == converts the values before it compares them. === doesn't.
var_dump('3' == 3);
var_dump('3' === 3);

// ?? gives a value to use when there's nothing on the left.
$note = NULL;
print $note ?? 'No note';
print "\n";
