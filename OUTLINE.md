# Outline

What goes in each chapter of *Extending Drupal*. First draft 2027-01-01, with the author's answers the same day. The decisions behind it are in `PROJECT-LOG.md`. Word budgets are a rough guide for the manuscript, listings not counted: a chapter that needs more words gets them, and the book may be 600 to 1,000 pages.

## The reader

Programmers, and students in BSc programmes, who know C#, Java or Python and often little or no PHP. They don't need to know Drupal from the inside, and they don't need to have read Books 1 and 2.

## The test for Part 1

**Whoever has read Chapters 1 to 13 can build the music search project without looking for the basics elsewhere.** The book never builds that project itself: it teaches the same patterns with another subject. Part 1 is also the course: five sessions of four hours. Part 2 is for self-study, in any order the reader needs.

## What we build: a gear library

A club, a school or a department owns equipment (cameras, lenses, tripods, tents, stoves) and lends it out. We build the modules for that:

- **Gear**: gear items and gear types, suppliers and importers, loans, access.
- **Gear lookup**: finds an item's details in outside services and saves the values an editor chooses. A base module, and one submodule for each service.
- **Later additions**: loan history, "Tell me when it's back", a packed size field, Views, an API.

Each module stands alone: its own `composer.json`, README and tests, neutral names, and settings instead of assumptions about the site. The reader starts from an empty Drupal site. Lens & Trail, the club from Books 1 and 2, is the place we install the finished modules in the last chapter.

## Running threads

- **Coming from C#, Java or Python?** A short box wherever Drupal or PHP does something these readers don't expect.
- **Drupal 12 first**, with a note wherever Drupal 11 differs.
- **Security and tests from early on**: safe output from Chapter 3, permissions on every route, a first test in Part 1. The full chapters are in Part 2.
- **When it doesn't work**: each chapter shows the real error for its most common mistakes.
- **Exercises** at the end of every chapter, with answers in Appendix B.
- **Full explanations and good screenshots.** Better long and clear than short and vague, and never a tone that talks down to the reader.

## Part 1: The course

| # | Chapter | What's in it | Budget |
|---|---|---|---|
| 0 | Preface | Who the book is for, the series, how to use it in a course, how it was made. | 1,500 |
| 1 | Developing for Drupal | What a module is and when to write one, Drupal's architecture, from request to response, the tools (DDEV, Composer, `dr`, Xdebug), editor setup for PhpStorm and VS Code, settings files. | 9,000 |
| 2 | PHP for Programmers from C#, Java and Python | Variables, arrays, types, classes, closures, namespaces and autoloading, attributes, and that every request starts from nothing. Classes get the most space. Ends with finding your way in code that somebody else wrote. | 6,500 |
| 3 | Your First Module | The info file, a hook, a route and controller, a service and why we inject it, interfaces, a permission, safe output, a first unit test. Example: a page that says when something borrowed today must be back. | 9,000 |
| 4 | Forms | A settings form, validation and submit, options as radios and tables, **forms in several steps** (`$form_state`, rebuilding), altering another module's form. Example: loan settings, and a request to borrow in two steps. | 9,000 |
| 5 | Blocks and Theming | A block with settings, render arrays, templates, preprocessing, libraries, components, and the cache metadata every block needs. | 8,000 |
| 6 | Configuration and Storage | Where data goes, configuration and its schema, shipping configuration with a module, State, user data, the private tempstore, what ends up in Git. | 7,000 |
| 7 | Working with Entities | Content entities, fields, creating and loading, entity queries with `accessCheck()`, references, taxonomy terms, validation, filling in an entity form from code. | 7,000 |
| 8 | Your Own Entity Type | **Node or an entity type of your own?** with the touring band (below), then gear items and gear types, base fields, list and forms, a storage class, a pseudo-field, fields added by the site builder. | 9,000 |
| 9 | Your Own Plugin Type | Why plugins, an attribute, interface, base class and manager, a configuration entity for suppliers, a JSON importer, **a base module with submodules**. | 9,000 |
| 10 | Calling Other Services | HTTP with Guzzle, JSON to value objects, searching and then fetching by ID, API keys and where they belong, **fetching an access token and reusing it until it expires**, errors, limits and timeouts, encoding search text, a fake client in tests. | 9,000 |
| 11 | Saving What You Fetch | Choosing each value from either service, saving the services' IDs, **no duplicates**, reusing related content, a photo saved as Media, updating what exists, credits and licenses. | 8,000 |
| 12 | Access Control | Permissions, routes, entity and field access, access for each gear type, CSRF protection. | 7,000 |
| 13 | Autocomplete and Ajax | **Autocomplete** with our own route, results loaded on the same page, Ajax in forms, a preview before saving, and the same form without JavaScript. | 8,000 |

### Chapter 8's opening: the touring band

The author's own explanation from teaching. A band plays 40 stadium shows. Each show is a node: 40 pages that editors write, with a URL, a teaser, revisions and a place in the menu. Then everybody may RSVP, with 25,000 places a show: one million RSVPs. Are they nodes too?

- **What a node costs.** Content that is a node is written to four tables (`node`, `node_field_data`, `node_revision`, `node_field_revision`), plus two for every field added in the browser. An RSVP with three such fields is 10 rows, so a million RSVPs is 10 million rows. As an entity type of our own, with base fields and no revisions or translations, it's one row in one table.
- **What it does to the rest of the site.** Saving any node invalidates the `node_list` cache tag, so every cached list of nodes is thrown away, the list of shows included. While tickets are in demand, that's all the time, and it's exactly when the site is busiest. An RSVP entity invalidates `rsvp_list`, and the show pages stay cached. Every query on nodes also has a million rows more to work around.
- **What about locks?** Be precise: MySQL and MariaDB (InnoDB) lock rows, not whole tables, so one RSVP doesn't lock the node table. But all the saves compete for the same busy places, such as the one row that counts `node_list` invalidations. With tables of its own, the RSVP rush mostly waits for itself, not for the editors.
- **The rule.** Something people write, read and publish as a page: a node. Something the system records, in large numbers or with rules of its own: an entity type of your own. Gear items and loans follow from that.
- **What it doesn't solve.** Two people taking the last place at the same moment is still our problem: pointer to transactions (Chapter 17) and locks (Chapter 19).
- **Show it, don't claim it**: a script that saves the same RSVPs both ways and counts rows, time and what happened to a cached list of shows. Run it before any number about speed goes in the text.

Checked in Drupal 11.4.14's code (2027-01-01): the node tables, the list cache tags, and that Views adds an entity type's list tag to its results. To check again in Drupal 12.

### The sessions

| Session | Chapters |
|---|---|
| 1 | 1, 2, 3 |
| 2 | 4, 5 |
| 3 | 6, 7, 8 |
| 4 | 9, 10 |
| 5 | 11, 12, 13 |

### The project's requirements, and where the book teaches them

| The project needs | Chapter |
|---|---|
| A base module with one submodule for each service | 9 |
| Services and dependency injection | 3 |
| A plugin type that a third service can join (extra) | 9 |
| HTTP calls with Guzzle | 10 |
| A place for API keys, and keys kept out of Git | 6, 10 |
| An access token that is kept and reused | 10 |
| A clear message and a log entry when a service fails | 3, 10 |
| Searching two services and showing the results to choose from | 4, 10 |
| Suggestions while typing | 13 |
| Fetching details by ID after the choice | 10 |
| Choosing each value from either service | 4, 11 |
| Keeping values between steps | 4, 6 |
| The services' IDs saved with the content | 11 |
| Saving to a content type | 7, 11 |
| Saving to an entity type of one's own | 8, 11 |
| An image saved as Media | 11 |
| Related content linked, and reused when it exists | 7, 11 |
| No duplicates | 7, 11 |
| Fields created by the module, or requirements described | 6, 8 |
| Permissions for searching and saving | 12 |
| Search text with special characters | 10 |
| Filling in the content's own form (extra) | 7 |
| Ajax and a preview (extra) | 13 |

## Part 2: Going further

| # | Chapter | What's in it | Budget |
|---|---|---|---|
| 14 | Caching | Tags, contexts, max-age, the page caches, lazy builders, a cache bin of our own. | 7,000 |
| 15 | Events, Email and Tokens | Event subscribers, events of our own, redirects, sending mail, tokens. | 7,000 |
| 16 | Menus, Tabs and Links | Menu links, local tasks and actions, contextual links, derivers. | 5,000 |
| 17 | The Database API and Updates | A loan history table, queries, transactions, update hooks, post-updates and deploy hooks. | 8,000 |
| 18 | Your Own Field Type | Packed size: field type, widget, formatter, settings. | 7,000 |
| 19 | Batches, Cron, Queues and Locks | Long imports, scheduled imports, "Tell me when it's back" emails. | 8,000 |
| 20 | Views | Gear and loans in Views, field, filter, argument and cache plugins. | 8,000 |
| 21 | Files and Images | Private uploads, a CSV importer, file access, image styles in code. | 6,500 |
| 22 | JavaScript in Your Module | Behaviors, `once()`, settings from PHP, coding standards. | 4,000 |
| 23 | Languages and Translation | Translatable text, shipped translations, translatable gear, configuration. | 6,500 |
| 24 | Automated Testing | Unit, kernel, functional and JavaScript tests. | 6,500 |
| 25 | Writing Secure Modules | An audit of our own modules: access, output, injection, downloads, limits. | 7,000 |
| 26 | Migrating Data | The gear library's old database, source and process plugins, a feed as a migration. | 8,500 |
| 27 | Providing Web Services | JSON:API, REST resources, a feed of our own, OAuth. | 8,000 |
| 28 | Packaging and Sharing | `composer.json`, a recipe, releases, drupal.org. | 6,000 |
| 29 | The Gear Library at Lens & Trail | Installing the finished modules on the club's site, with Book 2's theme. What a site has to provide, and what we had to change. | 3,500 |

## Appendices

- **A. Build Your Own Project**: the music website and the music search module. Adapt the old Appendix B, after the author has revised the project for the next semester.
- **B. Answers to the Exercises**: for every chapter, because the book is also used outside a classroom.
- **C. Where Drupal 11 Differs**: every Drupal 11 note in the book, in one table.

## The first example: the return date

Borrow something today, and bring it back by Tuesday, skipping the days the library is closed. The author's condition (2027-01-01): it has to teach the same ideas a first "hello world" module usually does. It does:

| The idea | With the return date | Chapter |
|---|---|---|
| A route and a controller | The page `/borrow-today` | 3 |
| A service, injected, behind an interface | The calculator of the return date, with the clock injected | 3 |
| A unit test | A fixed clock, weekends and closed days | 3 |
| Logging | A line in the log when the settings change | 4 |
| A configuration form | The length of a loan, and the closed days | 4 |
| A block with settings | "Borrow today, back by Tuesday" on any page | 5 |
| A template, suggestions, a library, a component | The return date, with its own look when the library is closed | 5 |
| Configuration and its schema | The same settings, shipped with the module | 6 |
| Output that depends on time and user | Right until midnight, then wrong: max-age, and a lazy builder for the borrower's name | 14 |
| An event of our own | Other modules can move the date, such as in an exam week | 15 |
| A redirect subscriber | Away from the request form while the library is closed | 15 |
| Mail and tokens | A confirmation with the return date as a token | 15 |
| Menu links, tabs, contextual links | The page, its settings tab, and a link on the block | 16 |
| A pseudo-field | The return date on a gear item's page | 8 |
| JavaScript | The time left until the library closes | 22 |
| Translation | Whole sentences with a date in them | 23 |

## The practice service

A small Drupal site of our own with gear information. Readers' modules search it, fetch details and photos, and get an access token that expires.

- **A DDEV project on the reader's own computer** (the author, 2027-01-01). Nothing to host, no accounts to approve, and the book still works when a server is gone. A reader can practice failures too: an expired token, a slow answer, too many requests, or a service that is down (`ddev stop`).
- The modules' settings hold the service's address, so the same site can be hosted for a class later, if somebody wants to.
- **Proposed**: it's built with what Chapter 27 teaches (JSON:API or a feed, and Simple OAuth with client credentials), so the reader meets the other side of it later in the book.
- It has information about gear only, and no personal data. Photos have open licenses and credits.
- **The second service** is a real one. Wikidata is the candidate, when its coverage of cameras, lenses and outdoor gear has been tested.
- To test: how one DDEV project calls another, on macOS, Windows and Linux.

## Still open

- The practice service: its name, and how the reader sets it up next to their own site (Chapter 10).
- The second service, after the test of Wikidata.
- The theme visitors see is Olivero, added with Composer, as in Books 1 and 2 (the author, 2027-01-01). To place: which chapter adds it, probably Chapter 5.
