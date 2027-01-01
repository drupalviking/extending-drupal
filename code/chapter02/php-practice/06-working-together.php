<?php

/**
 * @file
 * Objects that are given what they need.
 */

declare(strict_types=1);

require __DIR__ . '/autoload.php';

use GearLibrary\Practice\FixedClock;
use GearLibrary\Practice\ReturnDesk;
use GearLibrary\Practice\SystemClock;
use GearLibrary\Practice\Tent;

$tent = new Tent('Two-person tent');

// On the site: today's real date.
$desk = new ReturnDesk(new SystemClock());
print 'Borrowed today, due ' . $desk->dueDate($tent)->format('l, F j, Y') . "\n";

// To check our work: a day that we chose.
$desk = new ReturnDesk(new FixedClock('2037-02-25'));
print 'Borrowed on February 25, 2037, due ' . $desk->dueDate($tent)->format('l, F j, Y') . "\n";
