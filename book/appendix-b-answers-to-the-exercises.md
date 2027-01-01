# Appendix B: Answers to the Exercises

Try the exercises yourself first. You learn more from ten minutes of being stuck than from reading the answer right away. But nobody is watching, and if you're working through the book on your own, this is the teacher you can ask.

There's often more than one good answer. If yours works, and you can explain why, it's right too.

## Chapter 1: Developing for Drupal

**1. The route for `/admin/content`.** Ask for it with `ddev dr route --path=/admin/content`:

```text
name: system.admin_content
path: /admin/content
defaults:
  _controller: 'Drupal\views\Routing\ViewPageController::handle'
  _title_callback: 'Drupal\views\Routing\ViewPageController::getTitle'
  view_id: content
  display_id: page_1
  _view_display_show_admin_links: false
requirements:
  _permission: 'access content overview'
  _format: html
```

The route is called `system.admin_content`, and the permission is `access content overview`. Look at the controller too: it belongs to Views. The list of content is a view, so a site builder can change it in the browser like any other list.

**2. The two visits in the log.** Look under **Reports** > **Recent log messages**, or run `ddev dr watchdog:show`. The first visit has the type *page not found*, and the message is the address. The second has the type *access denied*, and its message ends like this:

```text
The 'access content overview' permission is required.
```

The visitor was only told that they couldn't see the page. The log says which permission was missing. That's on purpose: it helps you, and it would help somebody who's trying to break in. When a user tells you that they can't get to a page, look here first.

**3. The Librarian role.** After you've added the role, `ddev dr config:status` shows it:

```text
+---------------------+------------+
| Name                | State      |
+---------------------+------------+
| user.role.librarian | Only in DB |
+---------------------+------------+
```

*Only in DB* means that the role is in the database, and there's no file for it yet. Export it and commit it:

```bash
ddev dr config:export -y
git add config/sync
git commit -m "Add the Librarian role"
```

The file is `config/sync/user.role.librarian.yml`. Open it: it has the role's name and a list of its permissions. When a colleague imports your configuration, they get the role too.

**4. The breakpoint in the login form.** The top of the stack shows `UserLoginForm->buildForm()`, called by `FormBuilder`, which was called by `FormController->getContentResult()`. So that's the controller from step 8 in "The details". Drupal provides it for every route that has a `_form`, and it asks the form builder for the form.

Further down you find `EarlyRenderingControllerWrapperSubscriber`, one of Drupal's event subscribers, and at the bottom a line that says `fiber`. You might have expected the kernel and `index.php` there. A **fiber** is a piece of PHP code that can be paused and continued, and Drupal runs controllers in one. A fiber has a call stack of its own, so the debugger only shows what has happened inside it. The kernel is still there, waiting outside.

When you load the page again, the debugger doesn't stop in the form. The first visit stored the finished page in the page cache, and the second visit got that copy, before Drupal had even looked for a route. Your breakpoint in `web/index.php` still stops both times, because every request goes through that file.

**5. Who listens for `kernel.terminate`?** Search for it in core's code:

```bash
grep -rl "KernelEvents::TERMINATE" web/core/lib web/core/modules --include="*.php"
```

Leave out the files in `tests` folders, and there are four:

- **`AutomatedCron`**, in the Automated Cron module, runs the scheduled tasks when it's time for them.
- **`UserRequestSubscriber`**, in the User module, writes down when the user was last seen, at most once every three minutes unless the site's settings say otherwise.
- **`ResourceObjectNormalizationCacher`**, in the JSON:API module, saves finished pieces of its answers in the cache, so the next answer is faster.
- **`MaintenanceModeSubscriber`**, in core itself, writes in the log that somebody has put the site into maintenance mode, or taken it out.

What they have in common is that the visitor doesn't need the result to read the page. When you write something that takes time, ask yourself the same question: does anybody have to wait for this?

## Chapter 2: PHP for Programmers from C#, Java and Python

**1. The stove.** It goes in `php-practice/src/Stove.php`:

`php-practice/src/Stove.php` ([source](../code/chapter02/answers/src/Stove.php))

```php
<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * A camping stove.
 */
class Stove extends GearBase {

  protected const DEFAULT_DAYS = 5;

  /**
   * {@inheritdoc}
   */
  protected function kind(): string {
    return 'stove';
  }

}
```

Only two things are its own: the number of days, and what kind of gear it is. The rest comes from `GearBase`. It works because `loanDays()` says `static::DEFAULT_DAYS`, and so finds the stove's own number.

To print it with the others, add `new Stove('Gas stove')` to the array in `05-classes.php`, and a `use` line for it at the top.

**2. What isn't broken.** This is one way to do it:

`php-practice/answers.php`, `available_labels()` ([source](../code/chapter02/answers/answers.php))

```php
/**
 * Gets the labels of everything that can be lent out, in order.
 *
 * @param \GearLibrary\Practice\GearBase[] $gear
 *   The gear.
 *
 * @return string[]
 *   The labels.
 */
function available_labels(array $gear): array {
  $available = array_filter($gear, fn (GearBase $item) => $item->isAvailable());
  $labels = array_map(fn (GearBase $item) => $item->label(), $available);
  sort($labels);
  return $labels;
}
```

There are three steps, and each has a function of its own: keep what's available, turn each item into its label, and sort. You may have written a `foreach` loop with an `if` in it, and that's just as good. Some people find it easier to read.

Notice that the types say `GearBase`, and not `BorrowableInterface`. `isAvailable()` isn't in the interface, so an object that only keeps that promise may not have it. If you thought "then maybe it *should* be in the interface", you're thinking like somebody who designs classes.

**3. The loan.**

`php-practice/src/Loan.php` ([source](../code/chapter02/answers/src/Loan.php))

```php
<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * One item, borrowed on one day.
 */
class Loan {

  public function __construct(
    public readonly BorrowableInterface $item,
    public readonly \DateTimeImmutable $borrowed,
  ) {}

  /**
   * Gets the day that the item is due back.
   */
  public function due(): \DateTimeImmutable {
    return $this->borrowed->modify('+' . $this->item->loanDays() . ' days');
  }

  /**
   * Says whether the item should have been back already.
   */
  public function isOverdue(ClockInterface $clock): bool {
    return $clock->today() > $this->due();
  }

}
```

A stove that's borrowed on February 2, 2037 is due on February 7. On that day it isn't late yet, and the day after it is:

```php
$loan = new Loan(new Stove('Gas stove'), new DateTimeImmutable('2037-02-02'));
var_dump($loan->isOverdue(new FixedClock('2037-02-07')));
var_dump($loan->isOverdue(new FixedClock('2037-02-08')));
```

```text
bool(false)
bool(true)
```

Did you check both days? Most mistakes with dates are off by one, and they hide right at the edge. Without a clock that we can choose, we'd have to wait until 2037 to find out.

The clock comes in through the method here, and not through the constructor. A loan is a piece of *data*: what was borrowed, and when. It doesn't need a clock to be a loan, only to answer this one question. `ReturnDesk` is a *service*, which does a job, and it needs its clock every time. You'll meet the same difference in Drupal.

**4. The scheduled tasks.** The class is `AutomatedCron`, in `web/core/modules/automated_cron/src/EventSubscriber/AutomatedCron.php`, and the method is `onTerminate()`. It checks three things:

1. Is this a visit to the site, or somebody running a command in the terminal? For a command, it stops right away.
2. Is the interval more than zero? Zero means that it has been turned off.
3. Has enough time passed since the last time? It adds the interval to the time of the last run, and compares the result with the time of this request.

The interval comes from configuration, `automated_cron.settings`. A new site gets it from the module's file `config/install/automated_cron.settings.yml`, where it says `interval: 10800`. That's in seconds, so it's three hours. You may also have found it with `ddev dr config:get automated_cron.settings`, or in your own `config/sync` folder. They're all good answers, and the last two tell you what *your* site uses, which isn't always what it started with.

## Chapter 3: Your First Module

**1. December 26.** First, a year when it's a weekday. In 2037 it's a Saturday, so the library is closed anyway, and the test would pass without any change to the code. In 2040 it's a Wednesday. One more line in the list of loans:

```diff
--- web/modules/custom/loan_desk/tests/src/Unit/ReturnDeskTest.php (before)
+++ web/modules/custom/loan_desk/tests/src/Unit/ReturnDeskTest.php (after)
@@ -40,6 +40,7 @@
       'due on Good Friday' => ['2037-03-27 10:00', 7, '2037-04-07'],
       'due on Easter Monday' => ['2037-03-30 10:00', 7, '2037-04-07'],
       'due on Christmas Eve' => ['2037-12-17 10:00', 7, '2037-12-28'],
+      'due on December 26' => ['2040-12-19 10:00', 7, '2040-12-27'],
       "due on New Year's Eve" => ['2037-12-28 10:00', 3, '2038-01-04'],
       'over the end of February' => ['2037-02-25 10:00', 7, '2037-03-04'],
       'borrowed a minute before midnight' => ['2037-02-02 23:59', 1, '2037-02-03'],
```

Run it, and it fails: it expected December 27, and got December 26. Good! Now we know that the test can tell the difference. Then the code:

```diff
--- web/modules/custom/loan_desk/src/ClosedDays.php (before)
+++ web/modules/custom/loan_desk/src/ClosedDays.php (after)
@@ -12,7 +12,7 @@
   /**
    * The holidays that are on the same date every year: month and day.
    */
-  protected const HOLIDAYS = ['01-01', '12-24', '12-25', '12-31'];
+  protected const HOLIDAYS = ['01-01', '12-24', '12-25', '12-26', '12-31'];

   /**
    * {@inheritdoc}
```

If you wrote the code first and the test passed right away, you don't know whether it tests anything. That's the reason for the order.

**2. Closed today.** The controller needs to know two more things: what's closed, and what time it is. Both are services, so it asks for them in the constructor. This is the controller with exercise 3 done as well, and that's where `$days` comes from:

`web/modules/custom/loan_desk/src/Controller/BorrowTodayController.php` ([source](../code/chapter03/answers/web/modules/custom/loan_desk/src/Controller/BorrowTodayController.php))

```php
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
```

We didn't touch `ReturnDesk`, and the holidays aren't repeated anywhere. That's the reward for giving `ClosedDays` a class of its own.

You may have put the question in the service instead, with a method such as `isOpenToday()`. That's a good answer too, and better if more than one page needs to know.

**3. The number of days.** The controller is the one above. The rest is in the route:

```diff
--- web/modules/custom/loan_desk/loan_desk.routing.yml (before)
+++ web/modules/custom/loan_desk/loan_desk.routing.yml (after)
@@ -1,9 +1,11 @@
 loan_desk.borrow_today:
-  path: '/borrow-today'
+  path: '/borrow-today/{days}'
   defaults:
     _controller: '\Drupal\loan_desk\Controller\BorrowTodayController::page'
     _title: 'Borrow something today'
+    days: 7
   requirements:
     _permission: 'view return dates'
+    days: '[1-9][0-9]?'
   options:
     no_cache: TRUE
```

`{days}` in the path is a **parameter**. Drupal hands it to the method's parameter with the same name. `days: 7` under `defaults` is used when it's left out. Under `requirements`, we say what it has to look like: a number from 1 to 99.

Without that last line, `/borrow-today/0` would reach our service, which throws an exception, and the visitor would see an error page. `/borrow-today/abc` would fail because `abc` isn't a number. With it, Drupal says **Page not found** to both, and our code is never called. That's the right answer: there's no such page. Never trust what comes in an address, because anybody can type anything there.

**4. Open in the summer.** The new module is called Loan Desk Summer, and it depends on the first one:

`web/modules/custom/loan_desk_summer/loan_desk_summer.info.yml` ([source](../code/chapter03/answers/web/modules/custom/loan_desk_summer/loan_desk_summer.info.yml))

```yaml
name: Loan Desk Summer
type: module
description: 'Keeps the library open every day in the summer.'
package: Gear Library
core_version_requirement: ^11.4 || ^12
dependencies:
  - loan_desk:loan_desk
```

`web/modules/custom/loan_desk_summer/src/OpenInSummer.php` ([source](../code/chapter03/answers/web/modules/custom/loan_desk_summer/src/OpenInSummer.php))

```php
<?php

declare(strict_types=1);

namespace Drupal\loan_desk_summer;

use Drupal\loan_desk\ClosedDays;

/**
 * Open every day from June to August, and as usual the rest of the year.
 */
class OpenInSummer extends ClosedDays {

  /**
   * {@inheritdoc}
   */
  public function isClosed(\DateTimeImmutable $day): bool {
    $month = (int) $day->format('n');
    return ($month < 6 || $month > 8) && parent::isClosed($day);
  }

}
```

`web/modules/custom/loan_desk_summer/loan_desk_summer.services.yml` ([source](../code/chapter03/answers/web/modules/custom/loan_desk_summer/loan_desk_summer.services.yml))

```yaml
services:
  _defaults:
    autowire: true
  Drupal\loan_desk_summer\OpenInSummer: ~
  Drupal\loan_desk\ClosedDaysInterface: '@Drupal\loan_desk_summer\OpenInSummer'
```

The last line does it. It says that whoever asks for `ClosedDaysInterface` now gets *our* class. Drupal reads the modules' services files one after another, and the last one to say something about a name wins. Ours comes after Loan Desk, because modules with the same weight are read in alphabetical order, and `loan_desk_summer` comes after `loan_desk`. Loan Desk itself never notices.

It only works because `ReturnDesk` asks for the *interface*. If it had asked for `ClosedDays`, or written `new ClosedDays()`, the other library would have had to copy the whole module. There's a more solid way to do this, which doesn't depend on the alphabet: **decorating** a service.
