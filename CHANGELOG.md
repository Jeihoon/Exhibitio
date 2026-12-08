# Exhibitio 1.1.0 — Museum Content Management

Exhibitio adds native tools for managing museum publications, exhibitions, and events from WordPress.

## Publications

- Extend the Book catalog with a publication type taxonomy, bibliographic metadata, covers, and PDF attachments.
- Browse a responsive Publications grid and individual records. Existing Books, metadata, and retailer links remain supported.

## Exhibitions

- Manage Permanent and Special Exhibitions with automatic lifecycle classification and current, upcoming, and past listings.
- Browse one exhibition per row in the editorial archive. Individual exhibition pages can show related publications and events.

## Events

- Schedule timed and all-day events with admission and registration information.
- Classify events automatically as upcoming, ongoing, or completed. Handle canceled and postponed events, browse chronological listings, and link to related exhibitions and publications.

## Dynamic components

Add `[exhibitio_exhibitions]`, `[exhibitio_events]`, or `[exhibitio_publications]` to WordPress content.

## Layout and metadata

Desktop split navigation wraps long labels without horizontal overflow. Page banners and final sections meet the header and footer without automatic gaps. Intentional internal spacing and horizontal gutters are preserved. Event schedule validation rejects malformed inputs while preserving saved metadata.

## Installation, upgrade, and routing

Upload `exhibitio-1.1.0.zip` through WordPress. Back up theme files and the database before upgrading from 1.0.0. See the [installation, migration, and rollback instructions](README.md#upgrade-and-rollback).

Publications, Exhibitions, and Events offer opt-in canonical archives and detail URLs. Review existing Page conflicts before enabling each namespace. Publications supports legacy Books redirects after canonical cutover.

## Verified compatibility

The declared minimums are WordPress 6.5 and PHP 7.4. Tests ran on WordPress 6.5 with PHP 7.4.30 and 8.3.37, and on WordPress 7.1.5 with PHP 8.3.37. Fresh install, 1.0.0 upgrade and rollback, trusted HTTPS, native shortcodes with WPBakery inactive, and the standard and showcase regression suites passed. Use a patch release from a [currently supported PHP branch](https://www.php.net/supported-versions.php) in production. PHP 8.3 is the verified supported branch.

## Optional WPBakery integration

Exhibitio is a free, open-source theme distributed under GPL-2.0-or-later. WPBakery Page Builder is an optional, separately licensed commercial plugin. Clients and users who choose it must obtain and maintain their own appropriate license directly from [WPBakery](https://wpbakery.com/) and install the official vendor package separately.

Exhibitio works without WPBakery. Its optional Exhibitions, Events, and Publications elements register only when the required plugin API is available. The theme contains no commercial plugin files or license keys, performs no automatic commercial plugin downloads, and does not gate theme functionality on license ownership.

Native shortcode functionality was verified independently of WPBakery. Element registration and autocomplete passed API stub testing. Live WPBakery editor compatibility remains pending verification with an official vendor package.
