<?php

declare(strict_types=1);

namespace Drupal\loan_desk\Controller;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Datetime\DateFormatterInterface;
use Drupal\loan_desk\ClosedDaysInterface;
use Drupal\loan_desk\ReturnDeskInterface;

/**
 * Builds the page that says when a loan is due back.
 */
class BorrowTodayController extends ControllerBase {

  public function __construct(
    protected readonly ReturnDeskInterface $returnDesk,
    protected readonly DateFormatterInterface $dateFormatter,
    protected readonly ClosedDaysInterface $closedDays,
    protected readonly TimeInterface $time,
  ) {}

  /**
   * Builds the page.
   *
   * @param int $days
   *   The number of days, from the address.
   *
   * @return array
   *   A render array.
   */
  public function page(int $days): array {
    $today = (new \DateTimeImmutable())->setTimestamp($this->time->getRequestTime());
    if ($this->closedDays->isClosed($today)) {
      return [
        '#markup' => $this->t('The library is closed today.'),
      ];
    }
    $due = $this->returnDesk->dueDate($days);
    return [
      '#markup' => $this->t('Borrow something today, and bring it back by @date.', [
        '@date' => $this->dateFormatter->format($due->getTimestamp(), 'custom', 'l, F j'),
      ]),
    ];
  }

}
