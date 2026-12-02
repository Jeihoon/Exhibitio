# Exhibitio

Exhibitio is a classic WordPress theme by **Amin Rahnama** for museums, galleries, exhibitions, and cultural publishers. It gives structured editorial content, collections, and publications a consistent presentation on desktop and mobile. The theme uses the WordPress template hierarchy, reusable template parts, and native editor and Customizer controls. WPBakery is an optional extension.

![The fictional Meridian Museum homepage with the Threads of Light hero](docs/screenshots/homepage-hero.png)

## Portfolio case study

**Meridian Museum of Art & Material Culture** is a fictional demonstration. Its exhibitions, publications, and museum articles show how the theme handles a cultural site's navigation and editorial content. The project owner authorized publication of the Meridian artwork, book covers, hero backgrounds, and branding as displayed in these screenshots.

| Desktop | Mobile |
| --- | --- |
| [Exhibitions layout](docs/screenshots/desktop-exhibitions.png) | [Off-canvas navigation](docs/screenshots/mobile-navigation.png) |
| [Blog with sidebar](docs/screenshots/desktop-blog.png) | [Single article](docs/screenshots/mobile-article.png) |
| [Expanded Exhibitions mega menu](docs/screenshots/desktop-mega-menu.png) | [Books archive](docs/screenshots/mobile-books.png) |
| [Four-column museum footer](docs/screenshots/desktop-footer.png) | |

![Exhibitions page with alternating gallery photographs and editorial sections](docs/screenshots/desktop-exhibitions.png)

<details>
<summary>More desktop, mobile, and feature screenshots</summary>

![Expanded Exhibitions navigation with a gallery image and three groups of links](docs/screenshots/desktop-mega-menu.png)
![Desktop Blog with a two-column post grid and sidebar](docs/screenshots/desktop-blog.png)
![Mobile article with a clear title hierarchy and adjacent-post navigation](docs/screenshots/mobile-article.png)
![Mobile Books archive with publication covers and metadata](docs/screenshots/mobile-books.png)
![Open mobile drawer showing the museum navigation links](docs/screenshots/mobile-navigation.png)
![Desktop footer with museum information, navigation, and fictional contact details](docs/screenshots/desktop-footer.png)

</details>

## Theme features

- Responsive custom header with configurable logo states, sticky mode, optional transparent mode on eligible static homepages, desktop mega menus, mobile off-canvas navigation, search, and a ticket link.
- Native homepage hero slider with editable slides, images, text, overlays, and buttons.
- Books custom post type with a native archive, single-Book template, publication metadata, and optional retailer links.
- Responsive Blog index with sidebar, single-article layout, adjacent-post links, and pagination for the WordPress posts index.
- Customizer controls for branding, typography, and colors. Native widget areas include the top bar, sidebar, and four footer columns. Custom widgets cover recent posts, categories, and social links.
- Keyboard navigation with menu disclosures, Escape dismissal, drawer focus containment, and focus restoration. Targeted fixes address layout overflow, heading hierarchy, and text and button contrast.
- Optional WPBakery frontend rendering through WordPress's content pipeline, including tested nested and stretched rows.

## Stack

PHP and WordPress APIs implement theme setup, templates, metadata, navigation, and widgets. HTML, CSS, and JavaScript provide the presentation and interactions. Bootstrap **4.4.1 CSS** is bundled. Swiper uses the externally loaded **10.x** series, Font Awesome Free **6.4.0** loads from cdnjs, and typography uses Google Fonts. Composer manages development tooling, including PHPCS, WordPress Coding Standards, and PHPCompatibilityWP. Playwright **1.65.1** provides the browser smoke suite.

## Install the theme

1. Download `exhibitio-1.0.0.zip` once the release is published.
2. Open WordPress administration and go to **Appearance → Themes**.
3. Choose **Add New**, then **Upload Theme**.
4. Select the ZIP, install the theme, and activate **Exhibitio**.

The theme ZIP contains the production theme and licensing notices. Meridian content, database exports, uploads, original demonstration artwork, WPBakery, and development tooling are excluded.

## Local development

See [DEVELOPMENT.md](DEVELOPMENT.md) for LocalWP setup, Composer and npm installation, PHP and JavaScript checks, PHPCS, and the Playwright workflow. [AGENTS.md](AGENTS.md) documents the project's development rules and approval boundaries.

## Verified scope and limitations

Local development used WordPress **7.1.5** and PHP **8.3.37**. Verification included PHP and JavaScript syntax checks, responsive Chromium checks, keyboard interaction, and focus management. Targeted tests covered header, Blog and article overflow, metadata and article text contrast, and the hero button's normal, hover, and keyboard-focus states. WPBakery 9.2 frontend rendering was exercised on selected LocalWP pages.

- PHP 7.4 compatibility was checked statically. PHP 7.4 runtime behavior and browser coverage beyond the tested Chromium configurations remain unverified.
- The hero color fallback was emulated in Chrome. The demonstration has no live secondary hero button.
- Legacy PHPCS findings remain. The tested interactions and contrast checks do not constitute a full accessibility or security audit.
- WPBakery is optional and external. Local integration tests do not establish the installed package's authenticity. Obtain an official vendor package before deployment with WPBakery. Authenticated editor behavior remains unverified.
- The Meridian demonstration content and uploads are separate from this theme.

## License

Exhibitio is GPL-2.0-or-later. See [LICENSE](LICENSE), [THIRD-PARTY-NOTICES.md](THIRD-PARTY-NOTICES.md) for Bootstrap and external dependency attribution, and [readme.txt](readme.txt) for the theme's release metadata.
