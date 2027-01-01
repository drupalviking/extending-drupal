# Project log

Decisions, history and open items for *Extending Drupal*. `OUTLINE.md` has what goes in each chapter.

Last updated: 2027-01-01.

## Where we are

Read this first when picking the work up in a new session.

### Resume here (2027-01-01)

- The repository is set up, on `documentation/outline`: the tools, the `write-chapter` skill, `CLAUDE.md`, `code/start/`, and the test site `../gear-library`. `OUTLINE.md` has the plan.
- Chapters 1 and 2 are merged, and Chapter 3 is drafted on `feature/chapter-03`. Next: the scope questions for Chapter 4.
- The practice service has to be ready for Chapter 10, not before.

## How we work

Same as the other books.

- **The author** (Hilmar Kári Hallbjörnsson) decides what goes in, reviews every chapter, and pushes and merges. Claude drafts, builds, tests and commits.
- **One chapter at a time, without a review in between.** Claude asks about scope, drafts, tests and commits, and goes straight on to the questions for the next chapter. The author reads the whole book on paper when every chapter is written. (2027-01-01, the author)
- **Branches**: one for each chapter, in all the books (2027-01-01, the author). Any other branch only after the author says yes in the conversation. Claude never commits to `main`, pushes, opens pull requests or merges.
- **No Claude attribution lines in commits.**
- Markdown with one line per paragraph, US spelling, and the book's voice is "we", never "I".
- Code is never typed into the manuscript: it's included from tested files.

## Decisions

- [x] Everything in the book is newly written, or the author's own material. (2027-01-01)
- [x] The modules stand alone: they work on any Drupal site and don't depend on Books 1 and 2. Lens & Trail is one place to use them, which ties the series together. (2027-01-01)
- [x] Drupal 12 first, with notes for Drupal 11. (2027-01-01)
- [x] The reader: programmers and BSc students who know C#, Java or Python, often with little or no PHP. (2027-01-01)
- [x] The book is in two parts: Part 1 (Chapters 1 to 13) is the course and teaches everything the student project needs, Part 2 is for self-study. Calling other services belongs in Part 1: the author taught it in the course, because it's a large part of the project. (2027-01-01)
- [x] The pace: five sessions of four hours, more than a third of a semester in Iceland. For students who can program already, that's a reasonable load, so Part 1 isn't shortened to make it lighter. (2027-01-01, the author)
- [x] The student project is revised for the next semester later, as its own piece of work. (2027-01-01, the author)
- [x] Chapter 8 opens with the author's explanation of why to write an entity type: a touring band's 40 shows are nodes, and the million RSVPs aren't. Details in `OUTLINE.md`. (2027-01-01, the author)
- [x] The subject of the whole book: a gear library. (2027-01-01, the author)
- [x] The first module works out the return date, as long as it covers the ideas a "hello world" module teaches. `OUTLINE.md` has the list. (2027-01-01, the author)
- [x] A practice service of our own with the gear information, as a DDEV project on the reader's computer. (First planned on Um að gera's servers; changed the same day by the author.)
- [x] The same tone and the same way of doing things in all four books: we don't teach something in one and do it very differently in another. (2027-01-01, the author)
- [x] Git, configuration and settings as in Book 4. (2027-01-01, the author)
- [x] Olivero is the theme visitors see, as in Books 1 and 2. (2027-01-01, the author)
- [x] No slides, for any of the books, until all four are written. (2027-01-01, the author)
- [x] No limit on chapters or pages (600 to 1,000 pages is fine): longer explanations and better screenshots, rather than vague text and an arrogant tone. (2027-01-01, the author)
- [x] Answers to the exercises go in an appendix, because the book can be used outside a classroom. (2027-01-01, the author)

### Chapter 1 (2027-01-01)

Answered by the author:

- [x] The full settings files and Git setup, one file at a time, with a first commit: the same setup as Book 4 teaches.
- [x] Full editor instructions for PhpStorm and VS Code, with Xdebug in both.
- [x] phpMyAdmin and Devel stay. Environment Indicator leaves the chapter (see the backlog).
- [x] Code checks from the beginning: good working habits right away. PHPUnit comes with the first test.
- [x] A section on Windows (DDEV with WSL2), because some students use it. It's written without being tested, and corrected when a reader reports a problem.
- [x] A short, honest box on AI assistants. Its main point: if you let AI do the work, you have no clue what it's doing, and it can do strange things you don't want.
- [x] No personal story in the chapter.

Recommended by Claude, and not commented on by the author:

- No module yet: the reader ends with a working site, editor and debugger.
- A short "what is a module", then the site, and then the architecture.
- The architecture follows one request through Drupal. Other subsystems get a short table that points to later chapters.
- Half a page of history: what changed with Drupal 8, and why old tutorials mislead.
- One page on site building for readers new to Drupal, pointing to Book 1.

### Chapter 2 (2027-01-01)

- [x] Deep on classes, because all of Drupal is made of them. (The author)
- [x] A short self-test at the start, so PHP programmers can skip the chapter. (The author)
- [x] A section on working with code that somebody else wrote. The students have mostly built everything from the ground up, and get stuck when they have to read other people's code. (The author)
- The rest follows Claude's recommendations: small scripts without Drupal, the gear library in every example, one table for all four languages, much space for arrays, strict types in every file, a short guide to older PHP, and PHP's own error messages.
- The examples end with a return desk and a clock that are put together by hand. Chapter 3 moves them into Drupal.

### Chapter 3 (2027-01-02)

- [x] Everything by hand. The code generator gets one short paragraph: using it defeats the purpose of the book. (The author)
- [x] Closed on Saturdays and Sundays, at Easter, and on December 24, 25 and 31 and January 1. (The author) "Easter" is taken as Good Friday to Easter Monday.
- [x] The calculation starts in the controller and moves to a service. Autowiring from the start, and `create()` shown once. `hook_help` as the first hook. A first unit test. (The author agreed)
- The module is called `loan_desk`, and the page has its own permission, "View return dates".
- The holidays are a service of their own, `ClosedDaysInterface`, so that Chapter 4 can read them from settings, and another module can replace them.
- Writing to the log moved to Chapter 4, where there's something worth logging.
- Drush 15 has no `generate` command. The generator is `vendor/bin/dcg`.

## Differences between the books

Found on 2027-01-01, comparing the manuscripts and the writing skills. The voice, the chapter structure, the boxes, `admin` / `12345`, DDEV and the 2037 dates are the same. These aren't:

| | Books 1 and 2 | Book 4 | This book | Recommended |
|---|---|---|---|---|
| Command line | `ddev drush`, Drush 14.x-dev. Book 1 has a box on `dr`, and waited for a stable Drush 15 | `ddev dr`, Drush 15 | `ddev dr`, Drush 15 | Move Books 1 and 2 to `dr`: Drush 15.0.1 is stable. Some commands they use have no `dr` version yet, so check those first |
| Settings | DDEV's `settings.php`, with the sync folder changed in Book 1's Chapter 21 | `settings.php` and `settings.local.php` in git, with an environment switch | As Book 4 | Keep Book 1 simple for beginners, with a pointer to the fuller way |
| Git | Explained, not practiced | From Chapter 2 | As Book 4 | Fine as it is: these readers need it, Book 1's don't |
| Modules kept out of the export | Not mentioned | Not mentioned | `config_exclude_modules` for Devel | Add it where a book installs a development module |
| How `settings.php` loads the next file | DDEV's own | `include`, without looking | `require`, after `file_exists()` | Decided by the author, 2027-01-01: as here. Change Book 4 |
| `user:login` | `drush user:login` | Says that `dr` doesn't have it, but it does | Not used | Correct Book 4's Chapter 2 and its skill: the author agreed, 2027-01-01 |
| Theme for visitors | Olivero, with Composer | Default Admin until its own theme | Olivero, with Composer | Decided 2027-01-01 |
| Exercise answers | Only for "(advanced)" ones | Only for "(advanced)" ones | All | The author to say whether the other books should follow |

## The test site

`../gear-library`, a DDEV project (PHP 8.5, MariaDB 11.8, Drupal 12.0.1, Drush 15.0.1), built by `tools/setup.sh`. On this machine it answers at `https://gear-library.ddev.site:8443`, because port 443 is taken. Log in with `admin` / `12345`. The snapshot `start` is the site without the book's modules.

- Installed from `code/start/config/sync/` with Minimal as the profile, as Book 4's: Drupal can't install Standard from configuration. The configuration is Standard's otherwise. A reader installs Standard in the browser.
- A temporary line for `masterminds/html5`, one development package for Drush, and core from its repository for the tests: the reasons are in the README's "Check before publication".
- The site has a git repository without commits, as Book 4's.

## Backlog

- [ ] Environment Indicator: place it in an appendix here, or in one in Book 1. Not decided.
- [ ] The preface, written last: the same setup and acknowledgments as Book 1's, with this book's own added.
- [ ] Check that the modules' names are free on drupal.org.
- [ ] Test Wikidata's coverage of gear.
- [ ] Design the practice service: see *Still open* in `OUTLINE.md`. A project and repository of its own.
- [ ] Update the back cover's text in `cover/series.typ` (the master is in *Theming Drupal*): it describes readers as PHP developers who know Drupal as site builders, which no longer fits.
- [ ] Revise the student project for the next semester, then Appendix A.
- [ ] Place the four developer Q&A drafts from Book 1's `archive/developer-qa/`.
- [ ] Slides for teachers, when all four books are written.
- [ ] PHPUnit, with the first test: Drupal 12's download has no test classes, so the reader has to get core from its repository (`preferred-install`, as in `code/start/composer.json`). phpcs and PHPStan (level 5) are set up in Chapter 1.
- [ ] **When Drupal's next release is out** (the author expects it in the first week of January 2027): remove the line `"masterminds/html5": "2.15.1 as 2.12.1"` from `code/start/composer.json`, and run `composer update`. `core-recommended` 12.0.1, 11.5.1 and 11.4.15 hold that library at 2.12, which Composer blocks since the advisories of 2026-12-28. Tested 2027-01-01: a new project from `recommended-project:^12` still installs, and so do Drush and Olivero on it, because the template has its own lock file. A full `composer update` fails. The line gives the fixed version, and leaves the security check on. It's for this site only: one of core's own tests then fails, because the newer library writes an empty `srcset` as `srcset=""`, which means the same in HTML.
- [ ] **Move Books 1 and 2 from `drush` to `dr`**, after the author's review of the printed books (printed Monday 2027-01-04, review expected within two weeks). Check first which of their commands have no `dr` version. (2027-01-01, the author)
- [ ] Should Books 1, 2 and 4 answer every exercise, as this one does? The author is thinking about it. (2027-01-01)

## History

### 2027-01-01 – Scope and outline

- Settled the scope with the author, and drafted `OUTLINE.md` and this log.
- Set up the repository and the test site from Book 4's, and compared how the books do things.
- Drafted Chapter 1, after running its commands on a new Drupal 12 site. Found on the way: Drupal 12's installer doesn't ask for a profile, and it runs controllers in a fiber, so a debugger's call stack starts there.
