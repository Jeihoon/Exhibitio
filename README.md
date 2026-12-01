# Exhibitio

Exhibitio is a custom classic WordPress theme for cultural and editorial sites. It combines native WordPress templates and Customizer settings with responsive navigation, a homepage hero, and a Book catalog.

## Features

- Responsive header with split desktop navigation, mega menus, a mobile off-canvas drawer, search, and a ticket link. Keyboard improvements include disclosure controls, Escape dismissal, focus containment in the drawer, and focus restoration.
- Optional sticky header and a transparent header for eligible static homepages with a native hero. Branding falls back to the default logo or site title when needed.
- Native homepage hero slider with an editor metabox for slides, imagery, text, links, and overlays.
- Book post type with publication metadata, archive and single templates, and retailer purchase and reading links.
- Widget areas for sidebars, the top bar, and footer columns, with custom Social Icons, Recent Posts, and Categories widgets.
- Standard page, blog, archive, and search templates, with native WordPress pagination on the latest-posts homepage.
- WPBakery frontend rendering through the standard WordPress content pipeline, including nested and stretched rows. WordPress pages can render with the plugin inactive.

## Architecture and development

The theme uses WordPress's classic template hierarchy. Root templates select the layout, [template parts](template-parts/) hold reusable markup, [inc/](inc/) contains setup, Customizer, metabox, post type, and widget code, and [assets/](assets/) contains styles and scripts.

[DEVELOPMENT.md](DEVELOPMENT.md) covers LocalWP setup, project-local Composer and npm dependencies, PHPCS with WordPress Coding Standards and PHPCompatibilityWP, and the Playwright smoke suite. [AGENTS.md](AGENTS.md) describes contributor workflow and architecture constraints. See [readme.txt](readme.txt) for theme metadata.

## Verification scope

Development verification used WordPress 7.1.5 and PHP 8.3.37 on LocalWP. It included production syntax checks, static PHP 7.4+ compatibility checks, targeted metadata tests, and a seven-viewport homepage smoke run. Targeted browser checks covered navigation, header behavior, pagination, and WPBakery frontend layouts. The installed WPBakery 9.2 package's provenance remains unresolved, and authenticated WPBakery editor verification is deferred.

Native hero and Book editor saves, live widget administration, native Customizer interaction, and browser rendering of the specific widget and footer color corrections remain unverified. Isolated initialization checks do not establish full HTTP header behavior. PHP 7.4 was not tested at runtime. Exact geometry comparisons were unavailable in some checks, and the Previous-link HTTP status and redirect chain were not independently captured. Legacy PHPCS findings remain. The separate Docker environment verified installation and initializer replay. Its Chromium sandbox blocker prevented browser verification.

## License and distribution

Exhibitio is licensed under the GNU General Public License version 2 or later. See [LICENSE](LICENSE) and [THIRD-PARTY-NOTICES.md](THIRD-PARTY-NOTICES.md). The bundled placeholder image is original artwork created by the theme author, licensed under GPL-2.0-or-later, and authorized for redistribution as part of Exhibitio. Commercial plugin packages and credentials belong outside the public repository and theme package.
