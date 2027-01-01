# PHP for Programmers from C#, Java and Python

You can program already. You know what a loop is, you've written classes, and you've probably been annoyed by a null. So we won't teach you to program in this chapter. We show you what PHP does *differently*, because that's where the time goes when you start with a new language.

Most of PHP will feel familiar. It borrowed its look from C, as Java and C# did, and it's relaxed about some things in the way that Python is. Then there are a handful of surprises. Arrays are copied. A dot joins strings. Every request starts from nothing. We take them one by one.

We spend most of the chapter on **classes**, because Drupal is made of them. Nearly everything you write in this book is a class, and nearly everything you use is one that somebody else wrote. That's also why the chapter ends with something you may not have practiced much: how to find your way around code that isn't yours.

## Do you need this chapter?

If you've written PHP before, try these. What do they print, or what happens?

1. `$a = ['tent']; $b = $a; $b[] = 'stove'; print count($a);`
2. `print '3' == 3 ? 'yes' : 'no';` and the same with `===`.
3. In a class, what's the difference between `self::DAYS` and `static::DAYS`?
4. What does `public function __construct(protected readonly ClockInterface $clock) {}` do, apart from taking an argument?
5. What is `#[Hook('form_alter')]` above a method?

The answers:

1. It prints `1`, because `$b` is a copy. Adding to it doesn't change `$a`.
2. It prints `yes` with `==`, and `no` with `===`.
3. `self` is the class where the line is written, and `static` is the class that the object really belongs to.
4. It makes a property called `$clock`, and fills it in.
5. It's an attribute: information about the method, that other code can read.

If you knew them all, skip to Chapter 3, but read [Code that somebody else wrote](#code-that-somebody-else-wrote) on the way. If you missed a few, read the parts you need. And if that was all Greek to you, good, you're in the right place.

## How to run the examples

The examples are small programs that don't need Drupal, and they're about our gear library: tents, cameras, and how long you may keep them. Make a folder for them in your project, next to `composer.json`:

```bash
mkdir -p php-practice/src
```

Type the examples in yourself, or copy them from the book's repository, where they're in [`code/chapter02/php-practice`](https://github.com/drupalviking/extending-drupal/tree/main/code/chapter02/php-practice). Typing is slower, and you remember more. Run one like this:

```bash
ddev exec php php-practice/01-basics.php
```

That way they run with the same PHP as your site, and you don't have to install PHP on your computer. When you're done with the chapter you can delete the folder. Nothing else in the book uses it.

## PHP at a glance

This table is the whole chapter in short. Find your language, and compare. Don't try to learn it by heart, but come back to it when something looks odd.

| | C# | Java | Python | PHP |
|---|---|---|---|---|
| A variable | `var days = 3;` | `var days = 3;` | `days = 3` | `$days = 3;` |
| A member of an object | `item.Name` | `item.name` | `item.name` | `$item->name` |
| The object itself | `this` | `this` | `self` | `$this`, and you always write it |
| A static member | `Tent.Days` | `Tent.DAYS` | `Tent.DAYS` | `Tent::DAYS` |
| Joining strings | `a + b` | `a + b` | `a + b` | `$a . $b` |
| A variable in a string | `$"{days} days"` | `"%d days".formatted(days)` | `f"{days} days"` | `"$days days"` |
| The same value | `==` | `==`, and `.equals()` for objects | `==` | `===` |
| Nothing | `null` | `null` | `None` | `NULL` |
| A value instead of nothing | `a ?? b` | `Objects.requireNonNullElse(a, b)` | `a if a is not None else b` | `$a ?? $b` |
| A list | `List<T>` | `List<T>` | `list` | `array` |
| A dictionary | `Dictionary<K, V>` | `Map<K, V>` | `dict` | `array` too |
| Types are checked | when you compile | when you compile | by separate tools | when the line runs |
| The constructor | `public Tent(...)` | `public Tent(...)` | `def __init__(self, ...)` | `public function __construct(...)` |
| Sharing methods between classes | default interface methods | default interface methods | mixins | traits |
| Metadata on a class | `[Attribute]` | `@Annotation` | decorators, more or less | `#[Attribute]` |
| Importing a class | `using A.B;` | `import a.b.Tent;` | `from a.b import Tent` | `use A\B\Tent;` |
| Packages | NuGet | Maven, Gradle | pip | Composer |
| Between two requests | the program keeps running | the program keeps running | the program keeps running | **everything is gone** |

PHP itself doesn't care whether you write `null` or `NULL`. Drupal writes `TRUE`, `FALSE` and `NULL` in capitals, so we do too.

## Variables and strings

`php-practice/01-basics.php` ([source](../code/chapter02/php-practice/01-basics.php))

```php
<?php

/**
 * @file
 * Variables, strings and comparisons.
 */

declare(strict_types=1);

$item = 'Tripod';
$days = 3;

// A dot joins strings. A plus sign only adds numbers.
print 'Item: ' . $item . "\n";

// Double quotes fill in variables. Single quotes don't.
print "The $item is out for $days days.\n";
print 'The $item is out for $days days.' . "\n";

// == converts the values before it compares them. === doesn't.
var_dump('3' == 3);
var_dump('3' === 3);

// ?? gives a value to use when there's nothing on the left.
$note = NULL;
print $note ?? 'No note';
print "\n";
```

It prints:

```text
Item: Tripod
The Tripod is out for 3 days.
The $item is out for $days days.
bool(true)
bool(false)
No note
```

A PHP file starts with `<?php`. Without it, PHP sends the whole file to the browser as text, which tells you something about where the language came from: it was made for sprinkling a bit of code into web pages. There's no `main` function. PHP starts at the top, and goes down.

- **Every variable starts with `$`.** You don't declare it first, you give it a value and it's there. Your fingers will forget the dollar sign for about a week.
- **A dot joins strings.** In PHP, `+` is only for numbers.
- **The quotes matter.** In double quotes, PHP fills in the variables. In single quotes, you get exactly what you wrote. Drupal uses single quotes unless there's a reason not to. If what you want to fill in is more than a plain variable, put it in braces: `"{$days['tent']} days"`.
- **Use `===` to compare.** With `==`, PHP first tries to make both sides the same type, so the text `'3'` equals the number `3`. That sounds friendly, and causes bugs that take an afternoon to find. `===` says that two things are the same only if their types are too. The opposites are `!=` and `!==`.
- **`??`** gives you the value on the left, or the one on the right if the left one is `NULL` or doesn't exist.

> **Coming from Java?** In Java, `==` on two strings asks whether they're the same object, and that's why you learned to write `.equals()`. In PHP, strings are plain values, and `===` compares what's in them.

`var_dump()` prints a value with its type. It's handy in small scripts like these. In Drupal, the debugger from Chapter 1 does the job better.

## Arrays

PHP has one collection, the **array**, and it does the work of both a list and a dictionary. You'll use it more than anything else in the language, so we take our time here.

`php-practice/02-arrays.php` ([source](../code/chapter02/php-practice/02-arrays.php))

```php
<?php

/**
 * @file
 * Arrays: lists, dictionaries, and what happens when you copy one.
 */

declare(strict_types=1);

// A list. PHP numbers the values from 0.
$shelf = ['tripod', 'tent', 'stove'];
$shelf[] = 'camera';
print count($shelf) . ' items, the first is the ' . $shelf[0] . "\n";

// A dictionary: we choose the keys.
$days = [
  'camera' => 3,
  'tent' => 7,
];
$days['stove'] = 7;
foreach ($days as $item => $number) {
  print "$item: $number days\n";
}

// Is the key there, and what if it isn't?
var_dump(isset($days['kayak']));
print ($days['kayak'] ?? 1) . " day for anything else\n";

// Assigning an array makes a copy.
$copy = $shelf;
$copy[] = 'kayak';
print count($shelf) . ' on the shelf, ' . count($copy) . " in the copy\n";

// Arrays have no methods. Functions do the work.
$long = array_filter($days, fn (int $number) => $number > 3);
print implode(', ', array_keys($long)) . "\n";
```

```text
4 items, the first is the tripod
camera: 3 days
tent: 7 days
stove: 7 days
bool(false)
1 day for anything else
4 on the shelf, 5 in the copy
tent, stove
```

Inside, every array is a row of **keys and values**, in the order that you added them. In a list, PHP makes the keys for you: 0, 1, 2. In a dictionary, you write them yourself with `=>`. The keys are always whole numbers or strings.

- **`$shelf[] = 'camera'`** adds a value at the end.
- **`foreach ($days as $item => $number)`** goes through the keys and the values. If you only need the values, write `foreach ($shelf as $item)`.
- **`isset()`** asks whether a key is there and isn't `NULL`. Asking for a key that isn't there gives a warning, and `??` is the shortest way around it.
- **Arrays have no methods.** You can't write `$shelf.length` or `$shelf->count()`. You call a function and hand it the array: `count($shelf)`, `implode(', ', $shelf)`, `array_keys($days)`. There are dozens of them, and the [PHP manual](https://www.php.net/manual/en/ref.array.php) lists them all.

And then the big surprise. **When you assign an array to another variable, you get a copy.** The same goes for an array that you hand to a function: the function can change it as much as it likes, and yours stays as it was. In C#, Java and Python you'd have two names for one list. You don't have to worry about speed, because PHP only makes the copy when one of them is changed.

Objects aren't copied. They work the way you're used to, as we'll see when we get to classes.

### Arrays in arrays

An array can hold other arrays, and this is where we get close to Drupal. In Drupal, a form is an array. So is a page, before it becomes HTML. It looks like this:

`php-practice/03-nested-arrays.php` ([source](../code/chapter02/php-practice/03-nested-arrays.php))

```php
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
```

```text
From
from, to
#type: 'textfield'
#title: 'Which item?'
#required: true
```

Read it from the outside in. The form has two things in it, `item` and `dates`. The keys that start with `#` *describe* the thing they're in: its type, its title, whether it has to be filled in. The keys without a `#` are things *inside* it. That's a rule of Drupal's and not of PHP, and you'll see it on nearly every page of this book.

Why an array, and not objects? Because anybody can change it. One module builds a form, and another adds a field to it or changes a title before it's shown, as we did with "Which item?". The first module doesn't have to know. Chapter 4 is about forms, and Chapter 5 about pages.

> **Try it:** Make the `from` date required. Then add a third date, `picked_up`, without touching the first lines of the file. If you get the brackets wrong, PHP tells you the line. Arrays like these are much easier to read when you keep the indentation tidy, and that's one reason Drupal's coding standards are so strict about it.

## Types and functions

`php-practice/04-types.php` ([source](../code/chapter02/php-practice/04-types.php))

```php
<?php

/**
 * @file
 * Types on functions, and what PHP does when they don't match.
 */

declare(strict_types=1);

/**
 * Describes a loan.
 *
 * @param string $item
 *   What was borrowed.
 * @param int $days
 *   For how many days.
 * @param string|null $note
 *   A note from the desk, if there is one.
 *
 * @return string
 *   The description.
 */
function describe_loan(string $item, int $days, ?string $note = NULL): string {
  $text = "$item for $days days";
  return $note === NULL ? $text : "$text ($note)";
}

print describe_loan('Tent', 7) . "\n";
print describe_loan('Tent', 7, 'one peg missing') . "\n";

// Named arguments: say which one you mean.
print describe_loan(days: 3, item: 'Camera') . "\n";

// A text where there should be a number.
try {
  print describe_loan('Stove', '7') . "\n";
}
catch (TypeError $error) {
  print get_class($error) . ': ' . $error->getMessage() . "\n";
}
```

```text
Tent for 7 days
Tent for 7 days (one peg missing)
Camera for 3 days
TypeError: describe_loan(): Argument #2 ($days) must be of type int, string given, called in /var/www/html/php-practice/04-types.php on line 36
```

Types go *before* the name of a parameter, as in C# and Java, and the type that comes back goes after a colon. A function that gives nothing back has the type `void`.

- **`?string`** means a string or `NULL`. You can also write `string|int` for one or the other, and `mixed` for anything at all.
- **`= NULL`** gives a parameter a value to use when you leave it out.
- **Named arguments**, as in `describe_loan(days: 3, item: 'Camera')`, work as in C# and Python. You can put them in any order, and they make a long call much easier to read.

PHP checks the types when the line runs. So a wrong type isn't found when you save the file, but when somebody uses it. That's what PHPStan is for. It points at line 36 of this file without running it:

```text
Parameter #2 $days of function describe_loan expects int, string given.
```

### Strict types

The line `declare(strict_types=1);` at the top says that we mean what we write. Without it, PHP would have turned the text `'7'` into the number 7 and gone on. That's helpful until the text is something else, and then you find the mistake far away from where it was made. With the line, you get the `TypeError` right away.

It only counts for the calls made in the file it's in, so every file needs it. All our files have it from here on. You'll see plenty of Drupal code without it, because much of Drupal is older than the feature.

### What PHP can't say

PHP can say that something is an array, but not what's *in* the array. C# has `List<int>`, and Java has `List<Integer>`. PHP has nothing like it. Instead, we write it in the comment above the function:

```php
 * @param string[] $items
 *   The names of the items.
 * @param array<string, int> $days
 *   The number of days for each item.
```

PHP never reads that. PHPStan and your editor do, and so do the people after you. That's why Drupal's code has such thorough comments, and why ours has too.

## Classes

Now for the main thing. Let's build the gear library's equipment, one piece at a time.

### The smallest class

`php-practice/src/FixedClock.php` ([source](../code/chapter02/php-practice/src/FixedClock.php))

```php
<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * Always says the same day, for trying things out.
 */
class FixedClock implements ClockInterface {

  public function __construct(
    protected readonly string $date,
  ) {}

  /**
   * {@inheritdoc}
   */
  public function today(): \DateTimeImmutable {
    return new \DateTimeImmutable($this->date);
  }

}
```

It's a clock that always shows the same day. It sounds useless, and by the end of the chapter it'll be your friend. Most of it you can read already, so here's what's new:

- **`__construct`** is the constructor. All the special methods in PHP start with two underscores.
- **`protected readonly string $date`** in the constructor does three things in one line: it takes an argument, makes a property with that name, and puts the argument in it. This is called **constructor promotion**, and you'll see it in every class in this book. The braces after it are empty because there's nothing left to do. Without it, we'd write:

  ```php
  protected readonly string $date;

  public function __construct(string $date) {
    $this->date = $date;
  }
  ```

- **`readonly`** means that the property gets its value once, and can't be changed afterwards. It's like `readonly` in C# and `final` in Java.
- **`$this->date`** has no `$` in front of `date`. The dollar sign goes on `$this` only.
- **`\DateTimeImmutable`** is one of PHP's own classes, for dates. "Immutable" says that it never changes: when you add a day, you get a new date, and the old one stays. The backslash in front is about namespaces, and we come to it soon.

The three words for who may use something are the ones you know. **`public`** is for everybody, **`protected`** is for the class and the classes that extend it, and **`private`** is for the class alone. Drupal nearly always uses `protected` and not `private`, because somebody will want to extend your class for a reason you never thought of.

> **Coming from Python?** In Python, an underscore in front of a name asks people politely to stay away. In PHP, `protected` stops them. And there's no `self` in the list of parameters: `$this` is there by itself, in every method that isn't static.

### Interfaces: what can it do?

Everything in the library can be borrowed, whether it's a tent or a camera. We write that down as an **interface**:

`php-practice/src/BorrowableInterface.php` ([source](../code/chapter02/php-practice/src/BorrowableInterface.php))

```php
<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * Something that the gear library lends out.
 */
interface BorrowableInterface {

  /**
   * Gets the name that people know it by.
   */
  public function label(): string;

  /**
   * Gets the number of days that it can be borrowed for.
   */
  public function loanDays(): int;

}
```

An interface is a promise. It lists methods, and has no code in them. A class that says `implements BorrowableInterface` must have them all, and PHP refuses to load it if one is missing.

You'll see them everywhere in Drupal. Almost every important class has an interface next to it, with the same name and `Interface` at the end. When your code needs something, it asks for the *interface*, and not for the class. Then somebody can put a different class behind it, and your code never notices. We do exactly that in a moment.

> **Coming from Python?** Python trusts you: if it has a `label()` method, you can call it. PHP could work that way too, but writing the promise down lets the editor, PHPStan and PHP itself check it. Python's abstract base classes and protocols are the closest thing.

### Abstract classes: the work they share

A tent and a camera have a lot in common. They have a name, they can break, and they go out for a number of days. We don't want to write that twice, so it goes in a class that both of them extend:

`php-practice/src/GearBase.php` ([source](../code/chapter02/php-practice/src/GearBase.php))

```php
<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * What all gear has in common.
 */
abstract class GearBase implements BorrowableInterface {

  /**
   * The number of days for gear that doesn't say anything else.
   */
  protected const DEFAULT_DAYS = 7;

  public function __construct(
    protected readonly string $name,
    protected Condition $condition = Condition::Good,
  ) {}

  /**
   * {@inheritdoc}
   */
  public function label(): string {
    return $this->name . ' (' . $this->kind() . ')';
  }

  /**
   * {@inheritdoc}
   */
  public function loanDays(): int {
    return static::DEFAULT_DAYS;
  }

  /**
   * Says whether the item can be lent out now.
   */
  public function isAvailable(): bool {
    return $this->condition->canBeLent();
  }

  /**
   * Writes down that the item is broken.
   */
  public function markBroken(): void {
    $this->condition = Condition::Broken;
  }

  /**
   * Gets the kind of gear, such as "tent".
   */
  abstract protected function kind(): string;

}
```

**`abstract`** means that it isn't finished. You can't make an object of `GearBase`, only of a class that extends it. The method `kind()` is abstract too: every kind of gear has to answer for itself. Drupal has many classes like this one, called something with `Base` at the end, and they save you a lot of work. When you write a form, a block or a field type, you extend one of them and fill in the parts that are yours.

**`{@inheritdoc}`** is a note, which says that the description is on the interface. It saves us from writing it twice.

Now a tent is almost nothing:

`php-practice/src/Tent.php` ([source](../code/chapter02/php-practice/src/Tent.php))

```php
<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * A tent.
 */
class Tent extends GearBase {

  /**
   * {@inheritdoc}
   */
  protected function kind(): string {
    return 'tent';
  }

}
```

A class can only extend one other class, as in C# and Java. It can implement as many interfaces as it likes.

### Constants, `self` and `static`

`DEFAULT_DAYS` in `GearBase` is a **constant**: a value that belongs to the class and never changes. You reach it with two colons, `::`. Everything that belongs to the class, and not to one object, is reached that way, static methods too. `->` is for objects.

Look at how `loanDays()` reads it:

```php
return static::DEFAULT_DAYS;
```

**`self`** would mean "the class where this line is written", and that's always `GearBase`. **`static`** means "the class that this object really belongs to". Cameras have a `DEFAULT_DAYS` of their own, and `static` finds it. With `self`, every camera would go out for seven days, and we'd wonder why. When a class is made to be extended, `static` is usually what you want.

### Traits: methods to borrow

Cameras have serial numbers, and tents don't. But projectors will, one day, and maybe a drone. They don't have much else in common, so a shared parent isn't right. For this, PHP has **traits**:

`php-practice/src/SerialNumberTrait.php` ([source](../code/chapter02/php-practice/src/SerialNumberTrait.php))

```php
<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * For gear with a serial number.
 */
trait SerialNumberTrait {

  /**
   * The serial number, if somebody has written it down.
   */
  protected ?string $serialNumber = NULL;

  /**
   * Sets the serial number.
   */
  public function setSerialNumber(string $number): static {
    $this->serialNumber = strtoupper($number);
    return $this;
  }

  /**
   * Gets the serial number.
   */
  public function getSerialNumber(): string {
    return $this->serialNumber ?? 'unknown';
  }

}
```

A trait is a bundle of properties and methods that a class can take in. It works as if somebody had copied them into the class. You can't make an object of a trait, and it isn't a type that you can ask for.

Here's a class that uses it:

`php-practice/src/Camera.php` ([source](../code/chapter02/php-practice/src/Camera.php))

```php
<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * A camera. Everybody wants one, so they go out for a shorter time.
 */
class Camera extends GearBase {

  use SerialNumberTrait;

  protected const DEFAULT_DAYS = 3;

  /**
   * {@inheritdoc}
   */
  public function label(): string {
    return parent::label() . ', no. ' . $this->getSerialNumber();
  }

  /**
   * {@inheritdoc}
   */
  protected function kind(): string {
    return 'camera';
  }

}
```

Notice two different `use` in this language. *Inside* a class, `use` takes in a trait. At the top of a file, it imports a class. They have nothing to do with each other.

`parent::label()` calls the method that we're replacing, and then we add to what it gave us. Java writes `super.label()`, and C# writes `base.Label()`.

`setSerialNumber()` gives back `$this`, and its type is `static`: "an object of the same class". That's what makes it possible to call one method after another in a chain, `$query->condition(...)->sort(...)->range(...)`, and Drupal does that a lot.

The trait you'll meet first in Drupal is `StringTranslationTrait`. It gives a class the method `$this->t()`, which makes a text translatable.

### Enums: one of a few

A piece of gear is good, worn or broken, and never anything else. That's an **enum**:

`php-practice/src/Condition.php` ([source](../code/chapter02/php-practice/src/Condition.php))

```php
<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * The state that an item is in.
 */
enum Condition: string {

  case Good = 'good';
  case Worn = 'worn';
  case Broken = 'broken';

  /**
   * Says whether an item in this state can be lent out.
   */
  public function canBeLent(): bool {
    return $this !== self::Broken;
  }

}
```

You write `Condition::Broken`, and a typing mistake is an error instead of a bug. The text after each case is what we'd store in a database: `Condition::Broken->value` is `'broken'`, and `Condition::from('broken')` goes the other way. An enum can have methods, as in Java. C#'s enums are only numbers, so this is more than you're used to.

### All of it at work

`php-practice/05-classes.php` ([source](../code/chapter02/php-practice/05-classes.php))

```php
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
```

```text
Two-person tent (tent): 7 days
Mirrorless camera (camera), no. GL-0042: 3 days
bool(false)
bool(true)
Cannot modify readonly property GearLibrary\Practice\GearBase::$name
```

The loop doesn't know which one is a tent and which one is a camera. It asks for the label and the days, and each object answers in its own way.

Then look at `$same_tent`. We broke it, and `$tent` is broken too, because there's only one tent. **Objects aren't copied when you assign them, and arrays are.** If you really want a copy of an object, write `clone $tent`.

**`instanceof`** asks whether an object is of a class, or keeps an interface's promise. Ask for the interface when you can. What an object can do matters more than what it is.

The last part breaks the rules on purpose, to show that `readonly` is serious. You won't need code like that.

> **Try it:** Change `static::DEFAULT_DAYS` to `self::DEFAULT_DAYS` in `GearBase`, and run the file again. How long can you keep the camera now? Put it back afterwards.

## Giving an object what it needs

This is the most important idea in the chapter. If you only remember one thing for Chapter 3, make it this one.

The library has to know when things are due back. That depends on what day it is, and a program can ask the computer for that. But if we ask directly, in the middle of our code, we can never check what happens at the end of February without waiting for the end of February.

So we turn it around. We say what we need, as an interface:

`php-practice/src/ClockInterface.php` ([source](../code/chapter02/php-practice/src/ClockInterface.php))

```php
<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * Knows what day it is.
 */
interface ClockInterface {

  /**
   * Gets today's date.
   */
  public function today(): \DateTimeImmutable;

}
```

There are two clocks that keep the promise. One asks the computer, and the other is the one you've already seen, which always gives the same day:

`php-practice/src/SystemClock.php` ([source](../code/chapter02/php-practice/src/SystemClock.php))

```php
<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * Asks the computer.
 */
class SystemClock implements ClockInterface {

  /**
   * {@inheritdoc}
   */
  public function today(): \DateTimeImmutable {
    return new \DateTimeImmutable('today');
  }

}
```

And the desk that works out the dates is *given* a clock. It doesn't make one:

`php-practice/src/ReturnDesk.php` ([source](../code/chapter02/php-practice/src/ReturnDesk.php))

```php
<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * Knows when things are due back.
 */
class ReturnDesk {

  public function __construct(
    protected readonly ClockInterface $clock,
  ) {}

  /**
   * Works out when an item is due, if it's borrowed today.
   */
  public function dueDate(BorrowableInterface $item): \DateTimeImmutable {
    return $this->clock->today()->modify('+' . $item->loanDays() . ' days');
  }

}
```

Now we can choose:

`php-practice/06-working-together.php` ([source](../code/chapter02/php-practice/06-working-together.php))

```php
<?php

/**
 * @file
 * Objects that are given what they need.
 */

declare(strict_types=1);

require __DIR__ . '/autoload.php';

use GearLibrary\Practice\FixedClock;
use GearLibrary\Practice\ReturnDesk;
use GearLibrary\Practice\SystemClock;
use GearLibrary\Practice\Tent;

$tent = new Tent('Two-person tent');

// On the site: today's real date.
$desk = new ReturnDesk(new SystemClock());
print 'Borrowed today, due ' . $desk->dueDate($tent)->format('l, F j, Y') . "\n";

// To check our work: a day that we chose.
$desk = new ReturnDesk(new FixedClock('2037-02-25'));
print 'Borrowed on February 25, 2037, due ' . $desk->dueDate($tent)->format('l, F j, Y') . "\n";
```

```text
Borrowed today, due Friday, January 8, 2027
Borrowed on February 25, 2037, due Wednesday, March 4, 2037
```

(Your first line shows another date. That's the point!)

The desk works the same way in both cases, and it doesn't know which clock it has. This is **dependency injection**. It's a grand name for a modest idea: *don't fetch what you need, ask for it in the constructor.*

In our little program, we make the clock and the desk ourselves. Drupal has hundreds of objects that need each other, so it has a **service container** to do that for us. You write a class with a constructor that says `TimeInterface $time`, and when Drupal makes your object, it puts the right clock in. If you've used Spring or ASP.NET Core, you know this well. If you haven't, then you've just done it by hand, and the container is the same thing with somebody else doing the work.

> **Drupalism:** Drupal calls these objects **services**. It isn't something that runs on a server somewhere. It's an object that does a job for others, and that Drupal makes once for each request.

## Functions without a name

You'll often hand a small piece of code to a function: how to sort, or what to keep. PHP has two ways to write that.

`php-practice/07-closures.php` ([source](../code/chapter02/php-practice/07-closures.php))

```php
<?php

/**
 * @file
 * Functions without a name.
 */

declare(strict_types=1);

$days = ['tent' => 7, 'camera' => 3, 'stove' => 7];
$extra = 2;

// An arrow function sees the variables around it.
$longer = array_map(fn (int $number) => $number + $extra, $days);
print implode(', ', $longer) . "\n";

// A closure only sees what "use" gives it.
$describe = function (string $item) use ($days): string {
  return "$item: {$days[$item]} days";
};
print $describe('camera') . "\n";

// Sort by the number of days, and keep the keys.
uasort($days, fn (int $a, int $b) => $a <=> $b);
print implode(', ', array_keys($days)) . "\n";

// The function itself, as a value.
print implode(', ', array_map(strtoupper(...), array_keys($days))) . "\n";
```

```text
9, 5, 9
camera: 3 days
camera, tent, stove
CAMERA, TENT, STOVE
```

- **An arrow function**, `fn (...) => ...`, has one expression, and gives back its value. It sees the variables around it. It's the same as a lambda in your language.
- **A closure**, `function (...) use (...) { ... }`, can have as many lines as you like. But it *doesn't* see the variables around it, unless you list them after `use`. This catches everybody once. What it gets is a copy, as the value was when the function was made.
- **`<=>`** compares two values, and gives a number below zero, zero, or above it. That's what the sorting functions want. Java's `compareTo()` does the same.
- **`strtoupper(...)`**, with three real dots, is the function itself, and not a call to it.

## Namespaces, and how PHP finds a class

Thousands of people write modules for Drupal, and sooner or later two of them call a class `Loan`. **Namespaces** keep them apart. PHP writes them with backslashes:

```php
namespace GearLibrary\Practice;

use Drupal\Core\Form\FormBase;
```

`namespace` says where this file's classes belong. `use` says that when we write `FormBase`, we mean that one. Without `use`, PHP looks for `FormBase` in *our own* namespace, doesn't find it, and tells you so. That's why PHP's own classes have a backslash in front inside a namespace, as in `\DateTimeImmutable`: it means "start from the top".

So how does PHP find the file? Somebody has to tell it. In our examples, a small function does:

`php-practice/autoload.php` ([source](../code/chapter02/php-practice/autoload.php))

```php
<?php

/**
 * @file
 * Tells PHP where our classes are. In Drupal, Composer does this for us.
 */

declare(strict_types=1);

spl_autoload_register(function (string $class): void {
  $prefix = 'GearLibrary\\Practice\\';
  if (str_starts_with($class, $prefix)) {
    $name = substr($class, strlen($prefix));
    require __DIR__ . '/src/' . str_replace('\\', '/', $name) . '.php';
  }
});
```

The first time that PHP meets a class it doesn't know, it calls this function with the full name. The function turns the name into a path, and loads the file. That's called **autoloading**. The rule that it follows, where the namespace matches the folders and the class has the same name as its file, is a standard that nearly all of PHP uses, **PSR-4**.

You don't write this in Drupal. Each module gets a namespace, `Drupal\` followed by the module's name, and it stands for the module's `src` folder:

| Class | File |
|---|---|
| `Drupal\loan_desk\ReturnDesk` | `loan_desk/src/ReturnDesk.php` |
| `Drupal\loan_desk\Form\BorrowForm` | `loan_desk/src/Form/BorrowForm.php` |

If the name and the path don't match, down to the capital letters, Drupal can't find your class. Mac and Windows often don't care about capitals, and the live server, which runs Linux, does. When something works on your computer and not on the server, look here first.

## Attributes: notes that code can read

An **attribute** is a note on a class, a method or a property. It doesn't do anything by itself. Other code can read it, and act on it. C# has them too, and Java calls them annotations.

It's worth seeing how they work, because Drupal uses them to find your code. Here's an attribute of our own:

`php-practice/src/LendingRule.php` ([source](../code/chapter02/php-practice/src/LendingRule.php))

```php
<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * An attribute that marks a class as a rule for lending.
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
class LendingRule {

  public function __construct(
    public readonly string $id,
    public readonly string $label,
  ) {}

}
```

As you can see, it's a class. Here's another class, with a note on it:

`php-practice/src/OneCameraEach.php` ([source](../code/chapter02/php-practice/src/OneCameraEach.php))

```php
<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * Nobody takes two cameras home.
 */
#[LendingRule(id: 'one_camera_each', label: 'One camera for each person')]
class OneCameraEach {}
```

And this reads it:

`php-practice/08-attributes.php` ([source](../code/chapter02/php-practice/08-attributes.php))

```php
<?php

/**
 * @file
 * Reading an attribute, as Drupal does when it looks for plugins and hooks.
 */

declare(strict_types=1);

require __DIR__ . '/autoload.php';

use GearLibrary\Practice\LendingRule;
use GearLibrary\Practice\OneCameraEach;

$class = new ReflectionClass(OneCameraEach::class);
foreach ($class->getAttributes(LendingRule::class) as $attribute) {
  $rule = $attribute->newInstance();
  print $rule->id . ': ' . $rule->label . "\n";
}
```

```text
one_camera_each: One camera for each person
```

`OneCameraEach::class` is the full name of the class, as a string. It's safer than typing the name between quotes, because the editor knows what it is.

When you write a block for Drupal, you put `#[Block(...)]` on the class. Drupal goes through the modules' folders, reads the notes, and makes a list of all the blocks there are. You never register it anywhere. It feels like magic the first time, and now you know that it's about three lines of PHP.

> **Coming from Python?** It looks like a decorator, and it isn't one. A decorator is called, and can replace your function. An attribute only sits there until somebody reads it.

## Every request starts from nothing

Here's the biggest difference of them all, and it isn't in the language itself.

A web application in C#, Java or Python is a program that starts once. It answers one request after another, and its objects stay in memory the whole time. You can keep a list in a static variable, and it's there for the next visitor.

PHP starts over each time. A request comes in, PHP loads the code, makes the objects, builds the page and sends it. Then it throws everything away. The next visitor gets a new, empty PHP.

It sounds wasteful. But it has a good side: one request can't leave a mess behind for the next, and if one of them crashes, the others don't notice. (PHP does keep the translated code in memory, so it doesn't have to read all the files again.)

It explains a lot about Drupal:

- **What has to last must be stored**, in the database or in a cache. A property on your object is gone when the page has been sent.
- **Drupal caches nearly everything**, because building it all from nothing for each visitor would be slow. That's why there's a whole chapter on it, Chapter 14.
- **Clearing the caches** is the first thing to try when a change doesn't show up. Drupal keeps its list of routes, services and plugins in the cache too, so it doesn't notice a new one by itself: `ddev dr cache:rebuild`.

## The errors you'll meet first

PHP's messages are better than their reputation, but you have to get to know them. These are the ones that everybody gets in the first weeks, with the words that PHP really uses:

| PHP says | What happened |
|---|---|
| `Undefined constant "item"` | You forgot a `$`. PHP thinks that `item` is a constant. |
| `syntax error, unexpected token "print"` | Usually, a `;` is missing at the end of the line *before* the one it names. |
| `Unsupported operand types: string + string` | You joined two strings with `+`. Use a dot. |
| `Call to a member function label() on null` | You expected an object, and got nothing. The mistake is earlier, where the object should have come from. |
| `Class "GearLibrary\Desk\Tent" not found` | You forgot a `use` line. Look at the namespace in the message: it's yours, and the class lives in another one. |
| `Undefined array key "kayak"` | There's no such key. Check the spelling, or use `??`. |

Read the first line of the message, then the file and the line number. Below it, there's often a **stack trace**: who called whom. Go down it until you see a file that's yours. That's nearly always the place to look.

## Older PHP

Much of the PHP on the internet is old, and so is some of the code you'll work with. You don't have to write it, but you need to be able to read it:

| You see | Today |
|---|---|
| `array('tent', 'stove')` | `['tent', 'stove']` |
| `isset($a) ? $a : 'x'` | `$a ?? 'x'` |
| Properties listed first, and filled in one by one in the constructor | Constructor promotion |
| `@Block(id = "...")` in a comment above a class | `#[Block(id: '...')]` |
| `\Drupal::service('...')` in the middle of a class | The service comes in through the constructor |
| `switch` with a `break` in each case | Often `match`, which gives back a value |

The last one deserves an example, because you'll see it in this book:

```php
$text = match ($condition) {
  Condition::Good => 'Ready to go',
  Condition::Worn => 'Handle with care',
  Condition::Broken => 'In the workshop',
};
```

It compares with `===`, needs no `break`, and gives an error if nothing fits, instead of quietly going on.

Drupal 12 needs PHP 8.5, and Drupal 11 runs on 8.3. We only use what works on both.

## Code that somebody else wrote

Most of what you've programmed so far, at school or for yourself, you probably wrote from the first line to the last. You knew every corner of it, because you put it there.

Drupal is the other way round. There are hundreds of thousands of lines of code, written by thousands of people over many years, and your module is a small thing in the middle of it. You'll spend more time reading than writing. That's normal, it's the same in nearly every programming job, and almost nobody teaches it. So let's practice.

The first thing to accept is that **you'll never read it all, and you don't have to.** Nobody knows all of Drupal. The people who seem to are good at finding things. You're not trying to understand the system. You're trying to answer one question.

### Start with a question

Here's one: *under **People**, Drupal shows when each user was last on the site. How does it know?*

**1. Find a word to search for.** Look at the screen, and use the words you see there. The column says **Last access**. Search in the whole project in your editor, or in the terminal:

```bash
grep -rniE "last access" web/core/modules/user/src
```

You get a handful of results. One of them is the line "Updates the current user's last access time", in a file called `UserRequestSubscriber.php`. That sounds like our answer.

**2. Read the outside before the inside.** Don't start at the top and read every line. Look at the name of the class, the comment above it, what it implements, and the names of its methods:

```php
/**
 * Updates the current user's last access time.
 */
class UserRequestSubscriber implements EventSubscriberInterface {

  public function __construct(
    protected AccountInterface $account,
    protected EntityTypeManagerInterface $entityTypeManager,
    protected TimeInterface $time,
  ) {
  }

  public function onKernelTerminate(TerminateEvent $event) { ... }

  public static function getSubscribedEvents(): array { ... }

}
```

You can read this now! It's an event subscriber, so it listens for something. The constructor tells us what it needs: who the user is, a way to get at Drupal's content and users, and the time. We know a good deal about it, and we haven't read one line of what it does.

**3. Ask when it runs.** `getSubscribedEvents()` says `KernelEvents::TERMINATE`. In Chapter 1, we saw that this is the event after the page has been sent. So Drupal writes it down when the visitor already has the page, and nobody has to wait.

**4. Now read the one method that matters.**

```php
public function onKernelTerminate(TerminateEvent $event) {
  if ($this->account->isAuthenticated() && $this->time->getRequestTime() - $this->account->getLastAccessedTime() > Settings::get('session_write_interval', 180)) {
    // Do that no more than once per 180 seconds.
    /** @var \Drupal\user\UserStorageInterface $storage */
    $storage = $this->entityTypeManager->getStorage('user');
    $storage->updateLastAccessTimestamp($this->account, $this->time->getRequestTime());
  }
}
```

If the user is logged in, and it's more than 180 seconds since the last time, save the time. That's the answer to our question, and we know something new as well: the list can be up to three minutes wrong.

**5. Follow one step further, if you need to.** What does `updateLastAccessTimestamp()` do? Hold `Cmd` (or `Ctrl` on Windows and Linux) and click on it, and your editor takes you there. You may land on the *interface*, where there's no code. That happens all the time in Drupal. Both editors can take you on to the class that does the work: look for **Go to Implementations**.

**6. Stop.** You have your answer. There's a lot more to read in there, and it'll still be there tomorrow.

### When you're lost

- **Use the debugger.** Put a breakpoint where you think something happens, and load the page. If it stops, you were right, and the call stack shows how it got there. This is often faster than reading.
- **Ask who uses it.** In your editor, right-click the name of a method, and choose **Find Usages** in PhpStorm or **Find All References** in VS Code. The way something is used often explains it better than its own code.
- **Read the tests.** Each module has a `tests` folder. A test shows how the code is meant to be used, with real values. (If your project doesn't have core's tests, look at them on [git.drupalcode.org](https://git.drupalcode.org/project/drupal).)
- **Look for a small relative.** If you want to write a block, find the shortest block in core, and read that one. Core's biggest classes are no place to start.
- **Change something and see what happens.** Change a text, and look at the page. If it doesn't change, you're in the wrong file. Only do this on your own computer, and put it back afterwards, because we never change core. If you've lost track of what you changed, remove the `web/core` folder and run `ddev composer install`, and you have a fresh one.

### Working with it

Reading is one half. The other is to let go of the idea that you have to write everything yourself. When you come from building things from the ground up, it feels natural to write your own function for dates, or your own little login. In Drupal, somebody has nearly always done it, and hundreds of thousands of sites have tested it for you.

So before you write something, ask: *doesn't Drupal have this already?* And when you've found it, **do it the way Drupal does it**, even when you'd have done it differently. Name things the way others do, put files where others put them, and use the base class. It isn't because Drupal is always right. It's because the next person who opens your module will find what they're looking for. That person is often you, in six months.

It takes a while before it feels natural. At first, everything you read mentions three things you don't know. Each time, that number gets a little smaller. :-)

## Summary

You can now read modern PHP, and write it. Variables start with `$`, objects use `->`, classes use `::`, and a dot joins strings. Arrays are lists and dictionaries in one, and they're copied. Objects aren't.

Classes have interfaces that say what they can do, abstract classes for the work they share, traits to borrow from, and enums for a fixed set of choices. They get what they need through their constructor, and that one idea is the foundation of the next chapter. Attributes are notes that Drupal reads to find your code. And when a request is over, everything is gone.

You've also followed a question through Drupal's own code and found the answer, which is a skill you'll use every day.

In the next chapter, we write our first module. The return desk from this chapter moves into Drupal, and learns that the library is closed on Sundays.

## Exercises

The answers are in Appendix B.

1. Write a class `Stove`, for camping stoves that can be borrowed for five days. Print its label and its number of days together with the tent and the camera.
2. Write a function that takes an array of gear, and gives back the labels of everything that isn't broken, in alphabetical order. Give it types, and a comment that says what's in the arrays.
3. Write a class `Loan`, with an item and the day it was borrowed, neither of which can be changed. Give it a method that works out when the item is due, and one that says whether it's overdue. The second one should be *given* a clock. Use `FixedClock` to check the day that it's due and the day after. (challenge)
4. Chapter 1 said that Drupal runs its scheduled tasks after the page has been sent. Find the class that does it, in the module `automated_cron`. What does it check before it starts? How often does that happen on a new site, and where did you find the number? (challenge)

## Want to know more?

- [The PHP manual](https://www.php.net/manual/en/). Type `php.net/` and the name of a function in your browser, and you're on its page.
- [PHP: The Right Way](https://phptherightway.com/): a short tour of modern PHP and good habits, free to read.
- [PSR-4](https://www.php-fig.org/psr/psr-4/): the rule for namespaces and folders.
- [Drupal's PHP coding standards](https://www.drupal.org/docs/develop/standards/php).
- [3v4l.org](https://3v4l.org/): run a few lines of PHP in the browser, in nearly every version there has ever been.
