# Exhibitio

Exhibitio is a classic WordPress theme by **Amin Rahnama** for museums, galleries, exhibitions, and cultural publishers. It combines editorial layouts and responsive navigation with native tools for managing publications, exhibitions, and events.

**Version 1.1.0** · **GPL-2.0-or-later** · [Download the latest release](https://github.com/Jeihoon/Exhibitio/releases/latest) · [Changelog](CHANGELOG.md)

## Meridian Museum portfolio case study

**Meridian Museum of Art & Material Culture** is a fictional demonstration. Its exhibitions, publications, and museum articles show how the theme handles a cultural site's navigation and editorial content. The homepage leads with a featured exhibition. Mega menus organize related destinations, while the blog, Books archive, and footer keep information accessible on desktop and mobile.

![The fictional Meridian Museum homepage with the Threads of Light hero](docs/screenshots/homepage-hero.png)

### Desktop and mobile gallery

The homepage image and gallery show the previously approved **v1.0.0 Meridian demonstration**. The Books archive and exhibitions page reflect that version. The 1.1.0 features below are documented separately.

| Exhibitions page | Expanded Exhibitions mega menu |
| --- | --- |
| ![Exhibitions page with alternating gallery photographs and editorial sections](docs/screenshots/desktop-exhibitions.png) | ![Expanded Exhibitions navigation with a gallery image and three groups of links](docs/screenshots/desktop-mega-menu.png) |

| Blog with sidebar | Four-column museum footer |
| --- | --- |
| ![Desktop Blog with a two-column post grid and sidebar](docs/screenshots/desktop-blog.png) | ![Desktop footer with museum information, navigation, and fictional contact details](docs/screenshots/desktop-footer.png) |

| Mobile off-canvas navigation | Mobile article | Mobile Books archive |
| --- | --- | --- |
| ![Open mobile drawer showing the museum navigation links](docs/screenshots/mobile-navigation.png) | ![Mobile article with title hierarchy and adjacent-post navigation](docs/screenshots/mobile-article.png) | ![Mobile Books archive with publication covers and metadata](docs/screenshots/mobile-books.png) |

## Theme features

- Native homepage hero slider with editable slides, imagery, text, overlays, and buttons.
- Responsive blog with sidebar, individual articles, adjacent-post navigation, pagination, and search.
- Native widgets for social links, recent posts, and categories, with widget areas for the top bar, sidebar, and four footer columns.
- Page templates with zero automatic spacing at the header and footer boundaries. Section spacing and horizontal gutters remain configurable.
- Opt-in canonical archives and permalinks for Publications, Exhibitions, and Events, with Page conflict protection and legacy Books redirects.

### Publications management

Publications extends the original Book catalog with a publication type taxonomy, bibliographic metadata, covers, PDF attachments, and retailer links. Browse the responsive archive grid and individual publication pages. Existing Book records and metadata remain supported.

### Exhibitions management

Permanent and Special Exhibitions use dates to classify current, upcoming, and past exhibitions. Archive listings display one exhibition per editorial row. Individual exhibition pages can show related publications and events.

### Events management

Create timed or all-day events with admission and registration information. Schedules classify events as upcoming, ongoing, or completed. Chronological listings and detail pages support canceled and postponed events and related exhibitions and publications.

### Dynamic content components

Add these native shortcodes to WordPress content. Components support headings, descriptions, item counts, automatic or manual selection, and display controls. Events can filter by category, Publications by type, and Exhibitions by lifecycle view.

| Shortcode | Example use |
| --- | --- |
| `[exhibitio_exhibitions]` | Current exhibitions on a museum homepage |
| `[exhibitio_events]` | Upcoming tours on a visitor information page |
| `[exhibitio_publications]` | Featured museum publications |

### Responsive navigation

Desktop navigation combines a split header and mega menus. Mobile visitors use an off-canvas drawer. Menu disclosures support keyboard navigation and Escape dismissal, and the drawer manages and restores focus. The header includes search, a configurable action link, sticky mode, and an optional transparent mode for eligible static homepages.

## Technology stack

- PHP and WordPress APIs for templates, Customizer settings, post types, metadata, and widgets.
- HTML, CSS, JavaScript, and bundled Bootstrap 4.4.1 CSS for layout and interaction.
- Swiper 10.x for the hero slider, Font Awesome Free 6.4.0 for icons, and Google Fonts for typography.
- Composer, PHP_CodeSniffer, WordPress Coding Standards, PHPCompatibilityWP, npm, and Playwright for development and verification.

## Theme architecture

The theme follows the classic WordPress template hierarchy. Root templates choose the layout, [template-parts/](template-parts/) holds reusable markup, [inc/](inc/) contains setup, Customizer, content models, and integrations, and [assets/](assets/) contains styles, scripts, and theme imagery. See [third-party notices](THIRD-PARTY-NOTICES.md) for asset versions and attribution.

## Documentation

Start with the [documentation index](docs/README.md).

- Set up and maintain the site with [Installation](docs/installation.md), the [User guide](docs/user-guide.md), the [Customizer guide](docs/customizer-guide.md), and [Upgrade and rollback](docs/upgrade-guide.md).
- Manage content with the [Publications](docs/publications-guide.md), [Exhibitions](docs/exhibitions-guide.md), and [Events](docs/events-guide.md) guides.
- See the [Shortcode reference](docs/shortcodes-guide.md), [WPBakery integration](docs/wpbakery-integration.md), and [Theme architecture](docs/theme-architecture.md) for implementation details.

This README presents the public portfolio. The installable ZIP has a separate administrator README. Keep the portfolio README when syncing future releases, as described in the [documentation index](docs/README.md#two-readme-audiences).

## Installation

Open **Appearance → Themes → Add New → Upload Theme** in WordPress. Upload `exhibitio-1.1.0.zip`, install, and activate Exhibitio. Configure branding, menus, and widgets in WordPress.

Use the theme and its native museum shortcodes immediately after activation. If you choose to use WPBakery, obtain and maintain your own appropriate license from the [official vendor](https://wpbakery.com/) and install the vendor package separately.

## Upgrade and rollback

1. Back up the database and theme files together and verify that the backup restores on a disposable site. Keep the theme directory named `exhibitio`.
2. Upload the ZIP through **Appearance → Themes** and choose the replacement option. Check Books, retailer links, menus, hero slides, widgets, Customizer settings, Pages, and saved builder content.
3. Review ownership of `/publications/`, `/exhibitions/`, and `/events/`, their child URLs, and inbound links. Resolve conflicts before enabling canonical routes. Preserve Page IDs and content during any approved moves, then review custom links in menus, hero slides, and builder content.
4. Set the corresponding option to `1` for each verified namespace. The options are `exhibitio_publications_canonical`, `exhibitio_exhibitions_canonical`, and `exhibitio_events_canonical`. Soft-flush rewrites once if the Publications setting changes. Verify archive pagination, individual records, REST endpoints, feeds, and legacy Books redirects.
5. To reverse canonical cutover, restore the previous options, soft-flush Publications rewrites if needed, and reverse approved Page moves and reference edits. To roll back the theme upgrade, restore the matching theme files and database backup together.

## Customization

Use the WordPress Customizer to set branding, typography, colors, header and logo states, the top bar, and footer styling. Assign desktop and mobile menus and add widgets to the sidebar or footer. Edit homepage hero slides on the static front page.

## Local development

See [DEVELOPMENT.md](DEVELOPMENT.md) for LocalWP setup, Composer and npm dependencies, syntax checks, coding standards, and Playwright commands. [AGENTS.md](AGENTS.md) describes contributor workflow and approval boundaries.

## Testing and verified runtime environments

The declared minimums are WordPress 6.5 and PHP 7.4. Verified runtimes were WordPress 6.5 with PHP 7.4.30 and PHP 8.3.37, and WordPress 7.1.5 with PHP 8.3.37. For production, use a current patch release on a [supported PHP branch](https://www.php.net/supported-versions.php) compatible with your WordPress installation and plugins. PHP 8.3 is the verified supported branch.

Fresh installation, upgrade from Exhibitio 1.0.0, rollback, trusted HTTPS, and the standard and showcase regression suites passed. Focused desktop and mobile tests covered navigation, the hero, archives and detail pages, native shortcodes, and page boundary spacing.

## Optional WPBakery integration and licensing

Exhibitio is a free, open-source theme distributed under GPL-2.0-or-later. WPBakery Page Builder is an optional, separately licensed commercial plugin. Clients and users who choose it must obtain and maintain their own appropriate license directly from [WPBakery](https://wpbakery.com/). Use the official vendor package.

Exhibitio works without WPBakery. The theme registers its optional Exhibitions, Events, and Publications elements only when the required WPBakery API is available. Exhibitio never downloads commercial plugins automatically or checks WPBakery license ownership to control theme features. The release contains no commercial plugin files or license keys.

Native shortcode functionality was verified independently of WPBakery. Element registration and autocomplete passed API stub testing. Live WPBakery editor compatibility remains pending verification with an official vendor package.

## Known limitations

Verification covered the runtime combinations and representative browser scenarios listed above. Live WPBakery editor verification remains pending. The Meridian site content and uploads are separate from the installable theme.

## License

Exhibitio is licensed under GNU GPL version 2 or later. See [LICENSE](LICENSE) and [THIRD-PARTY-NOTICES.md](THIRD-PARTY-NOTICES.md). The original theme placeholder is licensed for redistribution under GPL-2.0-or-later.

## Author

Designed and developed by **Amin Rahnama**. [Portfolio](https://mypixellab.com)
