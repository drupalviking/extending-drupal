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
    return [
      '#markup' => $this->t('The loan desk is open.'),
    ];
  }

}
