# Your First Module

Somebody stands at the counter of the gear library with a tripod under their arm, and asks: "When do I have to bring it back?"

In this chapter, our site learns to answer. We build a page at `/borrow-today`, which says when something borrowed today has to be back. It knows that the library is closed on weekends and holidays, so nobody is asked to return a tent on Christmas Eve.

It's a small page, and that's the idea. On the way to it, you write the parts that nearly every module has: an info file, a page with an address, a service that does the thinking, a permission, a hook, and a test. We start with a page that says one sentence, and add one thing at a time. After each step you have a module that works, so if something breaks, you know which step broke it.

You need the site from Chapter 1, running and with its first commit in git. We type everything by hand. There are tools that can write some of these files for you, and we mention one at the end. But if a tool writes your first module, you've learned to use the tool.

## The smallest module there is

A module is a folder with one file in it. Ours is called **Loan Desk**. Make the folder:

```bash
mkdir -p web/modules/custom/loan_desk
```

`loan_desk` is the module's **machine name**, the name that Drupal and your code use. It has lowercase letters, numbers and underscores, and it starts with a letter. It's used everywhere, and it's a lot of work to change later, so think before you choose. It mustn't be the name of a module that already exists, either. You can check by looking at `drupal.org/project/` followed by the name.

Then save this file in the folder:

`web/modules/custom/loan_desk/loan_desk.info.yml` ([source](../code/chapter03/steps/01-info/web/modules/custom/loan_desk/loan_desk.info.yml))

```yaml
name: Loan Desk
type: module
description: 'Lends out equipment, and knows when it has to be back.'
package: Gear Library
core_version_requirement: ^11.4 || ^12
```

The file's name has to be the machine name, followed by `.info.yml`. That's how Drupal finds modules: it looks for files with that ending.

- **`name`** and **`description`** are for people. They're shown on the page where you install modules.
- **`type`** says that this is a module, and not a theme.
- **`package`** is the heading that it's listed under. All our modules go under "Gear Library".
- **`core_version_requirement`** says which versions of Drupal it works with: 11.4 and later in the 11 series, and all of 12. The caret, `^`, is the same one that Composer uses.

### A word about YAML

You'll write a lot of files that end in `.yml`. The format is called **YAML**, and it's a way of writing keys and values that's easy on the eyes. There are three things to know:

- **The indentation has a meaning**, as in Python. Use two spaces for each level.
- **Never use tabs.** YAML doesn't allow them. Your editor can put in spaces when you press the Tab key. Drupal brings a file called `.editorconfig` that asks for this. PhpStorm reads it by itself, and VS Code needs the extension **EditorConfig for VS Code**.
- **There's a space after the colon.** `type: module` is a key and a value, and `type:module` is just a text.

### Install it

Go to **Extend**, and write "loan" in the filter. There it is. Check the box, and press **Install** at the bottom of the page.

![The Extend page with the filter "loan", and the module Loan Desk under the heading Gear Library, already installed](images/03-extend.png)
*Figure 3.1: Loan Desk on the Extend page, after we installed it*

Or do it from the terminal, as we mostly do in this book:

```bash
ddev dr pm:install loan_desk
```

It doesn't do anything yet. But Drupal knows that it's there, and that's a module.

Installing a module changes the site's configuration, because the list of installed modules is part of it. When you commit, export it too, as we did in Chapter 1, so that the module's code and the fact that it's installed go together:

```bash
ddev dr config:export
git add web/modules/custom/loan_desk config/sync
git commit -m "Add the Loan Desk module"
```

We won't repeat this after every step. But do commit when something works. It's the best undo button there is.

## A page of our own

A page needs two things: an address, and something that answers when somebody visits it. In Drupal, the address is a **route**, and what answers is often a **controller**. You met both in Chapter 1, when we followed a request through Drupal.

### The route

Save this next to the info file:

`web/modules/custom/loan_desk/loan_desk.routing.yml` ([source](../code/chapter03/steps/02-page/web/modules/custom/loan_desk/loan_desk.routing.yml))

```yaml
loan_desk.borrow_today:
  path: '/borrow-today'
  defaults:
    _controller: '\Drupal\loan_desk\Controller\BorrowTodayController::page'
    _title: 'Borrow something today'
  requirements:
    _permission: 'access content'
```

Read it from the top:

- **`loan_desk.borrow_today`** is the route's name. It starts with the module's name, so that it can't be mixed up with anybody else's. In code we always use the name and not the address, so we can change the address later without breaking every link.
- **`path`** is the address, and it starts with a slash.
- **`_controller`** is the class and the method that answer, with two colons between them.
- **`_title`** is the title of the page, in the browser's tab and as the heading.
- **`requirements`** says who may see it. `access content` is the permission to see published content, and on most sites everybody has it. We make our own a bit later.

The keys with an underscore in front are Drupal's and Symfony's own. Nobody remembers them all. Copy them from a route that works.

> **Coming from C#, Java or Python?** In ASP.NET Core and Spring, you usually write the route on the method, with `[HttpGet("...")]` or `@GetMapping`. In Django, it goes in `urls.py`, and that's the closest to what Drupal does: all of a module's addresses in one file.

**A route without requirements is a route that nobody can visit.** Drupal refuses if you forget to say who may come in, and that's a good habit in a system that holds other people's data.

### The controller

The class goes in `src/Controller`. Remember from Chapter 2 that the namespace has to match the folder: `Drupal\loan_desk` stands for the module's `src` folder, so `Drupal\loan_desk\Controller` is `src/Controller`.

`web/modules/custom/loan_desk/src/Controller/BorrowTodayController.php` ([source](../code/chapter03/steps/02-page/web/modules/custom/loan_desk/src/Controller/BorrowTodayController.php))

```php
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
```

There's not much to it. It extends `ControllerBase`, one of Drupal's helpful base classes, and has one method that gives back an array.

Why an array, and not HTML? Because it isn't a page yet. It's a description of one, called a **render array**, and it's the kind of nested array that we looked at in Chapter 2. Drupal puts it in the middle of the site's page, with the menu, the header and everything else around it, and turns it all into HTML at the very end. Until then, other modules and the theme can still change it. `#markup` is the simplest kind there is: a piece of text. Chapter 5 shows the rest.

**`$this->t()`** translates a text. Ours is in English, and if the site is in Icelandic one day, Drupal looks up the Icelandic. Every text that people see goes through it, and we do that from the first day, even if the site only has one language. Going back to add it later is no fun at all.

### Tell Drupal about it

Now go to `/borrow-today`. If the module was installed already, you get **Page not found**. Nothing is wrong! Drupal keeps its list of routes in the cache, and it hasn't read our new file. Tell it to start afresh:

```bash
ddev dr cache:rebuild
```

![A page with the title "Borrow something today" and the text "The loan desk is open."](images/03-open.png)
*Figure 3.2: Our first page. The login form below it is a block that a new site shows to visitors*

That's it. You've made a page in Drupal. Take a moment, this is a good one. :-)

> **Remember this one.** When you add a route, a service, a hook or a new class with an attribute, Drupal doesn't see it until you rebuild the caches. "Did you clear the cache?" is the oldest joke in the Drupal world, and it's the right question surprisingly often.

## When is it due?

The page should say when the loan ends, and our first try is short. Seven days from today:

```diff
--- web/modules/custom/loan_desk/src/Controller/BorrowTodayController.php (before)
+++ web/modules/custom/loan_desk/src/Controller/BorrowTodayController.php (after)
@@ -18,8 +18,11 @@
    *   A render array.
    */
   public function page(): array {
+    $due = new \DateTimeImmutable('+7 days');
     return [
-      '#markup' => $this->t('The loan desk is open.'),
+      '#markup' => $this->t('Borrow something today, and bring it back by @date.', [
+        '@date' => $due->format('l, F j'),
+      ]),
     ];
   }

```

Rebuild the caches, and the page says something like "Borrow something today, and bring it back by Friday, January 8."

Look at how the date gets into the sentence. We don't join the pieces with dots. We write `@date` in the text, and hand over its value next to it. There are two reasons for that, and both are important.

**The first is translation.** In another language, the date may belong in the middle of the sentence. The translator gets the whole sentence, and can put `@date` where it fits.

**The second is safety.** Say that the value came from a visitor, and the visitor typed this in the field for their name:

```text
<b>Ada</b><script>...</script>
```

If that went straight into the page, the browser would run the script, for everybody who looks at it. This is called **cross-site scripting**, and it's one of the most common holes in websites. A placeholder with `@` makes the text harmless. The visitor sees the signs just as they were typed, and nothing runs:

```text
&lt;b&gt;Ada&lt;/b&gt;&lt;script&gt;...&lt;/script&gt;
```

There are two more kinds. `%name` does the same and emphasizes the value, and `:url` is for addresses in links. **Never put a variable straight into the text that you give to `t()`**, with a dot or in double quotes. Chapter 25 is about security, but don't wait until then with this one.

### Yesterday's answer

There's a trap here. A visitor comes on Monday, and Drupal builds the page. It's the same for everybody, so Drupal keeps it, and gives the next visitor the finished page. That makes it fast. But on Tuesday, it still shows Monday's answer.

We say in the route that this page isn't to be kept:

```diff
--- web/modules/custom/loan_desk/loan_desk.routing.yml (before)
+++ web/modules/custom/loan_desk/loan_desk.routing.yml (after)
@@ -5,3 +5,5 @@
     _title: 'Borrow something today'
   requirements:
     _permission: 'access content'
+  options:
+    no_cache: TRUE
```

It's a blunt tool. The page is right until midnight, and it would be much better to keep it until then. That's possible, and we do it in Chapter 14. For now, being right matters more than being fast.

## Moving the thinking out

Our page has a problem that you can't see. Or rather, it will have one on Saturday, when somebody is told to bring a tent back while the library is closed.

We could write more code in the controller. But think about who else will want to know when something is due:

- A block that shows the date on the front page (Chapter 5).
- The form where people borrow something.
- The email that reminds them.

If the calculation is inside a page, none of them can use it. They'd have to copy it, and then there are four versions, and one of them is wrong. We can't test it either, without opening a browser and waiting for Saturday.

So we do what we did in Chapter 2, and move the thinking into a class of its own. A controller should only take a question from the browser, ask somebody who knows, and show the answer. In Drupal, the one who knows is a **service**.

### First, the promise

`web/modules/custom/loan_desk/src/ReturnDeskInterface.php` ([source](../code/chapter03/steps/04-service/web/modules/custom/loan_desk/src/ReturnDeskInterface.php))

```php
<?php

declare(strict_types=1);

namespace Drupal\loan_desk;

/**
 * Knows when things are due back.
 */
interface ReturnDeskInterface {

  /**
   * Works out when something that's borrowed today is due back.
   *
   * If the library is closed on that day, it's due on the next day that the
   * library is open.
   *
   * @param int $days
   *   The number of days it's borrowed for, at least one.
   *
   * @return \DateTimeImmutable
   *   The day it's due, at midnight when the day begins.
   *
   * @throws \InvalidArgumentException
   *   If the number of days is less than one.
   */
  public function dueDate(int $days = 7): \DateTimeImmutable;

}
```

The comments say what you can expect: what happens if the library is closed, what time of day you get, and what happens if you ask for zero days. Whoever uses it can read this and nothing else.

### Then the class

`web/modules/custom/loan_desk/src/ReturnDesk.php` ([source](../code/chapter03/steps/04-service/web/modules/custom/loan_desk/src/ReturnDesk.php))

```php
<?php

declare(strict_types=1);

namespace Drupal\loan_desk;

use Drupal\Component\Datetime\TimeInterface;

/**
 * Works out return dates, and skips the weekends.
 */
class ReturnDesk implements ReturnDeskInterface {

  public function __construct(
    protected readonly TimeInterface $time,
  ) {}

  /**
   * {@inheritdoc}
   */
  public function dueDate(int $days = 7): \DateTimeImmutable {
    if ($days < 1) {
      throw new \InvalidArgumentException('A loan is for at least one day.');
    }
    $due = $this->today()->modify("+$days days");
    // 6 is Saturday, and 7 is Sunday.
    while ((int) $due->format('N') >= 6) {
      $due = $due->modify('+1 day');
    }
    return $due;
  }

  /**
   * Gets today's date, in the time zone of the visitor or the site.
   */
  protected function today(): \DateTimeImmutable {
    return (new \DateTimeImmutable())
      ->setTimestamp($this->time->getRequestTime())
      ->setTime(0, 0);
  }

}
```

You've seen its little sister in Chapter 2. There, we made our own clock. Drupal has one already, `TimeInterface`, and we ask for that one in the constructor.

The loop goes one day ahead for as long as it lands on a weekend. `'N'` gives the number of the weekday, from 1 for Monday to 7 for Sunday.

**`getRequestTime()`** is the time when the visitor's request came in. It stays the same while the page is being built, so it can't be Monday at the top of the page and Tuesday at the bottom. And we don't set a time zone, because Drupal has already done that: it uses the site's, or the visitor's own if they've chosen one.

### Then tell Drupal about it

Services are listed in a file of their own:

`web/modules/custom/loan_desk/loan_desk.services.yml` ([source](../code/chapter03/steps/04-service/web/modules/custom/loan_desk/loan_desk.services.yml))

```yaml
services:
  _defaults:
    autowire: true
  Drupal\loan_desk\ReturnDesk: ~
  Drupal\loan_desk\ReturnDeskInterface: '@Drupal\loan_desk\ReturnDesk'
```

It looks strange, so let's take it line by line.

- **`autowire: true`**, under `_defaults`, goes for all the services in the file. Drupal looks at the types in the constructor, and finds the right object for each one. We asked for `TimeInterface`, so we get Drupal's clock.
- **`Drupal\loan_desk\ReturnDesk: ~`** says that this class is a service. The `~` means "nothing more to say".
- **The last line** is the important one. It says that whoever asks for `ReturnDeskInterface` gets a `ReturnDesk`. The `@` means "the service called". If we write a better return desk one day, this is the only line we change.

Once more: you never write `new ReturnDesk()` yourself. You say that you need one, and Drupal makes it, with everything *it* needs.

### And use it

`web/modules/custom/loan_desk/src/Controller/BorrowTodayController.php` ([source](../code/chapter03/steps/04-service/web/modules/custom/loan_desk/src/Controller/BorrowTodayController.php))

```php
<?php

declare(strict_types=1);

namespace Drupal\loan_desk\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Datetime\DateFormatterInterface;
use Drupal\loan_desk\ReturnDeskInterface;

/**
 * Builds the page that says when a loan is due back.
 */
class BorrowTodayController extends ControllerBase {

  public function __construct(
    protected readonly ReturnDeskInterface $returnDesk,
    protected readonly DateFormatterInterface $dateFormatter,
  ) {}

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
```

The controller has a constructor now, and it asks for two things: our return desk, and Drupal's **date formatter**. The formatter writes dates in the site's language, so a visitor in Akureyri can read *föstudagur* and not *Friday*. PHP's own `format()` only knows English.

Controllers aren't in the services file, and it still works. `ControllerBase` takes care of that: it reads the types in our constructor, in the same way.

Rebuild the caches and look at the page. If today isn't a Saturday or a Sunday, it says exactly what it said before. That's what you want when you move code around: the same answer, in a better place.

### How it looks in older code

Autowiring is the modern way, and it's what we use. But most modules you'll read were written before it came, and they do the same thing by hand, in a method called `create()`:

`create-method/BorrowTodayController.php`, `create()` ([source](../code/chapter03/snippets/create-method/BorrowTodayController.php))

```php
/**
 * {@inheritdoc}
 */
public static function create(ContainerInterface $container): static {
  return new static(
    $container->get(ReturnDeskInterface::class),
    $container->get('date.formatter'),
  );
}
```

`$container` is the **service container**, the object that holds all the services. `create()` takes out the ones that the constructor wants, in the same order, and makes the object. If you add something to the constructor, you have to add it here too, and everybody forgets. Learn to recognize it, and be glad you don't have to write it.

You may also see `\Drupal::service('date.formatter')` in the middle of a method. It works, but it hides what the class needs, and it makes the class very hard to test. Use it only where there's no constructor.

## Closed for the holidays

A library isn't only closed on weekends. Ours is closed on New Year's Day, from Good Friday to Easter Monday, on Christmas Eve and Christmas Day, and on New Year's Eve.

Where does that go? It could go in `ReturnDesk`. But counting days and knowing the holidays are two different jobs. A library in another country counts the days in the same way, and has other holidays. So it gets a class of its own, and an interface with one method:

`web/modules/custom/loan_desk/src/ClosedDaysInterface.php` ([source](../code/chapter03/steps/05-closed-days/web/modules/custom/loan_desk/src/ClosedDaysInterface.php))

```php
<?php

declare(strict_types=1);

namespace Drupal\loan_desk;

/**
 * Knows when the library is closed.
 */
interface ClosedDaysInterface {

  /**
   * Says whether the library is closed on a certain day.
   */
  public function isClosed(\DateTimeImmutable $day): bool;

}
```

`web/modules/custom/loan_desk/src/ClosedDays.php` ([source](../code/chapter03/steps/05-closed-days/web/modules/custom/loan_desk/src/ClosedDays.php))

```php
<?php

declare(strict_types=1);

namespace Drupal\loan_desk;

/**
 * The library is closed on weekends and holidays.
 */
class ClosedDays implements ClosedDaysInterface {

  /**
   * The holidays that are on the same date every year: month and day.
   */
  protected const HOLIDAYS = ['01-01', '12-24', '12-25', '12-31'];

  /**
   * {@inheritdoc}
   */
  public function isClosed(\DateTimeImmutable $day): bool {
    return $this->isWeekend($day)
      || in_array($day->format('m-d'), self::HOLIDAYS, TRUE)
      || $this->isEaster($day);
  }

  /**
   * Says whether a day is a Saturday (6) or a Sunday (7).
   */
  protected function isWeekend(\DateTimeImmutable $day): bool {
    return (int) $day->format('N') >= 6;
  }

  /**
   * Says whether a day is between Good Friday and Easter Monday.
   */
  protected function isEaster(\DateTimeImmutable $day): bool {
    $sunday = $this->easterSunday((int) $day->format('Y'));
    $date = $day->format('Y-m-d');
    return $date >= $sunday->modify('-2 days')->format('Y-m-d')
      && $date <= $sunday->modify('+1 day')->format('Y-m-d');
  }

  /**
   * Works out the date of Easter Sunday in the Gregorian calendar.
   *
   * This is the method known as the anonymous Gregorian algorithm.
   */
  protected function easterSunday(int $year): \DateTimeImmutable {
    $a = $year % 19;
    $b = intdiv($year, 100);
    $c = $year % 100;
    $d = intdiv($b, 4);
    $e = $b % 4;
    $f = intdiv($b + 8, 25);
    $g = intdiv($b - $f + 1, 3);
    $h = (19 * $a + $b - $d - $g + 15) % 30;
    $i = intdiv($c, 4);
    $k = $c % 4;
    $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
    $m = intdiv($a + 11 * $h + 22 * $l, 451);
    $month = intdiv($h + $l - 7 * $m + 114, 31);
    $day = ($h + $l - 7 * $m + 114) % 31 + 1;
    return new \DateTimeImmutable("$year-$month-$day");
  }

}
```

Most of it reads like a sentence: closed if it's a weekend, or one of the holidays, or Easter. The holidays with a fixed date are a list. (`'m-d'` gives the month and the day, such as `12-24`.)

And then there's Easter. It's on the first Sunday after the first full moon of spring, more or less, so it moves by up to five weeks. People worked out a way to calculate it with nothing but division long ago, and that's what the block of letters is. Do we understand every line? No, and that's fine. We know where it comes from, we've put a name on it so that others can look it up, and we *check that the answer is right*. We compared it with PHP's own calendar for every year from 1900 to 2199, and you'll test it yourself before the chapter is over.

> **Doesn't PHP have this already?** It does! There's a function called `easter_days()`, and asking that question is a good habit. But it's in an extension that not every server has installed, and we want our module to run anywhere. Writing it ourselves is fine when there's a reason, and it's good to know the reason.

Now `ReturnDesk` asks for it, in the same way as it asks for the clock:

```diff
--- web/modules/custom/loan_desk/src/ReturnDesk.php (before)
+++ web/modules/custom/loan_desk/src/ReturnDesk.php (after)
@@ -7,12 +7,13 @@
 use Drupal\Component\Datetime\TimeInterface;

 /**
- * Works out return dates, and skips the weekends.
+ * Works out return dates, and skips the days that the library is closed.
  */
 class ReturnDesk implements ReturnDeskInterface {

   public function __construct(
     protected readonly TimeInterface $time,
+    protected readonly ClosedDaysInterface $closedDays,
   ) {}

   /**
@@ -23,8 +24,7 @@
       throw new \InvalidArgumentException('A loan is for at least one day.');
     }
     $due = $this->today()->modify("+$days days");
-    // 6 is Saturday, and 7 is Sunday.
-    while ((int) $due->format('N') >= 6) {
+    while ($this->closedDays->isClosed($due)) {
       $due = $due->modify('+1 day');
     }
     return $due;
```

And the services file gets two more lines:

```diff
--- web/modules/custom/loan_desk/loan_desk.services.yml (before)
+++ web/modules/custom/loan_desk/loan_desk.services.yml (after)
@@ -1,5 +1,7 @@
 services:
   _defaults:
     autowire: true
+  Drupal\loan_desk\ClosedDays: ~
+  Drupal\loan_desk\ClosedDaysInterface: '@Drupal\loan_desk\ClosedDays'
   Drupal\loan_desk\ReturnDesk: ~
   Drupal\loan_desk\ReturnDeskInterface: '@Drupal\loan_desk\ReturnDesk'
```

Look at what we *didn't* have to change. The controller is the same. It asked for a return desk, and it still gets one. That the desk now needs a list of holidays is the desk's own business, and Drupal puts it all together.

The holidays are written in the code, and that isn't good enough for a library that's closed on other days. In Chapter 4, we make a form where the staff can change them.

## Who may see it?

Until now we've borrowed the permission `access content`. But what if the library wants to show its return dates to members only? Then it needs a permission of its own:

`web/modules/custom/loan_desk/loan_desk.permissions.yml` ([source](../code/chapter03/steps/06-permission/web/modules/custom/loan_desk/loan_desk.permissions.yml))

```yaml
view return dates:
  title: 'View return dates'
  description: 'See when something that is borrowed today has to be back.'
```

The first line is the permission itself, a few plain words in lowercase. The title is what people see on the page where they hand out permissions. Then we ask for it in the route:

```diff
--- web/modules/custom/loan_desk/loan_desk.routing.yml (before)
+++ web/modules/custom/loan_desk/loan_desk.routing.yml (after)
@@ -4,6 +4,6 @@
     _controller: '\Drupal\loan_desk\Controller\BorrowTodayController::page'
     _title: 'Borrow something today'
   requirements:
-    _permission: 'access content'
+    _permission: 'view return dates'
   options:
     no_cache: TRUE
```

Rebuild the caches, and open the page in a private window, where you're not logged in. **Access denied!** Nobody has the new permission yet, apart from administrators, who have them all.

That's why you should always look at your pages as a visitor too. As an administrator you see everything, and you'd never notice.

Go to **People > Permissions**, find **Loan Desk**, and check the boxes for **Anonymous user** and **Authenticated user**. Then save.

![The permission "View return dates" under Loan Desk, with boxes checked for anonymous and authenticated users](images/03-permissions.png)
*Figure 3.3: Everybody may see the return dates. The gray boxes are roles that have the permission already, because every logged-in user has it*

Now the visitor gets an answer too:

![The page "Borrow something today", with the text "Borrow something today, and bring it back by Friday, January 8."](images/03-borrow-today.png)
*Figure 3.4: The finished page, as a visitor sees it*

Who has which permission is configuration, so export it when you commit.

The code asks for a *permission*, and never for a *role*. Code that says "only editors" breaks on the first site where the editors are called something else. Which role gets which permission is up to those who run the site. There's more about access in Chapter 12.

## A hook: some help for the staff

Drupal has a **Help** page, where each module can explain itself. How does Drupal know what our module wants to say? It asks. At certain moments, Drupal calls out "does anybody have something to add?", and every module that has an answer gives it. That's a **hook**.

Our answer goes in a class in `src/Hook`:

`web/modules/custom/loan_desk/src/Hook/LoanDeskHooks.php` ([source](../code/chapter03/steps/07-help/web/modules/custom/loan_desk/src/Hook/LoanDeskHooks.php))

```php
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
```

- **`#[Hook('help')]`** is the attribute that says which hook this method answers. Drupal finds it by itself, as long as the class is in `src/Hook`. We don't list it anywhere.
- **The parameters** come from Drupal. `$route_name` is the name of the page being shown. Drupal asks about *every* page, so we begin by checking that it's ours, and answer `NULL` if it isn't.
- **`Url::fromRoute()`** makes an address from the route's name. We change the address in the routing file one day, and this link still works.
- **`StringTranslationTrait`** gives us `$this->t()`. `ControllerBase` has it built in, and this class doesn't extend anything.

Rebuild the caches, and go to **Help > Loan Desk**.

![The help page for Loan Desk, with a sentence about the module, a link, and a link to its permissions](images/03-help.png)
*Figure 3.5: Our help text. Drupal added the link to the module's permissions by itself*

How do you know which hooks there are, and what they want to be given? Each one is described in a file that ends in `.api.php`. For this one, search for `hook_help` in `web/core`. You'll find a function called `hook_help()` that never runs. It's there to be read, with an explanation and an example.

> **In older code**, hooks are functions in a file called `loan_desk.module`, and the name says it all: `loan_desk_help()` is Loan Desk's answer to `hook_help`. You'll see this in lots of modules. Ours doesn't have a `.module` file at all.

## Does it work in 2037?

The page says the right thing today. But does it work over Easter? Or on New Year's Eve? We could change the clock on the computer, or wait. Or we could write a **test**: a small program that asks our code questions that we know the answers to.

### Getting the test tools

The tool is **PHPUnit**, and you got it in Chapter 1 as a part of `drupal/core-dev`. But Drupal's own test files are missing. To keep the download small, they aren't in the normal package. We have to ask for Drupal's full source code:

```bash
ddev composer config preferred-install.drupal/core source
ddev composer reinstall drupal/core
```

The first line says that we want this one package from its git repository. The second one fetches it, and that's about 300 megabytes, so this is a good time for coffee. You only do it once.

### The test

Tests live in the module, in `tests/src`, and the small, fast ones go in `Unit`:

`web/modules/custom/loan_desk/tests/src/Unit/ReturnDeskTest.php` ([source](../code/chapter03/steps/08-test/web/modules/custom/loan_desk/tests/src/Unit/ReturnDeskTest.php))

```php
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
```

Start at the bottom, with `returnDesk()`. It makes a return desk with a clock that we control. `createStub()` makes a stand-in: an object that keeps the promise of `TimeInterface`, and answers what we tell it to. Here we use the word `new`, because there's no Drupal around to make the object for us. And that's the whole reason why a unit test is so fast.

Without the constructor, we couldn't have done this. If `ReturnDesk` had asked the computer for the time by itself, there'd be no way to tell it that it's 2037.

`loans()` is a list of questions. Each one has a name, today's date, a number of days and the right answer. The `#[DataProvider('loans')]` attribute makes PHPUnit run `testDueDate()` once for each of them. So adding a question takes one line.

And where do the right answers come from? **From a calendar, not from our code.** If you let the code give you the answers, you've only tested that it does what it does. Easter Sunday in 2037 is on April 5, so Good Friday is April 3, and everything due from then until Easter Monday has to wait until Tuesday, April 7.

Notice which days we picked. An ordinary Monday is there, but most of the questions are about the edges: the end of a month, a minute before midnight, a holiday that runs into a weekend. That's where the mistakes are.

### Run it

```bash
ddev exec vendor/bin/phpunit -c web/core web/modules/custom/loan_desk
```

```text
..........                                                        10 / 10 (100%)

OK (10 tests, 10 assertions)
```

One dot for each test that passed. They take less than a second together. (PHPUnit may also say that a folder called `browser_output` isn't writable. That's for tests with a browser, and it doesn't matter here.)

But does the test notice if something is wrong? A test that can't fail isn't worth much. Take `'12-31'` out of the list of holidays, and run it again:

```text
......F...                                                        10 / 10 (100%)

There was 1 failure:

1) Drupal\Tests\loan_desk\Unit\ReturnDeskTest::testDueDate@due on New Year's Eve with data ('2037-12-28 10:00', 3, '2038-01-04')
Failed asserting that two strings are identical.
--- Expected
+++ Actual
@@ @@
-'2038-01-04'
+'2037-12-31'
```

It tells you which question, what it expected, and what it got. Put the date back, and it's happy again.

From now on, you can change `ReturnDesk` without being afraid. If you break something, you'll know within a second. Chapter 24 is all about testing, but there's no reason to wait until then.

### And the other checks

Run the two tools from Chapter 1 as well:

```bash
ddev exec vendor/bin/phpcs
ddev exec vendor/bin/phpstan analyse
```

They should have nothing to say. Make it a habit to run all three before each commit.

## When it doesn't work

Something will go wrong. It does for everybody, and it isn't because you're bad at this. We made the most common mistakes on purpose, and wrote down what happens:

| What you see | What to check |
|---|---|
| **Page not found** on your new page | Did you rebuild the caches? Is the module installed? Is the file called `loan_desk.routing.yml`, with the module's name first? |
| **Access denied** | You're asking for a permission that this user doesn't have, or its name is spelled differently in the route and in the permissions file. Drupal doesn't warn you about the second one. |
| `Class "\Drupal\loan_desk\Controller\BorowTodayController" does not exist` | A spelling mistake in the route, or the file, the class and the namespace don't match. |
| `Method ...BorrowTodayController::pages() does not exist` | The method's name in the route is wrong. |
| `A YAML file cannot contain tabs as indentation at line 2` | There's a tab in the file. Use spaces. |
| `Cannot autowire service "Drupal\loan_desk\ReturnDeskInterface"` | The line for the interface is missing in the services file. |
| `Cannot autowire service "Drupal\loan_desk\Controller\ReturnDeskInterface"` | Look closely: `Controller` doesn't belong in that name. A `use` line is missing at the top of the controller. |
| `Interface "Drupal\loandesk\ReturnDeskInterface" not found` | The namespace is misspelled: `loandesk`, without the underscore. |

And some general advice:

- **Read what `cache:rebuild` says.** If it prints an error, it didn't finish, and Drupal goes on with what it had. Then your page may look as if nothing happened, although you've changed it. This one can cost you an hour.
- **Read the log.** What went wrong for a visitor is under **Reports > Recent log messages**, or `ddev dr watchdog:show`.
- **Ask Drupal what it knows.** `ddev dr core:route --path=/borrow-today` shows the route as Drupal sees it. If it isn't there, the problem is in the routing file, and not in your PHP.
- **Go back to the last thing that worked.** `git diff` shows what you've changed since then. It's usually less than you think.

## What about the code generator?

There's a **code generator**, `ddev exec vendor/bin/dcg`, that asks you some questions and writes files like these for you. It came along with Drush in Chapter 1. It's useful for people who've written them many times, and who know what should be in them. You'll get there. In this book we write them by hand, because that's how you learn what each line is for.

## Summary

You've written a Drupal module. It looks like this:

```text
loan_desk/
├── loan_desk.info.yml
├── loan_desk.permissions.yml
├── loan_desk.routing.yml
├── loan_desk.services.yml
├── src/
│   ├── ClosedDays.php
│   ├── ClosedDaysInterface.php
│   ├── Controller/
│   │   └── BorrowTodayController.php
│   ├── Hook/
│   │   └── LoanDeskHooks.php
│   ├── ReturnDesk.php
│   └── ReturnDeskInterface.php
└── tests/
    └── src/
        └── Unit/
            └── ReturnDeskTest.php
```

The `.yml` files tell Drupal what the module has. The classes in `src` do the work. A route leads to a controller, the controller asks a service, and the service gets what it needs through its constructor. Texts go through `t()`, and values go in with placeholders. A permission decides who gets in. And a test makes sure that it still works tomorrow.

Nearly every module you'll ever open has this shape. The next time you look at somebody else's, start with the `.yml` files: they're the table of contents.

But if the library decides to lend things out for ten days, somebody has to change the code. In the next chapter, we give the staff a form, so they can do it themselves.

## Exercises

The answers are in Appendix B.

1. The library decides to be closed on December 26 too. Write the test first, and see it fail. Then change the code. (Hint: in which years does December 26 fall on a weekday?)
2. If the library is closed *today*, nobody can borrow anything. Make the page say "The library is closed today." on those days.
3. Let the visitor choose the number of days in the address, so that `/borrow-today/3` is for three days, and `/borrow-today` still means seven. What happens with `/borrow-today/0` and `/borrow-today/abc`? What *should* happen? (Look for "parameters in routes" on drupal.org.)
4. Another library uses your module, and it's open every day from June to August. You may not change Loan Desk. Write a second module that changes when the library is closed. (challenge)

## Want to know more?

- [Creating modules](https://www.drupal.org/docs/develop/creating-modules), Drupal's own guide.
- [The routing system](https://www.drupal.org/docs/drupal-apis/routing-system), with everything that a route can do.
- [Services and dependency injection](https://www.drupal.org/docs/drupal-apis/services-and-dependency-injection).
- [PHPUnit in Drupal](https://www.drupal.org/docs/develop/automated-testing/phpunit-in-drupal).
- [PHPUnit's own documentation](https://docs.phpunit.de/).
