<?php

declare(strict_types=1);

/**
 * -------------------------------------------------------------------------
 * Config page (wrench icon in Setup > Plugins)
 * -------------------------------------------------------------------------
 *
 * @license GPLv3+ https://www.gnu.org/licenses/gpl-3.0.html
 * -------------------------------------------------------------------------
 */

use Glpi\Cache\CacheManager;
use Glpi\Kernel\Kernel;
use Glpi\Application\View\TemplateRenderer;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;
use Symfony\Component\HttpFoundation\Request;

include(__DIR__ . '/../../../inc/includes.php');

global $CFG_GLPI;

Session::checkRight('config', UPDATE);

Plugin::load('clearingcache');

// Must be an explicit /plugins/... URL: POST to path "/" is hijacked by CatchInventoryAgentRequestListener (inventory agents).
$config_url = $CFG_GLPI['root_doc'] . '/plugins/clearingcache/front/config.php';

// CheckCsrfListener validates _glpi_csrf_token on every POST before this file runs — do not call Session::checkCSRF() again here (token is single-use).

$post = $_POST;
if (class_exists(Request::class)) {
    $post = array_merge($_POST, Request::createFromGlobals()->request->all());
}

if (isset($post['purgecache'])) {
    $want_opcache = !empty($post['cache_opcache']);
    $want_app = !empty($post['cache_app']);
    $want_core = !empty($post['cache_core']);
    $want_templates = !empty($post['cache_templates']);
    $want_translations = !empty($post['cache_translations']);

    if (!$want_opcache && !$want_app && !$want_core && !$want_templates && !$want_translations) {
        Session::addMessageAfterRedirect(
            __('Select at least one cache area to clear.', 'clearingcache'),
            false,
            WARNING
        );
        Html::redirect($config_url);
    }

    $ok = true;
    $opcache_cleared = false;

    try {
        $manager = new CacheManager();
        $cache_root = Kernel::getCacheRootDir();

        if ($want_opcache) {
            $opcache_cleared = plugin_clearingcache_reset_opcache();
            $ok = $opcache_cleared && $ok;
        }
        if ($want_core) {
            $ok = $manager->getCoreCacheInstance()->clear() && $ok;
        }
        if ($want_translations) {
            $ok = $manager->getTranslationsCacheInstance()->clear() && $ok;
        }
        if ($want_templates) {
            $ok = plugin_clearingcache_clear_templates($cache_root) && $ok;
        }
        if ($want_app) {
            $ok = plugin_clearingcache_clear_symfony_app_cache() && $ok;
        }
    } catch (Throwable $e) {
        $ok = false;
        Toolbox::logInFile('php-errors', 'clearingcache: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
    }

    if ($ok) {
        $message = __('The selected caches were cleared successfully.', 'clearingcache');
        if ($want_opcache && $opcache_cleared) {
            $message .= ' ' . __('PHP OPcache is installed and was cleared.', 'clearingcache');
        }
        Session::addMessageAfterRedirect($message, false, INFO);
    } else {
        if ($want_opcache && !$opcache_cleared) {
            Session::addMessageAfterRedirect(
                __('PHP OPcache could not be cleared. The extension must be enabled on the PHP server (this plugin cannot install it).', 'clearingcache'),
                false,
                ERROR
            );
        }
        Session::addMessageAfterRedirect(
            __('Cache clear finished with errors. Check file permissions on the GLPI files directory and the php-errors log.', 'clearingcache'),
            false,
            ERROR
        );
    }

    Html::redirect($config_url);
}

Html::header(__('Clear GLPI cache', 'clearingcache'), $config_url, 'config', 'plugins');

$cache_root = '';
if (class_exists(Kernel::class)) {
    $cache_root = Kernel::getCacheRootDir();
}

$checks = [
    'cache_opcache'      => __('PHP OPcache', 'clearingcache'),
    'cache_app'          => __('Application', 'clearingcache'),
    'cache_core'         => __('Core', 'clearingcache'),
    'cache_templates'    => __('Templates', 'clearingcache'),
    'cache_translations' => __('Translations', 'clearingcache'),
];

TemplateRenderer::getInstance()->display(
    '@clearingcache/config.html.twig',
    [
        'config_url' => $config_url,
        'csrf_token' => Session::getNewCSRFToken(),
        'cache_root' => $cache_root,
        'checks'     => $checks,
    ]
);

Html::footer();

/**
 * Reset PHP OPcache only. Never call opcache_get_status() — that can conflict with GLPI’s Safe wrapper on Setup > Performance.
 */
function plugin_clearingcache_reset_opcache(): bool
{
    if (!extension_loaded('Zend OPcache') || !function_exists('opcache_reset')) {
        return false;
    }

    try {
        return (bool) @opcache_reset();
    } catch (Throwable $e) {
        Toolbox::logInFile('php-errors', 'clearingcache opcache: ' . $e->getMessage() . "\n" . $e->getTraceAsString());

        return false;
    }
}

/**
 * Same compiled-Twig cleanup as Glpi\Cache\CacheManager::resetAllCaches() (templates directory only).
 */
function plugin_clearingcache_clear_templates(string $cache_root): bool
{
    $tpl_cache_dir = $cache_root . '/templates';
    if (!file_exists($tpl_cache_dir) || !is_dir($tpl_cache_dir)) {
        return true;
    }

    $success = true;

    $pattern = $tpl_cache_dir . '/**/*.php';
    $tpl_files = function_exists('Safe\glob') ? \Safe\glob($pattern) : glob($pattern);
    if ($tpl_files === false) {
        $tpl_files = [];
    }

    foreach ($tpl_files as $tpl_file) {
        try {
            if (function_exists('Safe\unlink')) {
                \Safe\unlink($tpl_file);
            } else {
                unlink($tpl_file);
            }
        } catch (Throwable $e) {
            $success = false;
        }
    }

    $tpl_dirs = function_exists('Safe\glob') ? \Safe\glob($tpl_cache_dir . '/*', GLOB_ONLYDIR) : glob($tpl_cache_dir . '/*', GLOB_ONLYDIR);
    if ($tpl_dirs === false) {
        $tpl_dirs = [];
    }
    foreach ($tpl_dirs as $tpl_dir) {
        try {
            if (function_exists('Safe\rmdir')) {
                \Safe\rmdir($tpl_dir);
            } else {
                rmdir($tpl_dir);
            }
        } catch (Throwable $e) {
            $success = false;
        }
    }

    return $success;
}

/**
 * Same as Glpi\Cache\CacheManager::clearSymfonyCache() — safe way to refresh `app/` without raw deletes.
 */
function plugin_clearingcache_clear_symfony_app_cache(): bool
{
    try {
        global $kernel;

        $localKernel = $kernel ?? null;
        if (!$localKernel instanceof Kernel) {
            $localKernel = new Kernel();
        }

        $app = new Application($localKernel);
        $app->setAutoExit(false);
        $app->run(new ArrayInput(['command' => 'cache:clear']), new NullOutput());

        return true;
    } catch (Throwable $e) {
        Toolbox::logInFile('php-errors', 'clearingcache symfony: ' . $e->getMessage() . "\n" . $e->getTraceAsString());

        return false;
    }
}
