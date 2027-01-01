#!/usr/bin/env python3
"""Screenshot pages of the test site for a chapter.

    tools/screenshots.py 03              # every shot of chapter 03
    tools/screenshots.py 03 page         # the shots tagged "page"

Two kinds of shots:

- SHOTS: single pages, (tag, file name, path, width, height, logged in[,
  a CSS selector to scroll to (or None)[, clicks]]). Put the right step on the
  site first (tools/use-step.sh), then run the tag. Heights are the part of the
  page we keep, so the figures stay readable in print.

- WALKS: a function that goes through the reader's clicks in one browser
  session, taking shots on the way (a form in several steps, for example). A walk
  says what it needs from the site in its docstring.

Clicks can fill in a form: "#edit-name=Tripod" fills the field (or picks the
option in a list), "check:#edit-x" ticks a box, and a click on a submit button
waits for the next page.

Logged-in shots log in through the login form as admin / 12345 (Drush 15 has
no user:login).

Needs Python Playwright: python3 -m pip install -r requirements.txt && python3 -m playwright install chromium
(the author uses Book 1's .venv: ../developing-open-sourced-web-software-with-drupal/.venv/bin/python).
"""
import json
import os
import subprocess
import sys
from pathlib import Path

from playwright.sync_api import sync_playwright

ROOT = Path(__file__).resolve().parent.parent
BASE = Path(os.environ.get("BASE", ROOT.parent))
SITE_DIR = Path(os.environ.get("SITE_DIR", BASE / "gear-library"))
OUT = ROOT / "manuscript" / "images"


def site_url():
    out = subprocess.run(["ddev", "describe", "-j"], cwd=SITE_DIR,
                         capture_output=True, text=True, check=True).stdout
    return json.loads(out)["raw"]["primary_url"]


def ddev(*args):
    subprocess.run(["ddev", *args], cwd=SITE_DIR, check=True)


# One entry for each chapter, such as "03": [("page", "03-return-date", "/borrow-today", 1280, 700, False)].
SHOTS = {}


def shot(page, name, height=None):
    """A screenshot of the window; height makes the window taller first.

    Not full_page: Drupal's admin sidebar and sticky header are drawn for the
    window, and a full-page screenshot cuts them up.
    """
    if height:
        page.set_viewport_size({"width": page.viewport_size["width"], "height": height})
        page.wait_for_timeout(400)
    # Park the mouse in an empty corner: left over a menu, it opens a flyout
    # (the admin sidebar's Configuration menu covered two of Chapter 3's shots).
    size = page.viewport_size
    page.mouse.move(size["width"] - 2, size["height"] - 2)
    page.wait_for_timeout(300)
    page.wait_for_load_state("networkidle")
    page.evaluate("document.fonts.ready")
    page.screenshot(path=str(OUT / f"{name}.png"))
    print(f"manuscript/images/{name}.png")


def submit(page, selector):
    with page.expect_navigation(wait_until="networkidle", timeout=600_000):
        page.locator(selector).first.click()


def log_in(page, url):
    page.goto(url + "/user/login")
    page.fill("#edit-name", "admin")
    page.fill("#edit-pass", "12345")
    submit(page, "#edit-submit")


def use_step(chapter, step):
    subprocess.run([str(ROOT / "tools" / "use-step.sh"), chapter, step], check=True)


def walk_01(browser, url, tag):
    """Chapter 1 as the reader does it: the installer, then phpMyAdmin.

    Needs a site that isn't installed yet, with an empty config/sync: run it
    on a throwaway project made with the chapter's own commands, with SITE_DIR
    set to its folder. It never empties a database.
    """
    context = browser.new_context(ignore_https_errors=True, device_scale_factor=2,
                                  viewport={"width": 1280, "height": 900})
    page = context.new_page()
    page.goto(url + "/core/install.php")
    if not page.locator("#edit-langcode").count():
        sys.exit("This site is installed already: see walk_01's docstring.")
    shot(page, "01-install-language")
    submit(page, "#edit-submit")
    # Drupal 12's installer doesn't ask for a profile: it installs Standard.
    page.wait_for_selector("#edit-site-name", timeout=600_000)
    page.fill("#edit-site-name", "The Gear Library")
    page.fill("#edit-site-mail", "desk@gear-library.example")
    page.fill("#edit-account-name", "admin")
    page.fill("#edit-account-pass-pass1", "12345")
    page.fill("#edit-account-pass-pass2", "12345")
    page.fill("#edit-account-mail", "admin@gear-library.example")
    page.select_option("#edit-date-default-timezone", "Atlantic/Reykjavik")
    page.evaluate("document.activeElement.blur(); window.scrollTo(0, 0)")
    shot(page, "01-install-configure", height=2300)
    page.set_viewport_size({"width": 1280, "height": 900})
    submit(page, "#edit-submit")
    shot(page, "01-welcome")
    page.goto(url + "/does-not-exist")
    shot(page, "01-page-not-found", height=600)
    # phpMyAdmin, from DDEV's add-on, on a port of its own.
    page.set_viewport_size({"width": 1280, "height": 900})
    page.goto(url.rsplit(":", 1)[0] + ":8037/index.php?route=/database/structure&db=db")
    page.wait_for_load_state("networkidle")
    shot(page, "01-phpmyadmin")
    context.close()


def walk_03(browser, url, tag):
    """Chapter 3: the module as it grows, one step after another."""
    context = browser.new_context(ignore_https_errors=True, device_scale_factor=2,
                                  viewport={"width": 1280, "height": 700})
    page = context.new_page()
    visitor = browser.new_context(ignore_https_errors=True, device_scale_factor=2,
                                  viewport={"width": 1280, "height": 500})
    vpage = visitor.new_page()

    def read(step):
        vpage.goto(url + "/borrow-today")
        text = " ".join(vpage.locator("main").inner_text().split())
        print(f"step {step}, a visitor sees: {text[:110]}")

    use_step("03", "01")
    log_in(page, url)
    page.goto(url + "/admin/modules")
    page.fill("input.table-filter-text", "loan")
    page.wait_for_timeout(600)
    page.evaluate("document.activeElement.blur(); window.scrollTo(0, 0)")
    shot(page, "03-extend")
    use_step("03", "02")
    read("02")
    shot(vpage, "03-open")
    use_step("03", "03")
    read("03")
    use_step("03", "04")
    read("04")
    use_step("03", "05")
    read("05")
    use_step("03", "07")
    read("07")
    shot(vpage, "03-borrow-today")
    log_in(page, url)
    page.goto(url + "/admin/people/permissions/module/loan_desk")
    shot(page, "03-permissions", height=620)
    page.goto(url + "/admin/help/loan_desk")
    shot(page, "03-help", height=560)
    visitor.close()
    context.close()


# Chapters whose shots need clicks in one session.
WALKS = {
    "01": walk_01,
    "03": walk_03,
}


def main(chapter, tag=None):
    url = site_url()
    with sync_playwright() as p:
        browser = p.chromium.launch()
        if chapter in WALKS and tag in (None, "walk"):
            WALKS[chapter](browser, url, tag)
        shots = [s for s in SHOTS.get(chapter, []) if tag is None or s[0] == tag]
        for t, name, path, width, height, logged_in, *extra in shots:
            scroll = extra[0] if extra else None
            clicks = extra[1] if len(extra) > 1 else []
            if isinstance(clicks, str):
                clicks = [clicks]
            context = browser.new_context(ignore_https_errors=True, device_scale_factor=2,
                                          viewport={"width": width, "height": height})
            page = context.new_page()
            if logged_in:
                log_in(page, url)
            page.goto(url + path)
            page.wait_for_load_state("networkidle")
            if scroll:
                page.locator(scroll).first.evaluate("el => el.scrollIntoView()")
                page.wait_for_timeout(600)
            for selector in clicks:
                if selector.startswith("check:"):
                    page.check(selector[6:])
                    continue
                if "=" in selector and not selector.startswith("["):
                    field, value = selector.split("=", 1)
                    target = page.locator(field).first
                    if target.evaluate("el => el.tagName") == "SELECT":
                        target.select_option(value)
                    else:
                        target.fill(value)
                    continue
                page.locator(selector).first.click()
                page.wait_for_load_state("networkidle")
                page.wait_for_timeout(600)
            shot(page, name)
            context.close()
        browser.close()


if __name__ == "__main__":
    if len(sys.argv) not in (2, 3):
        sys.exit(__doc__)
    main(*sys.argv[1:])
