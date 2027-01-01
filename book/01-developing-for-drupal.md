# Developing for Drupal

Imagine a club that lends out equipment: cameras and tripods, tents and stoves. Somebody borrows a tripod on a Friday and brings it back the week after. Drupal can give that club a website with pages, photos, a search and user accounts, and we don't have to write a line of code for any of it. But it doesn't know what a loan is. It can't work out when the tripod is due back, refuse to lend it to two people at once, or look up a camera's weight in somebody else's database.

That's where we come in. In this book we teach Drupal new things by writing **modules**, and the club, which we call the **gear library**, is what we build them for.

There are no modules in this chapter yet. Before we write one, we need somewhere to run it, tools that tell us when we've made a mistake, and a rough map of what happens inside Drupal. At the end of the chapter you have a Drupal 12.0.1 site on your own computer, kept in git, with an editor that understands Drupal and a debugger that can stop it in the middle of a page.

## Before we start

A word about learning Drupal. It's a big system, and some of its ideas are hard to get hold of the first time you meet them. That says nothing about how good a programmer you are. Experienced developers who come from other systems get stuck in the same places: dependency injection, render arrays, the many ways to extend Drupal, and caching are the usual suspects.

We try to be honest about that in this book. When something is hard, we say so, and we tell you what you need to understand right away and what can wait. Many of these ideas only make sense after you've used them a few times, and that's how it's meant to work. If something in this chapter feels abstract, let it be. You'll see every bit of it again, in working code.

We assume that you can program, and that you know what classes, objects, methods and interfaces are, from C#, Java, Python or another language. If PHP is new to you, the next chapter is written for you: it covers what PHP does differently. You don't need to know Drupal, or Symfony, the PHP framework that Drupal is built on.

## What a module is

Drupal is made of three kinds of parts:

- **Drupal core** is what you get when you download Drupal: the code that handles users, content, permissions, forms, languages, caching and much more. Parts of core are modules themselves, and you can turn many of them on and off.
- **Modules** add features. Some come with core. Thousands more are free to download from drupal.org, where they're called **contributed** modules, or *contrib* for short. And some are written for one site or one organization. Those are **custom** modules, and they're what we write in this book.
- **Themes** decide how the site looks: the HTML, the CSS, and where things go on the page. They're the subject of *Theming Drupal*, the second book in this series.

In practice, a module is a folder with a small file that tells Drupal its name, and next to it the PHP classes and settings files that do the work. Install the module, and Drupal finds what's in the folder and starts using it. Uninstall it, and the feature is gone again. Drupal's own files are never changed.

That last part is the most important rule in Drupal development, so let's say it on its own: **never change the code of core or of a contributed module.** The next update replaces those files, and your changes disappear with them. Everything you'd want to change has a way in from a module of your own, and a large part of this book is about finding it.

### When not to write one

Code you write is code you have to look after: you test it, you fix it, and you update it when Drupal changes. So before you write a module, look for a way around it:

1. **Can Drupal do it already?** You'd be surprised how far you get in the browser, as we'll see in a moment.
2. **Is there a contributed module for it?** Search on drupal.org. Check that it supports your version of Drupal, that somebody has worked on it lately, and that it has the shield that says it's covered by Drupal's security advisory policy.
3. **Is there one that does most of it?** Then a small module of your own that changes the last part is usually less work than writing the whole thing.

If the answer is no three times, write your module. That happens a lot, so don't feel bad about it. ;-)

### What you can build without code

If you've never built a site with Drupal, here are the words you need for now. People who build Drupal sites in the browser are called **site builders**, and this is what they work with:

- A **content type** describes one kind of content, such as an article or an event. It has **fields**: a title, a date, a photo. One piece of content is called a **node**.
- **Taxonomy** is Drupal's word for categories and tags.
- **Blocks** are pieces of a page, such as a menu or a search box, that you place in the theme's **regions**: the header, the sidebar, the footer.
- **Views** makes lists: the ten newest articles, or all the events in May. You choose the fields, the filters and the order, and Views writes the database query for you.
- **Roles** and **permissions** decide who may do what.

> **Drupalism:** A **node** has nothing to do with Node.js, or with the nodes in a tree. It's one piece of content, and that's all. You'll meet a bigger word too, **entity**: nodes, users, categories and uploaded files are all entities, and in Chapter 8 we make a kind of our own.

It pays to know this side of Drupal, because a good module fits into it. When our gear library has loans, a site builder should be able to list them with Views and place them in a block without asking us for more code. The first book in this series, *Building Websites with Drupal*, covers site building from the beginning. You don't need to have read it to follow this one.

### A little history, because of the search results

You'll search the web for answers, and much of what you find will be wrong for your version. It helps to know why.

Drupal began in 2001, and for its first fifteen years or so it was written in its own style of PHP, with functions rather than classes. **Drupal 8**, in 2015, was close to a new system: object-oriented, and built on parts of Symfony. Modules for Drupal 7 had to be written again. Since then the steps have been much smaller. A new major version is mostly the previous one with its outdated code removed, so a module that's kept up to date moves from one version to the next with little work.

So when you find a tutorial, look at the version first:

- **Drupal 7 or older**: the code won't work, and the ideas have often changed too. File names that end in `.inc`, and functions such as `hook_menu()`, give it away.
- **Drupal 8 to 10**: the ideas mostly hold, and the details have moved on. Where an old example has a comment such as `@Block(...)` above a class, today's Drupal uses a PHP attribute, `#[Block(...)]`. Where it has a list of functions in a `.module` file, we use methods in a class.

This book is written for Drupal 12. Most of it is the same in Drupal 11, and where it isn't, we say so.

## A site to work on

Let's build the place where we'll work. It takes a few commands and a visit to the browser.

### DDEV

Drupal needs a web server, PHP and a database. You could install all three on your computer, but then every project has to share them, and no two developers have quite the same setup. Instead we use **[DDEV](https://ddev.com)**, the local development environment that the Drupal community recommends. It runs the web server, PHP and the database in **containers**: small, closed-off environments on your computer, one set for each project. You don't have to know how containers work. You run `ddev start`, and the project is there. All the books in this series use it.

DDEV needs **Docker**, or a program that does the same job, to run the containers. On macOS and Linux, follow the [installation guide](https://docs.ddev.com/en/stable/users/install/ddev-installation/) in DDEV's documentation. It covers both programs. We used DDEV 1.25.6.

#### On Windows

On Windows, DDEV works best inside **WSL2**, the Windows Subsystem for Linux: a real Linux system that runs inside Windows. DDEV has an installer that sets most of it up:

1. Open PowerShell and install WSL2, followed by Ubuntu, a common Linux system. DDEV's guide suggests naming it `DDEV`:

   ```powershell
   wsl --install --no-distribution
   wsl --install Ubuntu-26.04 --name DDEV
   ```

   Windows may ask you to restart after the first command. The second one asks you to choose a username and a password for Linux.

2. Download DDEV's Windows installer from the [installation guide](https://docs.ddev.com/en/stable/users/install/ddev-installation/), run it, and choose **Docker CE inside WSL2**, the one DDEV recommends.

From then on, you work in the **Ubuntu terminal**, not in PowerShell, and every command in this book works there as it's written. Two things will save you trouble:

- **Keep your projects inside Linux**, in a folder such as `~/projects`, and not under `/mnt/c/`, which is your Windows drive seen from Linux. Reading files across that border is slow, and Drupal has a lot of files.
- **Open the project from your editor through WSL.** VS Code has an extension for it, called **WSL**: run `code .` in the project's folder in the Ubuntu terminal. PhpStorm can open the folder under `\\wsl$`.

> We work on macOS, and we haven't been able to test the Windows steps ourselves. If something here doesn't match what you see, trust DDEV's guide, and please tell us, so we can correct it for the next reader.

### The codebase

Open a terminal, go to the folder where you keep your projects, and make one for the gear library:

```bash
mkdir gear-library
cd gear-library
ddev config --project-type=drupal12 --docroot=web --php-version=8.5
ddev start
```

`ddev config` writes the project's settings to a folder called `.ddev`: a Drupal 12 site on PHP 8.5, with the files that the web server may show in a folder called `web`. `ddev start` starts the containers and prints the site's address, `https://gear-library.ddev.site`. If another program on your computer uses the normal ports, DDEV picks others, and the address ends with a number, such as `:8443`. Use the address that DDEV prints.

Next, Drupal itself:

```bash
ddev composer create-project "drupal/recommended-project:^12"
ddev composer require drush/drush "chi-teck/drupal-code-generator:^4@dev"
```

**Composer** is PHP's package manager. It does for PHP what NuGet does for C#, Maven for Java and pip for Python: it reads a list of the packages that a project needs, in `composer.json`, works out which versions fit together, and downloads them. Those exact versions are written to `composer.lock`, so everybody on the project gets the same ones. DDEV has Composer inside its container, and that's why we write `ddev composer`.

The first command downloads Drupal, set up as the Drupal project recommends. The second adds **Drush**, a set of commands for working with a Drupal site from the terminal. Drush needs the other package, a code generator, and on Drupal 12 only its development version fits. That's what `@dev` allows, for this one package. If you leave it out, Composer stops with a long error.

#### Drush, or `dr`?

You run Drush's commands with a tool called `dr`:

```bash
ddev dr list
```

That lists everything it can do, and it's a long list. For some twenty years the command was `drush`, and nearly every tutorial still says so. Drupal 11.4 got a command-line tool of its own, `dr`, and since version 15 Drush adds its commands to that one. So when you read `drush cache:rebuild` somewhere, write `ddev dr cache:rebuild`. Most commands have kept their names.

### Settings for every computer

Before we install Drupal, let's sort out its settings. Drupal reads them from a PHP file, `web/sites/default/settings.php`: where the database is, where files go, which addresses the site answers to. `ddev start` has already made one for us. It works, but it's hundreds of lines long, and nearly all of them are comments.

A real project runs in more than one place. There's your computer, and your colleague's. There may be a **staging** server, where changes are tried out, and in the end there's the **production** server, the live site. They share most settings, but each has its own database password, and a password must never end up in git. So we split the settings by where they belong:

| File | What's in it | In git? |
|---|---|---|
| `settings.php` | What every copy of the site shares. At the end, it loads one of the others. | Yes |
| `settings.local.php` | Settings for developing: show every error, and so on. | Yes, so the whole team has the same |
| `settings.ddev.php` | DDEV's database, written by DDEV. | No |
| `settings.staging.php`, `settings.production.php` | A server's database password and other secrets. Made on the server, and they stay there. | Never |

It's the same setup as in the other books in this series. Replace everything in `web/sites/default/settings.php` with this. (If your editor says that the file is read-only, run `chmod u+w web/sites/default web/sites/default/settings.php` first.)

`code/start/web/sites/default/settings.php` ([source](../code/start/web/sites/default/settings.php))

```php
<?php

/**
 * @file
 * The gear library: the settings every copy of the site shares.
 *
 * This file is in git, so it never holds a secret: no database password, no
 * hash salt, no API key. Those are in the settings file of each environment,
 * which the end of this file picks:
 *
 * - on DDEV: settings.ddev.php (DDEV writes it: the database and the hash
 *   salt), then settings.local.php (our development settings, in git);
 * - on a staging server (STAGING_SERVER=true): settings.staging.php;
 * - anywhere else, the live site: settings.production.php.
 *
 * settings.staging.php and settings.production.php are made on their servers,
 * when the site goes live, and never go in git.
 */

// The site's configuration, outside the web root.
$settings['config_sync_directory'] = $app_root . '/../config/sync';

// Private files, outside the web root.
$settings['file_private_path'] = $app_root . '/../private';

// update.php only for an administrator who's logged in.
$settings['update_free_access'] = FALSE;

$settings['container_yamls'][] = $app_root . '/' . $site_path . '/services.yml';

$settings['file_scan_ignore_directories'] = [
  'node_modules',
  'bower_components',
];

$settings['entity_update_batch_size'] = 50;
$settings['entity_update_backup'] = TRUE;
$settings['state_cache'] = TRUE;

if (getenv('IS_DDEV_PROJECT') == 'true') {
  $environment_files = ['settings.ddev.php', 'settings.local.php'];
}
elseif (getenv('STAGING_SERVER') == 'true') {
  $environment_files = ['settings.staging.php'];
}
else {
  $environment_files = ['settings.production.php'];
}
foreach ($environment_files as $environment_file) {
  if (file_exists($app_root . '/' . $site_path . '/' . $environment_file)) {
    require $app_root . '/' . $site_path . '/' . $environment_file;
  }
}
```

Let's go through the parts that matter to us:

- **`config_sync_directory`** is where Drupal puts the site's **configuration** when we export it: everything that has been set up in the browser, as text files. We come back to it in a moment, because it's one of the best things about Drupal. `$app_root` is the path of the `web` folder, so `/../config/sync` is a folder *next to* `web`, where nobody can reach it from the internet.
- **`file_private_path`** is for uploaded files that not everybody may see. It's outside `web` for the same reason.
- **The end of the file** works out where it's running. DDEV sets a variable called `IS_DDEV_PROJECT`, so on your computer Drupal loads DDEV's settings and then ours. Ours come last, so they win. A staging server sets `STAGING_SERVER`. Anything else is the live site. We want it that way round: if something is missing, the site should behave like the live one, and not show its errors to the whole world.
- **`file_exists()`** comes before every `require`. `require` loads a PHP file, and stops everything if the file isn't there. So we look first: a file that's missing is skipped, and nothing breaks. If a site ever shows you Drupal's installer when it's installed already, check this first. The file with the database's address is probably missing.

Then make a new file next to it, `web/sites/default/settings.local.php`:

`code/start/web/sites/default/settings.local.php` ([source](../code/start/web/sites/default/settings.local.php))

```php
<?php

/**
 * @file
 * The gear library: development settings, for DDEV on your own computer.
 *
 * settings.php includes this file after DDEV's settings.ddev.php, only on
 * DDEV. It's in git, like settings.php, and like it, it holds no secrets.
 * Nothing here changes the site's configuration: these are overrides, so a
 * configuration export stays the same on every computer.
 */

// Show every error and warning on the page, with a backtrace.
$config['system.logging']['error_level'] = 'verbose';

// Send CSS and JavaScript as separate files, so the browser's developer tools
// show where each rule and function comes from.
$config['system.performance']['css']['preprocess'] = FALSE;
$config['system.performance']['js']['preprocess'] = FALSE;

// Drupal's development services (web/sites/development.services.yml).
$settings['container_yamls'][] = $app_root . '/sites/development.services.yml';

// Drupal's caches. They stay on: a module has to work with them, and a
// mistake in its cache information only shows when they're on. To switch
// them off while you work on a template, remove the // in front of these
// three lines; put it back before you test the module.
// $settings['cache']['bins']['render'] = 'cache.backend.null';
// $settings['cache']['bins']['dynamic_page_cache'] = 'cache.backend.null';
// $settings['cache']['bins']['page'] = 'cache.backend.null';

// Modules we only use while developing. They stay out of the exported
// configuration, so an import never installs them on another copy of the site.
$settings['config_exclude_modules'] = ['devel'];

// The addresses this site answers to: DDEV's.
$settings['trusted_host_patterns'] = [
  '^.+\.ddev\.site$',
];
```

- **Errors** are shown on the page, with every detail. Without this, Drupal only says that the website encountered an unexpected error. That's right for visitors, and no help at all to us.
- **CSS and JavaScript** are sent as separate files, as we wrote them, instead of bundled together.
- **The caches** stay on. Many developers turn them off while they work, and it's tempting, because then every change shows right away. But a module that only works without caching doesn't work. We'd rather find that out now than on the live site. Chapter 14 is all about it.
- **`config_exclude_modules`** keeps a module that we only use for development out of the exported configuration. More about that one, Devel, later in the chapter.
- **`trusted_host_patterns`** lists the addresses that the site answers to. Drupal refuses the others, which stops an attack where somebody gets your site to send out links to theirs.

Finally, make the two folders that `settings.php` points at:

```bash
mkdir -p config/sync private
```

> **Coming from C#, Java or Python?** `settings.php` does the job of `appsettings.json`, `application.properties` or Django's `settings.py`. Like Django's, it's a program and not a data file, so it can make decisions, as ours does at the end. The **configuration** is something else: it's what people set up in Drupal's pages, and it's kept in the database.

### Installing Drupal

Now open the site:

```bash
ddev launch
```

Drupal sees an empty database, and the browser opens its installer.

![Drupal 12's installer, step 1 of 5: Choose language, with English selected and a button that says Save and continue](images/01-install-language.png)
*Figure 1.1: The installer's first step*

1. **Choose language**: keep **English**, and click **Save and continue**.
2. The next three steps go by on their own, because DDEV has told Drupal where the database is. You'll see a progress bar while Drupal installs its modules.
3. On **Configure site** (Figure 1.2), fill in:
   - **Site name**: `The Gear Library`.
   - **Site email address**: `desk@gear-library.example`. Addresses that end in `.example` can never belong to anybody, so we can't send email to a stranger by accident.
   - **Username** and **Password**: `admin` and `12345`. Drupal says that the password is weak, and Drupal is right. It's fine on a site that only runs on your own computer, and nowhere else.
   - **Email address**: `admin@gear-library.example`.
   - **Default time zone**: your own. Ours is Reykjavik.
4. Click **Save and continue**.

![The Configure site step, filled in: the site name The Gear Library, the email desk@gear-library.example, the username admin with a weak password, the time zone Reykjavik, and update notifications turned on](images/01-install-configure.png)
*Figure 1.2: The site's name, and its first user*

You're logged in, and Drupal shows its welcome page (Figure 1.3). The menu on the left is where a site is managed. Have a look around: **Structure** has the content types, blocks, taxonomy and views, **Extend** has the modules, **Configuration** has the settings, and **Reports** tells you how the site is doing.

![Drupal's welcome page, with the administration menu on the left: Create, Blocks, Content, Files, Welcome, Structure, Appearance, Extend, Configuration, People, Reports and Announcements. A warning says that write permissions on sites/default should be removed](images/01-welcome.png)
*Figure 1.3: A new Drupal 12 site*

The warning at the top says that the web server can change `settings.php`. On a live site you should do something about that. On your own computer, you can leave it.

> **On Drupal 11:** use `--project-type=drupal11` and `"drupal/recommended-project:^11"` in the commands above. The installer has one step more, **Choose profile**: take **Standard**, which is what Drupal 12 installs without asking.

### Into git

From now on we keep the project in **git**, so that we can see every change and go back when something breaks. If you haven't used git before, the [first three chapters of *Pro Git*](https://git-scm.com/book/en/v2), which is free, are well worth an afternoon.

Not everything belongs in there. Composer can download Drupal again at any time, uploaded files are content, and secrets have to stay out. Save this as `.gitignore` in the project's folder, next to `composer.json`:

`code/start/.gitignore` ([source](../code/start/.gitignore))

```
# The gear library: what stays out of git.

# Code that Composer installs (composer install brings it back).
/vendor/
/web/core/
/web/modules/contrib/
/web/themes/contrib/
/web/profiles/contrib/
/web/libraries/
/recipes/

# Files that Drupal's Composer scaffold writes.
/web/*.php
/web/*.txt
/web/.htaccess
/web/.ht.router.php
/web/example.gitignore
/web/web.config
/web/README.md
/web/.eslintrc.json
/web/.eslintignore
/web/.csslintrc
/web/modules/README.txt
/web/profiles/README.txt
/web/themes/README.txt
/web/sites/README.txt
/web/sites/*.php
/web/sites/*.yml
/web/sites/default/default.*

# Uploaded files, private files, and the settings that hold secrets.
# settings.php and settings.local.php are in git: they never hold a secret.
/web/sites/*/files/
/web/sites/*/settings.production.php
/web/sites/*/settings.staging.php
/web/sites/*/settings.ddev.php
/web/sites/simpletest/
/private/

# DDEV's local files, and database dumps.
.ddev/.global_commands/
.ddev/db_snapshots/
*.sql
*.sql.gz

# Editors and operating systems.
/.idea/
/.vscode/
.DS_Store
Thumbs.db
```

Then export the configuration, and make the first commit:

```bash
ddev dr config:export -y
git init
git add .
git status
git commit -m "A new Drupal site for the gear library"
```

Look at what `git status` lists before you commit. You should see `composer.json` and `composer.lock`, DDEV's settings, our two settings files, and more than a hundred files in `config/sync`. You should *not* see `web/core`, `vendor` or `settings.ddev.php`.

What are those hundred files? They're the site's configuration, one small text file for each thing: the site's name, each role, each view. This is how a change that you make in the browser gets to your colleagues and to the live site. You export it and commit it, and they import it. Nobody has to remember which boxes to tick. When our modules have settings of their own, in Chapter 6, they'll be files here too.

> **Try it:** Go to **Configuration** > **Basic site settings**, and give the site a slogan, such as "Borrow it and bring it back". Then ask Drupal what has changed:
>
> ```bash
> ddev dr config:status
> ```
>
> ```text
> +-------------+-----------+
> | Name        | State     |
> +-------------+-----------+
> | system.site | Different |
> +-------------+-----------+
> ```
>
> Export it with `ddev dr config:export -y`, and look at `git diff`. One line has changed:
>
> ```diff
> -slogan: ''
> +slogan: 'Borrow it and bring it back'
> ```

## From request to response

We have a site. What does it do when somebody opens a page? If you know that, you know where your own code fits in, so let's follow one request all the way through Drupal. A visitor opens `/user/login`, the login page.

### The short version

Four things happen, always in this order:

1. **Find the route.** A **route** connects an address to the code that answers it. Drupal looks up `/user/login` in its list, and finds the route called `user.login`. If there's no route for an address, the visitor gets *Page not found*, error 404.
2. **Check access.** Every route says who may use it. The login page is for people who aren't logged in. If you may not see a page, you get *Access denied*, error 403.
3. **Run the controller.** The route names a **controller**: the PHP code that builds the content of the page. Here, it's the login form. Most of your own code goes here, or is called from here.
4. **Make the page.** The controller only builds the part in the middle. The **theme** puts it on a full page, with the blocks around it, and turns everything into HTML.

![The four stages in a row. The browser asks for /user/login. Stage 1, find the route: user.login. Stage 2, check access: only when not logged in. Stage 3, run the controller, marked as where most of your code goes: here, the login form. Stage 4, make the page: the theme adds the blocks and regions, and renders it as HTML. The page goes back to the browser. A page in the page cache is sent back before stage 1, stage 1 can end in 404 Page not found, and stage 2 in 403 Access denied](images/01-request-stages.png)
*Figure 1.4: From request to response, the short version*

There's one shortcut. If the visitor isn't logged in, and somebody else has asked for the same page before, Drupal has a finished copy in its **page cache**. It sends that copy, and none of the four things happen. That's why Drupal is so fast for visitors who aren't logged in.

> **Try it:** You can see each of these on your own site.
>
> **The route.** Ask which route belongs to an address:
>
> ```bash
> ddev dr route --path=/user/login
> ```
>
> ```text
> name: user.login
> path: /user/login
> defaults:
>   _form: Drupal\user\Form\UserLoginForm
>   _title: 'Log in'
> requirements:
>   _user_is_logged_in: 'FALSE'
> options:
>   _maintenance_access: true
>   _access_checks:
>     - access_check.user.login_status
> ```
>
> `_form` names the class that builds the page, and `requirements` is the access rule. In Chapter 3, you write one of these yourself.
>
> **The errors.** Open a private window, where you aren't logged in. Go to `/does-not-exist`, and then to `/admin/content`. The first has no route. The second has one, but it isn't for you.
>
> **The shortcut.** Ask for the login page twice, and look at one of the headers that come with it:
>
> ```bash
> ddev dr cache:rebuild
> curl -skI https://gear-library.ddev.site/user/login | grep -i x-drupal-cache:
> curl -skI https://gear-library.ddev.site/user/login | grep -i x-drupal-cache:
> ```
>
> ```text
> x-drupal-cache: MISS
> x-drupal-cache: HIT
> ```
>
> `MISS` means that Drupal built the page, and `HIT` that it came from the cache. Use your own site's address, with the number at the end if DDEV gave you one.

### The details

This part puts names on what we've just seen, and they're the names you'll find in Drupal's code and documentation. Read it once now, and don't worry if half of it doesn't stick. It makes much more sense after Chapter 3, so come back to it then.

We follow another address this time, `/node/123`, which shows one piece of content.

1. The browser asks the web server for `/node/123`.
2. There's no file with that name, so the web server hands the request to `index.php`. Every page in Drupal goes through this one small file, the **front controller**.
3. `index.php` starts Drupal's **kernel**. The request is turned into a **Request** object, which holds the address, the headers, the cookies and everything else that the browser sent.
4. The request passes through the **middleware**: layers of code that each see it on the way in, and can answer it on the spot. The page cache is one of them, and that's how the shortcut works.
5. Symfony's **HttpKernel** takes over. It sends out **events**, one after another, and much of Drupal's work is done by code that listens to them.
6. On the first event, `kernel.request`, the **router** finds the route, `entity.node.canonical`, whose path is `/node/{node}`. It sees `{node}` in the path, and loads node 123 for us. No such node gives a 404. Then it checks access, and that can give a 403.
7. On `kernel.controller`, Symfony has found the controller, and works out which arguments to give it. Here, it's the node that was loaded.
8. The controller runs. It can return a finished **Response**, but most controllers return a **render array**: a description of the content in a PHP array, which isn't HTML yet.
9. On `kernel.view`, Drupal turns the render array into a page. It adds the blocks, and the theme's templates make HTML of it all.
10. On `kernel.response`, other code can make the last changes, such as adding a header. Then the page is sent.
11. On `kernel.terminate`, the visitor already has the page, and Drupal can do work that nobody should have to wait for, such as scheduled tasks.

![The eleven steps on one line: browser, web server, index.php, middleware, and then Symfony's HttpKernel with kernel.request, kernel.controller, the controller, kernel.view, kernel.response and kernel.terminate. The page goes back to the browser after step 10. A cached page leaves at the middleware, and a 404 or 403 at kernel.request. Steps 6, 8, 9 and 10 are marked as where modules usually come in](images/01-request-to-response.png)
*Figure 1.5: The same request, step by step*

The four parts of the short version are all there: finding the route and checking access are step 6, the controller is steps 7 and 8, and making the page is step 9. Most of what we write in this book is in step 8, or is used from there.

> **Coming from C#, Java or Python?** The steps will look familiar if you know ASP.NET Core, Spring or Django: routing, middleware and controllers do the same jobs there. The big difference is what happens *between* requests. Your C# or Java program starts once, and stays in memory. PHP starts from nothing for every request, and forgets everything afterwards. An object that you keep in a static variable is gone when the page has been sent. What has to last goes in the database or the cache. The next chapter has more about this.

## Four ways in

A module is a guest in somebody else's house, so it has to know which doors are open. Drupal has four, and yes, it's confusing that there are so many. Let's look at each one, and then at how to choose.

**Hooks** are the oldest. At certain points, Drupal stops and asks every module: "I'm about to do this. Does anybody want to take part?" It's about to show a form, for example, or it has just saved some content. A module answers by having a method with the attribute `#[Hook]`, and Drupal finds it and calls it. There are hundreds of hooks.

**Events** do nearly the same job, but they come from Symfony. Code sends out an event, and every **subscriber** that listens for it is called. You've just seen some: `kernel.request` and its friends. If you know events from C#, or listeners from Java, this is the same idea.

**Plugins** are for things that come in many kinds. A block is a plugin. So is a field type, and so is each filter in Views. To give Drupal a new kind of block, you write one class and mark it with the attribute `#[Block]`. Drupal finds it, and it appears in the list with the others. The code that places blocks doesn't know where yours came from, and doesn't care.

> **Drupalism:** A Drupal **plugin** isn't a WordPress plugin. What WordPress calls a plugin, Drupal calls a module. A plugin in Drupal is much smaller: one class, that does one job of a certain kind.

**Services** are objects that do a job for others: send email, read configuration, talk to the database. Drupal makes them when they're needed, and gives your class the ones it asks for. That's **dependency injection**, and if you've used Spring or ASP.NET Core you know it already. If you haven't, don't worry, we take it slowly in Chapter 3. Your own logic goes in services too. And you can replace one of Drupal's services with yours, which is a powerful door, and one to use with care.

### Which one do I use?

It's a fair question, and experienced Drupal developers ask it too. Part of the answer is history. Hooks were there from the beginning, the other three came with Drupal 8, and nobody took the hooks away.

The good news is that you rarely have to choose. The thing you want to change has usually decided for you:

| You want to | Use | For example, in the gear library |
|---|---|---|
| Take part when Drupal does something, and there's a hook for it | A hook | Add a field to a form that another module made |
| Take part in handling a request, or react to something that's sent out as an event | An event subscriber | Write a line in a log when somebody borrows something |
| Add one more of something that comes in many kinds | A plugin | A block that shows when a loan is due |
| Write logic that several parts of your module use | A service | Work out the return date |

So the question to ask is "how does this part of Drupal let me in?" You find the answer in its documentation, or in the code of a module that does something similar. Reading other people's modules isn't cheating. It's how most of us learned this.

### Where we meet the rest

Drupal has more parts than one request shows. This is where the book comes to each of them:

| Part | What it does | Chapter |
|---|---|---|
| Forms | Show, check and handle forms | 4 |
| Blocks and the theme system | Pieces of a page, and the templates behind them | 5 |
| Configuration | Settings that can be exported, as we did above | 6 |
| Entities and fields | Content, users, files, and our own loans | 7 and 8 |
| The HTTP client | Ask other services for data | 10 |
| Access control | Who may see and do what | 12 |
| Caching | Remember finished work, and know when to throw it away | 14 |
| Database API | Write our own queries when we need to | 17 |
| Queues and cron | Work that's done later, or on a schedule | 19 |
| Views | Lists that site builders make themselves | 20 |

## Good habits from the first day

Drupal has **coding standards**: agreed rules for how code is laid out, named and documented. When thousands of people read each other's code, that matters more than anybody's taste. And there are tools that find mistakes before you've even opened the browser. We set them up now, before there's any code to check, because it's much nicer to start clean than to clean up three hundred warnings later.

Add Drupal's own package of developer tools:

```bash
ddev composer require --dev drupal/core-dev
```

`ddev exec`, which you'll see below, runs any command inside the container. `--dev` says that we only need it while developing, so it can be left out on the live site. If Composer asks whether you trust a plugin called `tbachert/spi`, answer `n`: it's for Drupal's own performance tests, and we don't need it.

We use two of the tools in the package.

**PHP_CodeSniffer** checks the code against the coding standards. Save its settings as `phpcs.xml.dist`, in the project's folder:

`code/start/phpcs.xml.dist` ([source](../code/start/phpcs.xml.dist))

```
<?xml version="1.0"?>
<ruleset name="gear_library">
  <description>Drupal's coding standards, for the gear library's own modules.</description>
  <file>web/modules/custom</file>
  <arg name="extensions" value="php,module,inc,install,theme,yml"/>
  <rule ref="Drupal"/>
  <rule ref="DrupalPractice"/>
</ruleset>
```

It checks our own modules, and nothing else, against two sets of rules: `Drupal`, the coding standards, and `DrupalPractice`, which looks for common mistakes.

**PHPStan** reads the code without running it, and finds places where it can't work: a method that doesn't exist, or a text where there should be a number. If you come from C# or Java, your compiler does this for you. PHP has no compiler that stops you, so we bring our own. Save this as `phpstan.neon`:

`code/start/phpstan.neon` ([source](../code/start/phpstan.neon))

```
parameters:
  level: 5
  paths:
    - web/modules/custom
```

The **level** says how strict it is, from 0 to 10. Level 5 also checks that we give methods the right kind of arguments. It catches real mistakes without drowning us in details.

Both tools look in the folder where our modules will be, so make it, and then run them:

```bash
mkdir -p web/modules/custom
ddev exec vendor/bin/phpcs
ddev exec vendor/bin/phpstan analyse
```

Both complain. PHP_CodeSniffer says `No files were checked`, and PHPStan says `No files found to analyse`. They're right, we haven't written anything yet! Both errors go away with our first module.

To show you what they're good for, here's what they said about a small class that we got wrong on purpose. PHP_CodeSniffer first:

```text
FILE: /var/www/html/web/modules/custom/bad/src/Bad.php
------------------------------------------------------------------------
FOUND 1 ERROR AFFECTING 1 LINE
------------------------------------------------------------------------
 14 | ERROR | [x] Line indented incorrectly; expected 4 spaces, found 6
```

The `[x]` means that it can be fixed for you, with `ddev exec vendor/bin/phpcbf`. PHPStan found the more serious problem:

```text
Method Drupal\bad\Bad::days() should return int but returns string.
```

That one would have failed in front of a visitor. Run both tools before every commit. It takes a few seconds, and after a while it feels strange not to.

The package also has **PHPUnit**, which runs automated tests. We meet it later in Part 1, together with our first test, when there's something to test.

Now commit what we have:

```bash
git add .
git commit -m "Check the code with PHP_CodeSniffer and PHPStan"
```

## Setting up your editor

You can write Drupal code in any editor, but one that understands PHP makes a big difference. It completes the names of classes and methods, takes you to their code with a click, and warns you while you type. Most Drupal developers use one of two: **PhpStorm**, which is made for PHP, and **Visual Studio Code**, or VS Code, a free editor that learns PHP from extensions. Use the one you like. We give instructions for both, all through the book.

We also set up a **debugger**. It stops your code at any line, shows you what's in every variable, and lets you go on one line at a time. PHP's debugger is **Xdebug**, and DDEV comes with it, turned off, because it makes PHP slower. You may be used to one click on a green button in Visual Studio or IntelliJ. Here it takes a little more setup, because your editor runs on your computer and PHP runs in a container. Once it works, you'll use it every day, and it's also the best way there is to learn how Drupal works.

### PhpStorm

1. **Open the project's folder**, the one with `composer.json` in it, and not the `web` folder inside it.
2. **Connect it to DDEV.** Go to **Settings** > **Plugins** > **Marketplace**, and install **DDEV Integration**. It sets PhpStorm up to use the PHP inside the container, so the editor and the site agree on the version.
3. **Turn on Drupal support.** Go to **Settings** > **PHP** > **Frameworks**, open **Drupal**, and choose **Enable Drupal integration**. The installation path is the project's `web` folder. PhpStorm often offers to do this by itself when it recognizes Drupal.
4. **Use Drupal's code style.** Go to **Settings** > **Editor** > **Code Style** > **PHP**, click **Set from...**, and choose **Drupal**.
5. **Show the code checks while you type.** Go to **Settings** > **PHP** > **Quality Tools**. For both **PHP_CodeSniffer** and **PHPStan**, choose the configuration that's named after your DDEV project, turn the tool on, and point it at our file: `phpcs.xml.dist` as a **Custom** coding standard for the first, and `phpstan.neon` for the second. If a path is empty, remember that the tools run inside the container, where the project's folder is called `/var/www/html`. So PHP_CodeSniffer is `/var/www/html/vendor/bin/phpcs`, and PHPStan is `/var/www/html/vendor/bin/phpstan`.

Now the debugger:

1. Turn Xdebug on, in the terminal: `ddev xdebug on`.
2. Click the bug in PhpStorm's toolbar, **Start Listening for PHP Debug Connections**. It gets green waves when it's listening (Figure 1.6).
3. Open `web/index.php`, and click in the margin next to the line that starts with `return new DrupalKernel`. A red dot appears: a **breakpoint**.
4. Load a page of the site in your browser. The browser waits, and PhpStorm stops on the line and shows you the variables.
5. Press the green arrow to let the page finish. When you're done for the day, run `ddev xdebug off`.

![PhpStorm's debug button twice: a bug with a red cross when it isn't listening, and a bug with green waves when it is](images/01-phpstorm-debug-listening.png)
*Figure 1.6: Not listening, and listening*

### Visual Studio Code

1. **Open the project's folder**, the one with `composer.json` in it. On Windows, open it through WSL, as described earlier.
2. **Install these extensions**, in the **Extensions** view:

   | Extension | What it's for |
   |---|---|
   | **PHP Intelephense** | Understands PHP: completes names, and finds classes |
   | **PHP Debug**, by Xdebug | The debugger |
   | **PHP Sniffer & Beautifier** | Shows what PHP_CodeSniffer finds while you type |
   | **PHPStan**, by SanderRonde | The same for PHPStan |

3. **Tell VS Code about Drupal's file names.** Some of Drupal's files contain PHP without ending in `.php`. Make a folder called `.vscode` in the project's folder, and in it a file called `settings.json`:

`.vscode/settings.json` ([source](../code/chapter01/snippets/vscode/settings.json))

```json
{
    "files.associations": {
        "*.module": "php",
        "*.install": "php",
        "*.theme": "php",
        "*.inc": "php",
        "*.profile": "php"
    }
}
```

4. **Tell it how to debug.** In the same folder, make `launch.json`:

`.vscode/launch.json` ([source](../code/chapter01/snippets/vscode/launch.json))

```json
{
    "version": "0.2.0",
    "configurations": [
        {
            "name": "Listen for Xdebug",
            "type": "php",
            "request": "launch",
            "hostname": "0.0.0.0",
            "port": 9003,
            "pathMappings": {
                "/var/www/html": "${workspaceFolder}"
            },
            "preLaunchTask": "DDEV: Enable Xdebug",
            "postDebugTask": "DDEV: Disable Xdebug"
        }
    ]
}
```

   The line to understand is `pathMappings`. Inside the container, the project is in `/var/www/html`. On your computer, it's the folder you opened. Without this line, the debugger says "I've stopped in `/var/www/html/web/index.php`", and VS Code has no idea which file that is.

5. **Turn Xdebug on and off automatically.** `launch.json` mentions two tasks. They go in `tasks.json`, in the same folder:

`.vscode/tasks.json` ([source](../code/chapter01/snippets/vscode/tasks.json))

```json
{
    "version": "2.0.0",
    "tasks": [
        {
            "label": "DDEV: Enable Xdebug",
            "type": "shell",
            "command": "ddev xdebug on"
        },
        {
            "label": "DDEV: Disable Xdebug",
            "type": "shell",
            "command": "ddev xdebug off"
        }
    ]
}
```

To use the debugger:

1. Open `web/index.php`, and click to the left of the line that starts with `return new DrupalKernel`. A red dot appears: a **breakpoint**.
2. Open the **Run and Debug** view, choose **Listen for Xdebug**, and click the green arrow. The bar at the bottom changes color while VS Code is listening.
3. Load a page of the site in your browser. The browser waits, and VS Code stops on the line and shows you the variables.
4. Click **Continue** to let the page finish. The red square stops listening, and turns Xdebug off.

The two extensions for the code checks run on your own computer and not in the container, so they need PHP there too. If you'd rather not install it, leave them out, and run the checks in the terminal as we did above. They find exactly the same things.

Our `.gitignore` leaves out `.vscode` and PhpStorm's `.idea`, because how you set up your editor is your own business.

### When the debugger doesn't stop

It often doesn't work on the first try, and it's nearly always one of these:

1. **Is Xdebug on?** `ddev xdebug status` tells you. It's turned off every time the project restarts.
2. **Is the editor listening?** Look for the green waves in PhpStorm, or the colored bar in VS Code.
3. **Is the path mapping right?** The project's folder has to match `/var/www/html`. In PhpStorm, it's under **Settings** > **PHP** > **Servers**.
4. **Does your line run at all?** Put a breakpoint in `web/index.php`, as we did above. If the debugger stops there, the setup works, and the problem is that your own code is never reached. A common reason is the page cache: it has answered before your code got its turn. Log in and try again, because the page cache is only for visitors who aren't logged in.
5. **Ask DDEV.** `ddev utility xdebug-diagnose` checks the whole setup, and tells you what's wrong. A firewall that blocks port 9003 is a common one, especially on Windows.

## Looking inside

Two more tools help us to see what Drupal is doing.

### The database, with phpMyAdmin

Drupal keeps nearly everything in its database: content, users, configuration, and the caches. We almost never touch it directly, because Drupal has better ways. But it's worth looking inside, both to take some of the mystery away and to check what was really saved.

**phpMyAdmin** is a web page for looking at a database. DDEV can add it to the project:

```bash
ddev add-on get ddev/ddev-phpmyadmin
ddev restart
ddev phpmyadmin
```

Click the database called `db` on the left, and you see all of Drupal's tables (Figure 1.7).

![phpMyAdmin with the database db open: a list of Drupal's tables, from batch and block_content to the cache tables, config and file_managed. Each has links to browse it, see its structure, search, insert, empty and drop, and shows the number of rows](images/01-phpmyadmin.png)
*Figure 1.7: Drupal's tables*

Three to look at:

- **`users_field_data`** has the users. Your `admin` is number 1. There's also a user number 0, without a name: that's every visitor who isn't logged in. Drupal calls it the **anonymous user**.
- **`config`** has the configuration, the same things that we exported to files.
- The tables that start with **`cache_`** are the caches. Run `ddev dr cache:rebuild`, and watch them empty and fill up again.

**Look, but don't touch.** You can change any row here, but Drupal won't know that you did. It may go on showing the old value from its cache, and one thing is often stored in several tables. Change things on the site, or in code. And stay away from the links called **Empty** and **Drop**. They do what they say.

### Devel

**Devel** is a contributed module with tools for developers: it shows what's in a variable, and it can fill a site with made-up content to test with. Let's add it, and see how any contributed module is installed:

```bash
ddev composer require --dev "drupal/devel:^5.6@RC"
ddev dr pm:install devel
```

The first command downloads the module, and the second turns it on, as the **Extend** page would. `@RC` allows a **release candidate**, a version that's nearly finished. At the moment, it's the only Devel that works on Drupal 12.

Devel must never run on a live site, because it shows far too much. That's why `settings.local.php` has the line with `config_exclude_modules`. Without it, the next export would say that Devel is installed, and the live site would obediently install it too. You can check that it works: export the configuration with `ddev dr config:export -y`, and `git status` shows no changes in `config/sync`.

## When you need help

You'll get stuck. We all do, every week. These are the places we go first:

- **The log.** Drupal writes down what goes wrong. Read it under **Reports** > **Recent log messages**, or with `ddev dr watchdog:show`. ("Watchdog" is what the log was called long ago, and the name has stuck.)
- **The code.** All of Drupal is in `web/core`. When you wonder how something is done, find a place where Drupal does it, and read that. It's always right about your version, which is more than you can say for the internet.
- **[api.drupal.org](https://api.drupal.org)** has the documentation of every class, function and hook.
- **[The change records](https://www.drupal.org/list-changes/drupal)** say what has changed between versions, with the old code and the new code next to each other. They're the best cure for an old tutorial.
- **People.** The Drupal community is friendly, and most of it is on [Drupal Slack](https://www.drupal.org/community/contributor-guide/reference-information/talk/tools/slack). Say what you tried and what happened, and somebody will usually help you.

> **What about AI assistants?** You'll use one, and so do we. They can explain an error message, show you around code you don't know, and save you typing. But let's be honest about two things.
>
> First, they've learned from the same internet as we described above, where most of the Drupal code is old. They'll give you code for Drupal 8 with full confidence, or call a method that has never existed.
>
> Second, and more important: if you ask an AI to do the work for you, you have no clue what it's doing. Sometimes it does strange things that you never asked for and don't want. It may change files that had nothing to do with the question, leave out an access check, or make an error message disappear without fixing the error. If you can't read the code, you won't notice. Your visitors will.
>
> So write the code in this book yourself, at least the first time. Once you understand what good code looks like, an assistant is a helpful colleague. Until then, it's a stranger with the keys to your house. Whatever it gives you, read every line, run the checks, and don't commit anything that you can't explain to somebody else.

## Summary

You now have a Drupal 12 site on your own computer, for the gear library. Its settings are split so that no secret ends up in git, its configuration is exported to files, and both are committed. Two tools are ready to check your code, your editor understands Drupal, and your debugger can stop it in the middle of a page.

You also have a map. A request finds a route, its access is checked, a controller builds the content, and the theme makes the page. Modules take part through hooks, events, plugins and services, and the part of Drupal that you want to change usually tells you which one to use.

Nobody expects you to remember all of it. If PHP is new to you, the next chapter, *PHP for Programmers from C#, Java and Python*, comes first. If you know PHP well already, skip it and go straight to Chapter 3, *Your First Module*, where we work out when the tripod is due back.

## Exercises

The answers are in Appendix B.

1. Find the route for `/admin/content`. What is it called, and which permission do you need to see the page?
2. In a private window, visit an address that doesn't exist, and then `/admin/content`. Then find both visits in Drupal's log. What does the log say about the second one that the visitor wasn't told?
3. Add a role called *Librarian* in the browser, under **People** > **Roles**. Without exporting anything, find out which configuration is new. Then export it, and commit it. Which file holds the role?
4. Clear the caches, put a breakpoint on the first line inside the method `buildForm()` in `web/core/modules/user/src/Form/UserLoginForm.php`, and open `/user/login` in a private window. Read the call stack from the top: which class asked for the form, and where does the stack begin? Then let the page finish, and load it again. What happens, and why? (challenge)
5. `kernel.terminate` is for work that nobody should have to wait for. Find the classes in Drupal core that subscribe to it, and work out what two of them do. (challenge)

## Want to know more?

- [DDEV's documentation](https://docs.ddev.com/en/stable/), and its page on [step debugging](https://docs.ddev.com/en/stable/users/debugging-profiling/step-debugging/), which covers more editors and the trickier setups.
- [Drupal's coding standards](https://www.drupal.org/docs/develop/standards).
- [PHPStan's rule levels](https://phpstan.org/user-guide/rule-levels): what each level adds.
- [Symfony's HttpKernel component](https://symfony.com/doc/current/components/http_kernel.html): the events in "The details", explained by the people who made them.
- [Drupal support in PhpStorm](https://www.jetbrains.com/help/phpstorm/drupal-support.html), and drupal.org's guide to [setting up VS Code](https://www.drupal.org/docs/develop/development-tools/editors-and-ides/configuring-visual-studio-code).
