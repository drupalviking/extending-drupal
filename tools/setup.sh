#!/usr/bin/env bash
# Build the book's test site, the gear library, from nothing.
#
# Usage: tools/setup.sh
#
# The site is made next to this book's folder, in ../gear-library, as a DDEV
# project: Drupal 12 with what the Standard profile turns on, and none of the
# book's modules yet. tools/use-step.sh puts those on it.
#
# What you need: DDEV (with Docker or another container runtime it supports)
# and an internet connection: Composer downloads Drupal.
#
#   1. a new DDEV project (PHP 8.5, which Drupal 12 needs, and MariaDB) with
#      code/start/'s composer.json and composer.lock, and `composer install`:
#      the same versions the book was written with, and drupal/core-dev for the
#      tests and the code checks;
#   2. the book's settings.php and settings.local.php (DDEV writes its own
#      settings.ddev.php, which settings.php includes), the .gitignore, and
#      `git init`;
#   3. Drupal installed from code/start/config/sync/ with tools/install.php, so
#      every copy of the site is the same (Drush 15 has no site:install);
#   4. a DDEV snapshot called `start`.
#
# For the authors:
#   BASE=/some/folder   make the site somewhere else
#   SUFFIX=-test        add this to the DDEV project's name (the folder keeps
#                       its name), to build a second site next to the first
#
# An existing site is left alone: delete it first to rebuild it
# (ddev delete -O gear-library, then remove the folder).
# Log in with admin / 12345.
set -euo pipefail

cd "$(dirname "$0")/.."
REPO=$(pwd)
BASE=${BASE:-$(dirname "$REPO")}
PROJECT=gear-library
DIR=$BASE/$PROJECT

if ! command -v ddev >/dev/null; then
  echo "This script needs DDEV: see https://ddev.com." >&2
  exit 1
fi
if [[ -d "$DIR" ]]; then
  echo "$DIR already exists; leaving it as it is"
  exit 0
fi

echo "== $PROJECT in $DIR"
mkdir -p "$DIR/web/sites/default" "$DIR/config" "$DIR/book-tools"
cp code/start/composer.json code/start/composer.lock code/start/.gitignore code/start/phpcs.xml.dist code/start/phpstan.neon "$DIR/"
cp code/start/web/sites/default/settings.php code/start/web/sites/default/settings.local.php "$DIR/web/sites/default/"
cp -R code/start/config/sync "$DIR/config/sync"
cp tools/install.php "$DIR/book-tools/"

cd "$DIR"
ddev config --project-type=drupal12 --docroot=web --php-version=8.5 \
  --database=mariadb:11.8 --project-name="$PROJECT${SUFFIX:-}"
ddev start
# On macOS, the first install in a new project can fail while DDEV is still
# syncing its files; a second one finishes.
ddev composer install --no-interaction || ddev composer install --no-interaction

# The project is a git repository, as the reader's is.
git init -q
# The book's own helper scripts on the test site stay out of it.
echo "/book-tools/" >> .git/info/exclude

ddev exec php book-tools/install.php --existing-config
ddev dr cache:rebuild
ddev snapshot --name=start
url=$(ddev describe -j | sed -n 's/.*"primary_url": *"\([^"]*\)".*/\1/p' | head -1)
echo "Ready: $url (admin / 12345; the DDEV snapshot 'start' is the site without the book's modules)"
