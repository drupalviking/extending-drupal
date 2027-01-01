<?php

declare(strict_types=1);

namespace Drupal\loan_desk\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\Core\Url;

/**
 * The hooks that Loan Desk takes part in.
 */
class LoanDeskHooks {

  use StringTranslationTrait;

  /**
   * Implements hook_help().
   */
  #[Hook('help')]
  public function help(string $route_name, RouteMatchInterface $route_match): ?array {
    if ($route_name !== 'help.page.loan_desk') {
      return NULL;
    }
    return [
      '#markup' => $this->t('Loan Desk works out when borrowed equipment has to be back. See <a href=":url">what you get if you borrow something today</a>.', [
        ':url' => Url::fromRoute('loan_desk.borrow_today')->toString(),
      ]),
    ];
  }

}
