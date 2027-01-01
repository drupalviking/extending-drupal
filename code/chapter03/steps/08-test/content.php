<?php

/**
 * @file
 * Everybody may see the return dates, as the reader sets it on the page.
 */

foreach (['anonymous', 'authenticated'] as $role) {
  user_role_grant_permissions($role, ['view return dates']);
}
