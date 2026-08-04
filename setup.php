<?php

declare(strict_types=1);

/**
 * -------------------------------------------------------------------------
 * Clear Cache — lightweight GLPI plugin
 * -------------------------------------------------------------------------
 *
 * The directory name must stay "clearingcache" (matches plugin_*_clearingcache functions).
 *
 * @license GPLv3+ https://www.gnu.org/licenses/gpl-3.0.html
 * -------------------------------------------------------------------------
 */

define('PLUGIN_CLEARINGCACHE_VERSION', '1.1.0');
define('PLUGIN_CLEARINGCACHE_MIN_GLPI', '11.0.0');
define('PLUGIN_CLEARINGCACHE_MAX_GLPI', '12.0.0');

/**
 * Initialize hooks.
 */
function plugin_init_clearingcache(): void
{
    global $PLUGIN_HOOKS;

    if (Session::haveRight('config', UPDATE)) {
        $PLUGIN_HOOKS['config_page']['clearingcache'] = 'front/config.php';
    }

    $PLUGIN_HOOKS[\Glpi\Plugin\Hooks::MENU_TOADD]['clearingcache'] = [
        'config' => \GlpiPlugin\Clearingcache\Menu::class,
    ];
}

/**
 * @return array{name: string, version: string, author: string, license: string, requirements: array}
 */
function plugin_version_clearingcache(): array
{
    return [
        'name'           => 'Clear Cache',
        'version'        => PLUGIN_CLEARINGCACHE_VERSION,
        'author'         => 'loulouontop',
        'license'        => 'GPLv3+',
        'homepage'       => 'https://github.com/loulouontop',
        'requirements'   => [
            'glpi' => [
                'min' => PLUGIN_CLEARINGCACHE_MIN_GLPI,
                'max' => PLUGIN_CLEARINGCACHE_MAX_GLPI,
            ],
        ],
    ];
}

/**
 * Check pre-requisites before install.
 */
function plugin_clearingcache_check_prerequisites(): bool
{
    return true;
}

/**
 * @param bool $verbose
 */
function plugin_clearingcache_check_config($verbose = false): bool
{
    return true;
}
