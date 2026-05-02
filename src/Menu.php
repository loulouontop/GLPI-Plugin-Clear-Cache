<?php

declare(strict_types=1);

namespace GlpiPlugin\Clearingcache;

use CommonGLPI;
use Session;

final class Menu extends CommonGLPI
{
    public static function getMenuName(): string
    {
        return __('Clear Cache', 'clearingcache');
    }

    public static function getIcon(): string
    {
        return 'fa-solid fa-broom';
    }

    public static function getMenuContent(): array
    {
        if (!Session::haveRight('config', UPDATE)) {
            return [];
        }

        return [
            'title' => self::getMenuName(),
            'page'  => '/plugins/clearingcache/front/config.php',
            'icon'  => self::getIcon(),
            'links' => [
                'config' => '/plugins/clearingcache/front/config.php',
            ],
        ];
    }
}

