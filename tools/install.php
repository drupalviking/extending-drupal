<?php

/**
 * @file
 * Installs Drupal on the test site from the command line.
 *
 * Drush 15 has no site:install, and Drupal core's `dr install` is meant for
 * quick local sites: it won't install where settings.php already names a
 * database (as DDEV's does) and can't install from existing configuration.
 * This script calls Drupal's installer the way Drush's site:install did.
 * tools/setup.sh copies it into the site and runs it in the web container:
 *
 *   ddev exec php book-tools/install.php [--existing-config]
 *
 * With --existing-config, Drupal is installed from the configuration in the
 * site's config/sync/ (config_sync_directory in settings.php), so every copy
 * of the test site has the same UUIDs and the book's steps import cleanly.
 * Without it, Drupal is installed with the Standard profile, as the reader
 * does in the browser.
 *
 * The readers never need this: they install in the browser.
 */

use Drupal\Core\Installer\Exception\AlreadyInstalledException;

$existing_config = in_array('--existing-config', $argv, TRUE);

// The installer builds links from the request, so it needs the site's address.
$url = parse_url(getenv('DDEV_PRIMARY_URL') ?: 'https://gear-library.ddev.site');
$_SERVER['HTTP_HOST'] = $url['host'] . (isset($url['port']) ? ':' . $url['port'] : '');
$_SERVER['HTTPS'] = ($url['scheme'] ?? 'https') === 'https' ? 'on' : 'off';
$_SERVER['SERVER_PORT'] = $url['port'] ?? 443;
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['PHP_SELF'] = $_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['REMOTE_ADDR'] = '127.0.0.1';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['SERVER_SOFTWARE'] = 'book-tools';

chdir(dirname(__DIR__) . '/web');
$autoloader = require 'autoload.php';
require_once 'core/includes/install.core.inc';

$settings = [
  'parameters' => [
    // Drupal can't install a profile from configuration when the profile has
    // a hook_install(), and Standard has one (it only marks the site for
    // Standard's welcome page). The book's configuration is Standard's
    // otherwise, with Minimal as the profile: code/start/config/sync/
    // says so. The only visible difference: the Status report says
    // "Minimal" as the install profile.
    'profile' => $existing_config ? 'minimal' : 'standard',
    'langcode' => 'en',
    'existing_config' => $existing_config,
  ],
  'forms' => [
    'install_configure_form' => [
      'site_name' => 'The Gear Library',
      'site_mail' => 'desk@gear-library.example',
      'account' => [
        'name' => 'admin',
        'mail' => 'admin@gear-library.example',
        'pass' => ['pass1' => '12345', 'pass2' => '12345'],
      ],
      'date_default_timezone' => 'Atlantic/Reykjavik',
      'enable_update_status_module' => TRUE,
      'enable_update_status_emails' => FALSE,
      'op' => 'Save and continue',
    ],
  ],
];

try {
  install_drupal($autoloader, $settings, function (array $state): void {
    echo 'Done: ' . $state['active_task'] . PHP_EOL;
  });
}
catch (AlreadyInstalledException) {
  fwrite(STDERR, "Drupal is already installed on this site.\n");
  exit(1);
}
if ($existing_config) {
  // Standard's install gives user 1 the administrator role; Minimal doesn't.
  \Drupal\user\Entity\User::load(1)->addRole('administrator')->save();
}
echo "Installed. Log in with admin / 12345.\n";
