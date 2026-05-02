<?php

declare(strict_types=1);

/**
 * -------------------------------------------------------------------------
 * Clear Cache — install / uninstall
 * -------------------------------------------------------------------------
 *
 * @license GPLv3+ https://www.gnu.org/licenses/gpl-3.0.html
 * -------------------------------------------------------------------------
 */

/**
 * Install: no schema.
 */
function plugin_clearingcache_install(): bool
{
    return true;
}

/**
 * Uninstall: nothing to drop.
 */
function plugin_clearingcache_uninstall(): bool
{
    return true;
}
