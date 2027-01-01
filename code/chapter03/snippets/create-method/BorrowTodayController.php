<?php

declare(strict_types=1);

namespace Drupal\loan_desk\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Datetime\DateFormatterInterface;
use Drupal\loan_desk\ReturnDeskInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Builds the page that says when a loan is due back.
 */
class BorrowTodayController extends ControllerBase {

  public function __construct(
    protected readonly ReturnDeskInterface $returnDesk,
    protected readonly DateFormatterInterface $dateFormatter,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): static {
    return new static(
      $container->get(ReturnDeskInterface::class),
      $container->get('date.formatter'),
    );
  }

  /**
   * Builds the page.
   *
   * @return array
   *   A render array.
   */
  public function page(): array {
    $due = $this->returnDesk->dueDate();
    return [
      '#markup' => $this->t('Borrow something today, and bring it back by @date.', [
        '@date' => $this->dateFormatter->format($due->getTimestamp(), 'custom', 'l, F j'),
      ]),
    ];
  }

}
