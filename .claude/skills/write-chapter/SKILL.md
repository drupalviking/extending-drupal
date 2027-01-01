---
name: write-chapter
description: Use when drafting, rewriting, or revising a chapter or appendix of the Extending Drupal book in this project (manuscript/, code/, book/). Covers grilling the author about scope first, the series' shared voice and practices, readers who come from C#, Java or Python, the gear library and its test site, standalone modules on Drupal 12 with notes for Drupal 11, code in tested files, and the chapter structure.
---

# Writing a chapter

The book teaches module development to people who can program, but often not in PHP and not in Drupal. Read `README.md`, `PROJECT-LOG.md` and `OUTLINE.md` before starting. This skill is adapted from *Building Online Stores with Drupal*'s, which came from the first two books': the voice and the structure are the series', so a change to them belongs in all four.

## 1. Ask first

Before drafting, grill the author: what to include, what to leave out, which examples to use, where backlog items fit, and anything you'd otherwise have to guess. The author asked for **a lot of questions where they're vague**. Recommend an answer for each. Don't draft until they've answered; for the questions they skip, use your recommendation and say so in the report.

Chapters are as long as they need to be (the author, 2027-01-01: longer explanations and better screenshots, rather than vague text and an arrogant tone).

## 2. One series, one way

The author's rule (2027-01-01): we don't teach something in one book and then do it very differently in another. Before you write about something, search the other books' `manuscript/` for it:

- `../developing-open-sourced-web-software-with-drupal` (Book 1), `../theming-drupal` (Book 2), `../building-online-stores-with-drupal` (Book 4).

Use the same word, the same commands, the same file layout and the same reasons. If this book has to do it differently (a newer Drupal, a developer's needs), say so in the text and why. If two books differ already, ask the author, and add it to "Differences between the books" in `PROJECT-LOG.md`.

The book may quote and point to the others, but nothing depends on them: no site, script or file from another book's repository.

## 3. Gather the material

- Text, code and examples are newly written or the author's own. Never copy or paraphrase another book.
- Check facts against Drupal 12's code (`../gear-library/web/core`), then drupal.org documentation and change records. Prefer what the code and the screen say over memory. Record versions in `data/numbers.yml`, and anything release-dependent in the README's "Check before publication".
- **Check for new releases before taking screenshots**: new releases change the screens.
- A bug in core or a contributed module: check its issue queue first, as the global rule says.

## 4. Voice

The series' voice:

- Conversational and warm. "We" for the authors and for doing things together, "you" for the reader. Never "I", except in a personal story signed with the author's name.
- Reassure where it's hard ("it takes a while to wrap your head around render arrays"). Admit when there's no clean answer. Light humor and the author's emoticons (`;-)`, `:-)`) are welcome.
- Explain *why*, not only how. Every new term is explained the first time it appears, in plain words, before the technical name.
- **Introduce every new tool, module or service properly**: a paragraph or two before using it: what it is, where it lives, what it does for us, and why we picked it.
- Point to other chapters, and to the other books, in full friendly sentences, never a bare "Chapter 7."
- **Lists are lists.** Several answers, steps or points never go in one paragraph as "(1) ... (2) ...". Write them as a list, and answers to numbered questions as a numbered list with the same numbers (the author, 2027-01-01).
- Never talk down. Tone check before finishing:
  `grep -niE "\b(simply|obviously|easy|easily|of course|clearly|trivial|basically|just)\b" manuscript/NN-*.md`
- US spelling. One line per paragraph.

### These readers

- They've mostly built things from the ground up, and have little practice in reading code that somebody else wrote. When a chapter uses a part of Drupal, show where it is and how to find it, not only what to type.
- They know classes, interfaces and types, from C#, Java or Python. Don't explain what a class is; do explain what PHP and Drupal do differently, in a `> **Coming from C#, Java or Python?**` box where it would mislead or help. A comparison, never a contest. Check claims against those languages' documentation.
- Explain a PHP feature where the code first uses it, with the version that brought it.
- Instructions for an editor are for both PhpStorm and VS Code.

## 5. The gear library

- A club, a school or a department that lends out its equipment. All names and data are fictional. Never name the author's own projects or clients without their explicit OK.
- **Each module stands alone**: it works on any Drupal site, with its own `composer.json`, README and tests, neutral names, and settings instead of assumptions. Lens & Trail is a place to install them, in the last chapter.
- **The music search project is never built or given away.** Part 1 has to teach what it needs: check the chapter against the table in `OUTLINE.md`.
- Drupal core only, no Drupal CMS.
- Dates: relative to today where the module works that way. Every fixed upcoming date is in **2037**, as in the other books.

## 6. The code and the test site

- The test site is a DDEV project outside this repository, `../gear-library`: Drupal 12, PHP 8.5, `admin` / `12345`. `tools/setup.sh` builds it from `code/start/`. `tools/use-step.sh NN MM` restores the snapshot `start`, copies the step, installs its modules and runs its `content.php`; `--keep-data` only changes the code and runs the updates, as on a live site.
- **Git, configuration and settings as in Book 4**: `settings.php` and `settings.local.php` in git without secrets, an environment switch, `config/sync/` outside the web root, the same `.gitignore`.
- **Drush 15 and `dr`**: `ddev dr`, never `drush`. There's no `site:install` or `cex`. `user:login` is there, but prints `http://localhost` as the address, so the book logs in with the password; `updatedb` takes `--no-interaction`, not `-y`.
- One complete, working step per section: `code/chapterNN/steps/NN-name/web/modules/custom/<module>/`. Start a chapter from the previous chapter's last step. Variants and broken-on-purpose stages go in `code/chapterNN/snippets/`.
- **Never type code into the manuscript.** Use the directives (see `tools/build.py`): `<!-- include: path [key=x] [function=y] [lines=a-b] [as=label] -->`, `<!-- diff: old new -->`. A changed file: show the diff, then the complete file in `<details><summary>The complete file</summary>`. Build a long class in stages. Short one-liners may be inline.
- Style: `declare(strict_types=1)`, typed signatures, constructor promotion, hook classes, attributes, autowiring, doc comments, `core_version_requirement: ^11.4 || ^12` (ask the author before changing it).
- No placeholder names (`foo`, `my_module`).
- Security from the start: every route has the right access rule, and output is escaped.
- Test every step: install it, request its pages, submit its forms, read `ddev dr watchdog:show`. Then phpcs (Drupal, DrupalPractice), PHPStan and the step's own tests, all clean. Reproduce the common mistakes and quote the real errors.
- **Drupal 11**: where something differs, test it there before writing the note, and add it to the appendix's list.

## 7. Structure of a chapter

1. A short opening: what the chapter covers, why it matters, and the state the site starts in.
2. Sections in the order the reader would do things. Steps as numbered lists, labels on screen in **bold**, paths in `code`.
3. `> **Try it:** ...` blocks.
4. `> **Drupalism:** ...` boxes for words that mean something else elsewhere ("entity", "node", "plugin", "service").
5. `> **Coming from C#, Java or Python?**` boxes (above).
6. **Summary**: what the reader can now do.
7. **Exercises**: 3 to 6, from repeating a step to a small open task. "(challenge)" for harder ones, "(advanced)" for ones that go beyond the chapter. **Every exercise has a tested answer, with the reasons, in Appendix B**, because the book is also used outside a classroom.
8. **Want to know more?**: drupal.org documentation and other free resources. Verify every link.

## 8. Screenshots and files

- More screenshots rather than fewer. Show the page before and after a change, and the form or the admin page the text talks about.
- `manuscript/images/NN-what.png`, placed as `![What it shows](images/NN-what.png)` then `*Figure N.M: Caption*`. No square brackets in alt text, no `![[...]]`.
- Add them to `tools/screenshots.py`, and look at every shot against its caption.
- Notes for the author: `%% ... %%`. Numbers that go out of date: `{{ number:name }}`, from `data/numbers.yml`.
- No slides until all four books are written (the author, 2027-01-01).

## 9. Finish

- `python3 tools/build.py && python3 tools/build.py --check`.
- Update the README status row and "Check before publication", and `PROJECT-LOG.md`.
- Commit on the current branch (never `main`); ask before creating any branch. No Claude attribution lines in commits.
- Always give the author the pull request's title and description, ready to paste, in the same message that says the chapter is done: what the reader learns, what else changed, what was tested and what wasn't (the author, 2027-01-02).
- Report to the author: what's new, what was tested and what wasn't, every assumption, and the scope questions for the next chapter. There's no review between chapters, so check your own work the harder: nobody else reads it until the book is finished.
