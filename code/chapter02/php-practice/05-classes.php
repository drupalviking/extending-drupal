<?php

/**
 * @file
 * Classes, interfaces, a trait and an enum at work.
 */

declare(strict_types=1);

require __DIR__ . '/autoload.php';

use GearLibrary\Practice\BorrowableInterface;
use GearLibrary\Practice\Camera;
use GearLibrary\Practice\Tent;

$tent = new Tent('Two-person tent');
$camera = new Camera('Mirrorless camera');
$camera->setSerialNumber('gl-0042');

foreach ([$tent, $camera] as $item) {
  print $item->label() . ': ' . $item->loanDays() . " days\n";
}

// An object that you assign is still the same object.
$same_tent = $tent;
$same_tent->markBroken();
var_dump($tent->isAvailable());

// Ask what an object can do, not what it is.
var_dump($camera instanceof BorrowableInterface);

// A readonly property can't be changed, not even from inside the class.
try {
  (function () {
    $this->name = 'Something else';
  })->call($camera);
}
catch (Error $error) {
  print $error->getMessage() . "\n";
}
