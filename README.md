# Exhibitio

Exhibitio 1.1.0 is a classic WordPress theme by Amin Rahnama for museums, galleries, and cultural institutions. It includes a native homepage hero, responsive navigation, Customizer controls, and archives for Publications, Exhibitions, and Events.

See the [1.1.0 changelog](CHANGELOG.md) for the museum content features and verification results.

## Installation

Open **Appearance → Themes → Add New → Upload Theme** in WordPress. Upload `exhibitio-1.1.0.zip`, install, and activate Exhibitio. Configure branding, menus, and widgets in WordPress.

Use the theme and its native museum shortcodes immediately after activation. If you choose to use WPBakery, obtain and maintain your own appropriate license from the [official vendor](https://wpbakery.com/) and install the vendor package separately.

## Upgrade and rollback

1. Back up the database and theme files together and verify that the backup restores on a disposable site. Keep the theme directory named `exhibitio`.
2. Upload the ZIP through **Appearance → Themes** and choose the replacement option. Check Books, retailer links, menus, hero slides, widgets, Customizer settings, Pages, and saved builder content.
3. Review ownership of `/publications/`, `/exhibitions/`, and `/events/`, their child URLs, and inbound links. Resolve conflicts before enabling canonical routes. Preserve Page IDs and content during any approved moves, then review custom links in menus, hero slides, and builder content.
4. Set the corresponding option to `1` for each verified namespace. The options are `exhibitio_publications_canonical`, `exhibitio_exhibitions_canonical`, and `exhibitio_events_canonical`. Soft-flush rewrites once if the Publications setting changes. Verify archive pagination, individual records, REST endpoints, feeds, and legacy Books redirects.
5. To reverse canonical cutover, restore the previous options, soft-flush Publications rewrites if needed, and reverse approved Page moves and reference edits. To roll back the theme upgrade, restore the matching theme files and database backup together.

## Compatibility

The declared minimums are WordPress 6.5 and PHP 7.4. Verified runtimes were WordPress 6.5 with PHP 7.4.30 and PHP 8.3.37, and WordPress 7.1.5 with PHP 8.3.37. For production, use a current patch release on a [supported PHP branch](https://www.php.net/supported-versions.php) compatible with your WordPress installation and plugins. PHP 8.3 is the verified supported branch.

### Optional WPBakery integration

Exhibitio is a free, open-source theme distributed under GPL-2.0-or-later. WPBakery Page Builder is an optional, separately licensed commercial plugin. Clients and users who choose it must obtain and maintain their own appropriate license directly from [WPBakery](https://wpbakery.com/). Use the official vendor package.

Exhibitio works without WPBakery. The theme registers its optional Exhibitions, Events, and Publications elements only when the required WPBakery API is available. Exhibitio never downloads commercial plugins automatically or checks WPBakery license ownership to control theme features. The release contains no commercial plugin files or license keys.

Native shortcode functionality was verified independently of WPBakery. Element registration and autocomplete passed API stub testing. Live WPBakery editor compatibility remains pending verification with an official vendor package.

## License

Exhibitio is licensed under GNU GPL version 2 or later. See [LICENSE](LICENSE) and [THIRD-PARTY-NOTICES.md](THIRD-PARTY-NOTICES.md). The original theme placeholder is licensed for redistribution under GPL-2.0-or-later.
