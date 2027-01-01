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
