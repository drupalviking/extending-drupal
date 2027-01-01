<?php

declare(strict_types=1);

namespace Drupal\loan_desk\Controller;

use Drupal\Core\Controller\ControllerBase;

/**
 * Builds the page that says when a loan is due back.
 */
class BorrowTodayController extends ControllerBase {

  /**
   * Builds the page.
   *
   * @return array
   *   A render array.
   */
  public function page(): array {
    $due = new \DateTimeImmutable('+7 days');
    return [
      '#markup' => $this->t('Borrow something today, and bring it back by @date.', [
        '@date' => $due->format('l, F j'),
      ]),
    ];
  }

}
