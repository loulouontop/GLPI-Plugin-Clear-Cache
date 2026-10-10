![GLPI](https://img.shields.io/badge/GLPI-11.x-blue)
![PHP](https://img.shields.io/badge/PHP-8.2+-purple)
![License](https://img.shields.io/badge/License-GPL--3.0-green)

<a href="https://trendshift.io/repositories/82054?utm_source=repository-badge&amp;utm_medium=badge&amp;utm_campaign=badge-repository-82054" target="_blank" rel="noopener noreferrer"><img src="https://trendshift.io/api/badge/repositories/82054" alt="morluto%2Frea | Trendshift" width="250" height="55"/></a>

# Clear Cache (GLPI plugin)

A lightweight and practical plugin for [GLPI](https://glpi-project.org/) **11.x** that allows administrators and developers to clear multiple cache layers (PHP OPcache, Symfony app cache, core cache, Twig template cache, and translations cache) directly from the web interface - no CLI required.

## Why this plugin?

When customizing GLPI or developing/testing a plugin, cache can delay or hide changes:

- Twig templates not updating
- Translations not refreshing
- Application cache causing unexpected behavior

This plugin provides a **simple UI-based solution** to clear all relevant caches instantly - saving time and avoiding manual CLI commands.

## Screenshot

![Clear Cache UI](docs/screenshot.png)



## Requirements

- **GLPI:** 11.0.0 or compatible (see `PLUGIN_CLEARINGCACHE_MIN_GLPI` / `PLUGIN_CLEARINGCACHE_MAX_GLPI` in [`setup.php`](setup.php)).
- **PHP:** 8.2+ (see [`composer.json`](composer.json)).

## Installation

1. Copy this repository folder into GLPI’s `plugins/` directory and ensure the folder is named **`clearingcache`**.
2. From the plugin directory, install Composer dependencies (PSR‑4 autoload for `GlpiPlugin\Clearingcache\`):

   ```bash
   composer install --no-dev --optimize-autoloader
   ```

3. In GLPI: **Setup → Plugins**, find **Clear Cache**, install and enable it.

## Permissions

You need **`config`** with **UPDATE** (same as configuring GLPI). Without that right, the config entry and Setup menu item are hidden.

## Usage

- **Setup → Plugins:** use the wrench icon next to the plugin, or  
- **Setup** menu: **Clear Cache** (broom icon).

Select one or more areas, then **Clear selected caches**:

| Option        | What it does |
|---------------|----------------|
| PHP OPcache   | Resets Zend OPcache when the extension is enabled on the server. On success, the notification confirms it is installed and was cleared. |
| Application   | Runs Symfony `cache:clear` (same idea as GLPI’s application cache refresh). |
| Core          | Clears the core cache pool via GLPI’s `CacheManager`. |
| Templates     | Removes compiled Twig files under the cache `templates/` directory. |
| Translations  | Clears the translations cache pool. |

Refresh your page changes are immediately visible.

## Troubleshooting

- If clearing fails, check **file permissions** on GLPI’s files/cache directories and review **`files/_log/php-errors.log`** (messages may be prefixed with `clearingcache`).
- The form posts to `/plugins/clearingcache/front/config.php` on purpose: posting to the site root can conflict with GLPI’s inventory agent listener.

## Development

- **Structure:** `setup.php`, `hook.php`, `front/config.php`, `templates/`, `src/`, `locales/`.
- **i18n:** strings use `__('…', 'clearingcache')`; update [`locales/clearingcache.pot`](locales/clearingcache.pot) when adding or changing UI text.

## Contributing & feedback

Suggestions, improvements, and bug reports are welcome. Please use **Issues** or **Pull Requests** on this repository so everything stays traceable and useful to others.

If you need **custom GLPI/Plugins development**, help with **migration** (including GLPI 10→11), or **corrections** specific to your project, feel free to **reach out** (Via a GitHub issue,  [linkedin](https://www.linkedin.com/in/benazizalokmane/?locale=en_US) or email to lokmanebenaziza@gmail.com).

## Author

Developed by **Lokmane BENAZIZA**  
GLPI Administrator & Developer

Feel free to connect or collaborate.

## License

GPL-3.0-or-later - see license headers in source files.

## Disclaimer

Clearing caches can briefly affect performance or force Twig/translations to rebuild. Use on production only when you understand the impact. This plugin is not an official GLPI project; use at your own risk.

