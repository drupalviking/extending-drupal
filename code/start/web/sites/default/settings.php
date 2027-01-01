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
