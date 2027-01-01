#!/usr/bin/env bash
# Put one of a chapter's steps on the test site.
#
# Usage: tools/use-step.sh <chapter> <step> [--keep-data]
#   e.g. tools/use-step.sh 03 01      (or the full name: 01-first-module)
#        tools/use-step.sh start      (back to the site without the book's modules)
#
# A step folder mirrors the site's project folder:
#
#   code/chapterNN/steps/NN-name/web/modules/custom/   (the book's modules, complete)
#   code/chapterNN/steps/NN-name/web/themes/custom/    (only when the step has one)
#   code/chapterNN/steps/NN-name/composer.json, composer.lock, patches/
#   code/chapterNN/steps/NN-name/web/sites/default/settings*.php, .gitignore
#   code/chapterNN/steps/NN-name/content.php           (example content)
#
# The modules are complete in every step. The Composer files, patches,
# settings and .gitignore are only there when the step changes them: they come
# from the newest step, up to this one, that has them.
#
# What it does: restores the snapshot `start`, copies the files, installs every
# module of the step, and runs content.php. So a step is always a fresh
# install, and nothing is left from the step before it. Anything you made on
# the test site by hand is gone.
#
# --keep-data leaves the database alone: it only changes the code, and runs
# `dr updatedb`. That's how a live site meets a new version of a module, and
# how the book tests its update functions. It installs no new modules.
#
# The files are copied, not linked: DDEV only sees the project's own folder,
# and editing the site never changes the book's tested code.
#
# The site's path can be changed with SITE_DIR (or BASE, as in setup.sh).
set -euo pipefail

cd "$(dirname "$0")/.."
REPO=$(pwd)
BASE=${BASE:-$(dirname "$REPO")}
SITE_DIR=${SITE_DIR:-$BASE/gear-library}
usage="Usage: tools/use-step.sh <chapter> <step> [--keep-data]   or   tools/use-step.sh start"

if [[ ! -d "$SITE_DIR/web" ]]; then
  echo "The test site isn't at $SITE_DIR (run tools/setup.sh, or set SITE_DIR)" >&2
  exit 1
fi

keep_data=0
args=()
for arg in "$@"; do
  case "$arg" in
    --keep-data) keep_data=1 ;;
    -*) echo "$usage" >&2; exit 1 ;;
    *) args+=("$arg") ;;
  esac
done
if [[ ${#args[@]} -eq 1 && "${args[0]}" == start && $keep_data == 0 ]]; then
  step_dir=code/start
elif [[ ${#args[@]} -eq 2 ]]; then
  step_dir=$(find "code/chapter${args[0]}/steps" -maxdepth 1 -type d -name "${args[1]}*" 2>/dev/null | sort | head -n 1)
  if [[ -z "$step_dir" ]]; then
    echo "No step matching '${args[1]}' in code/chapter${args[0]}/steps" >&2
    exit 1
  fi
else
  echo "$usage" >&2
  exit 1
fi

# Every step's files can have the same modification times, from the git
# checkout. Drupal and PHP cache parsed files by path and time, so a copied
# file that keeps its time can look unchanged to them. --no-times gives each
# copied file the time of copying; --checksum compares contents.
copy() {
  rsync -a --no-times --checksum "$@"
}

# The steps in the book's order: code/start, then every chapter's steps.
all_steps() {
  echo code/start
  find code -path 'code/chapter*/steps/*' -maxdepth 3 -mindepth 3 -type d | sort
}
# The newest step, up to this one, that has the given file or folder.
latest_with() {
  local found=""
  while read -r dir; do
    if [[ -e "$dir/$1" ]]; then found=$dir; fi
    if [[ "$dir" == "$step_dir" ]]; then break; fi
  done < <(all_steps)
  echo "$found"
}

site() {
  (cd "$SITE_DIR" && ddev "$@")
}

if [[ $keep_data == 0 ]]; then
  site snapshot restore start
fi

composer_from=$(latest_with composer.lock)
composer_changed=0
if ! cmp -s "$composer_from/composer.lock" "$SITE_DIR/composer.lock" || ! cmp -s "$composer_from/composer.json" "$SITE_DIR/composer.json"; then
  composer_changed=1
fi
for file in composer.json composer.lock .gitignore phpcs.xml.dist phpstan.neon web/sites/default/settings.php web/sites/default/settings.local.php; do
  from=$(latest_with "$file")
  chmod u+w "$(dirname "$SITE_DIR/$file")" "$SITE_DIR/$file" 2>/dev/null || true
  copy "$from/$file" "$SITE_DIR/$file"
done
patches_from=$(latest_with patches)
if [[ -n "$patches_from" ]]; then
  mkdir -p "$SITE_DIR/patches"
  copy --delete "$patches_from/patches/" "$SITE_DIR/patches/"
else
  rm -rf "${SITE_DIR:?}/patches"
fi
for custom in web/modules/custom web/themes/custom; do
  if [[ -d "$step_dir/$custom" ]]; then
    mkdir -p "$SITE_DIR/$custom"
    copy --delete "$step_dir/$custom/" "$SITE_DIR/$custom/"
  else
    rm -rf "${SITE_DIR:?}/$custom"
  fi
done
mkdir -p "$SITE_DIR/config/sync"
copy --delete code/start/config/sync/ "$SITE_DIR/config/sync/"

if [[ $composer_changed == 1 ]]; then
  site composer install --no-interaction
fi
# A graceful reload of PHP-FPM empties its opcache of the last step's classes.
site exec 'killall -USR2 php-fpm' >/dev/null 2>&1 || true
site dr cache:rebuild

if [[ $keep_data == 1 ]]; then
  site dr updatedb --no-interaction
else
  # Every module of the step, submodules too, but not the ones for tests.
  modules=()
  if [[ -d "$step_dir/web/modules/custom" ]]; then
    while read -r info; do
      modules+=("$(basename "$info" .info.yml)")
    done < <(find "$step_dir/web/modules/custom" -name '*.info.yml' -not -path '*/tests/*' | sort)
  fi
  if [[ ${#modules[@]} -gt 0 ]]; then
    site dr pm:install -y "${modules[@]}"
  fi
  if [[ -f "$step_dir/content.php" ]]; then
    mkdir -p "$SITE_DIR/book-tools"
    cp "$step_dir/content.php" "$SITE_DIR/book-tools/step-content.php"
    site dr php:script /var/www/html/book-tools/step-content.php
  fi
  site dr cache:rebuild
fi
echo "The test site is now at $step_dir"
