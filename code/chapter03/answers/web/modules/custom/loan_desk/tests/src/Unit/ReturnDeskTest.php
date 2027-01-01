<?php

declare(strict_types=1);

namespace Drupal\Tests\loan_desk\Unit;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\loan_desk\ClosedDays;
use Drupal\loan_desk\ReturnDesk;
use Drupal\Tests\UnitTestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;

/**
 * Tests when things are due back.
 */
#[CoversClass(ReturnDesk::class)]
#[CoversClass(ClosedDays::class)]
#[Group('loan_desk')]
class ReturnDeskTest extends UnitTestCase {

  /**
   * Tests the due date for loans that begin on different days.
   */
  #[DataProvider('loans')]
  public function testDueDate(string $today, int $days, string $expected): void {
    $due = $this->returnDesk($today)->dueDate($days);
    $this->assertSame($expected, $due->format('Y-m-d'));
  }

  /**
   * Gives the test its loans: today, the number of days, and the answer.
   */
  public static function loans(): array {
    return [
      'an ordinary week' => ['2037-02-02 10:00', 7, '2037-02-09'],
      'due on a Saturday' => ['2037-02-06 10:00', 1, '2037-02-09'],
      'due on a Sunday' => ['2037-02-06 10:00', 2, '2037-02-09'],
      'due on Good Friday' => ['2037-03-27 10:00', 7, '2037-04-07'],
      'due on Easter Monday' => ['2037-03-30 10:00', 7, '2037-04-07'],
      'due on Christmas Eve' => ['2037-12-17 10:00', 7, '2037-12-28'],
      'due on December 26' => ['2040-12-19 10:00', 7, '2040-12-27'],
      "due on New Year's Eve" => ['2037-12-28 10:00', 3, '2038-01-04'],
      'over the end of February' => ['2037-02-25 10:00', 7, '2037-03-04'],
      'borrowed a minute before midnight' => ['2037-02-02 23:59', 1, '2037-02-03'],
    ];
  }

  /**
   * Tests that nobody can borrow something for no days at all.
   */
  public function testNoDays(): void {
    $this->expectException(\InvalidArgumentException::class);
    $this->returnDesk('2037-02-02 10:00')->dueDate(0);
  }

  /**
   * Makes a return desk that believes it's a certain time.
   */
  protected function returnDesk(string $now): ReturnDesk {
    $time = $this->createStub(TimeInterface::class);
    $time->method('getRequestTime')->willReturn((new \DateTimeImmutable($now))->getTimestamp());
    return new ReturnDesk($time, new ClosedDays());
  }

}
