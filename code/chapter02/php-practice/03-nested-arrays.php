<?php

/**
 * @file
 * Arrays in arrays, which is how Drupal describes pages and forms.
 */

declare(strict_types=1);

$form = [
  'item' => [
    '#type' => 'textfield',
    '#title' => 'What would you like to borrow?',
    '#required' => TRUE,
  ],
  'dates' => [
    'from' => [
      '#type' => 'date',
      '#title' => 'From',
    ],
  ],
];

// Read a value by following the keys.
print $form['dates']['from']['#title'] . "\n";

// Change one, and add one.
$form['item']['#title'] = 'Which item?';
$form['dates']['to'] = [
  '#type' => 'date',
  '#title' => 'To',
];
print implode(', ', array_keys($form['dates'])) . "\n";

// Go through them, and leave out the keys that start with #.
foreach ($form['item'] as $key => $value) {
  print $key . ': ' . var_export($value, TRUE) . "\n";
}
