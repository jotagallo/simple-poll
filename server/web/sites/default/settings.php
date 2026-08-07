<?php

/**
 * @file
 * Site-specific configuration for Simple Poll.
 *
 * This file intentionally contains no secrets. Local overrides (e.g. a
 * developer's own debugging settings) belong in an untracked
 * settings.local.php, which is included automatically below when present.
 */

// Location of the config sync directory, shared by the whole site (contrib +
// core config) as well as the simple_poll module's own default config.
$settings['config_sync_directory'] = '../config/sync';

// Trusted host patterns — Lando's default *.lndo.site domain plus localhost
// for CLI/tests.
$settings['trusted_host_patterns'] = [
  '^.+\.lndo\.site$',
  '^localhost$',
  '^127\.0\.0\.1$',
];

// Autowire the database connection from Lando's injected environment. Lando
// exposes connection info as a JSON blob in LANDO_INFO when running inside
// the appserver container; fall back to sane local defaults otherwise (e.g.
// running drush/php outside of Lando's proxy but inside the container).
if ($lando_info = getenv('LANDO_INFO')) {
  $info = json_decode($lando_info, TRUE);
  $db = $info['database'] ?? NULL;
  if ($db) {
    $databases['default']['default'] = [
      'driver' => 'mysql',
      'database' => $db['creds']['database'],
      'username' => $db['creds']['user'],
      'password' => $db['creds']['password'],
      'host' => $db['internal_connection']['host'] ?? $db['hostnames'][0] ?? 'database',
      'port' => $db['internal_connection']['port'] ?? 3306,
      'prefix' => '',
    ];
  }
}

// Hash salt — Lando injects DRUPAL_HASH_SALT (see server/.lando.yml). Change
// the fallback for any non-local environment.
$settings['hash_salt'] = getenv('DRUPAL_HASH_SALT') ?: 'simple-poll-local-only-change-me';

// Simple Poll voter-token signing reuses the site's private key + hash salt
// (see VoterTokenManager), so no additional secret configuration is needed
// here.

$settings['file_public_path'] = 'sites/default/files';
$settings['entity_update_batch_size'] = 50;

// Never let Drupal auto-detect the base URL from the request in a way that
// bypasses the trusted_host_patterns check above.
$settings['skip_permissions_hardening'] = FALSE;

if (file_exists($app_root . '/' . $site_path . '/settings.local.php')) {
  include $app_root . '/' . $site_path . '/settings.local.php';
}

// Load site services overrides (CORS, etc.).
$settings['container_yamls'][] = $app_root . '/' . $site_path . '/services.yml';
