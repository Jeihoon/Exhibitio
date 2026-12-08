# Exhibitio 1.1.0 documentation

Exhibitio is a classic WordPress theme for museums, galleries, and cultural publishers. These guides cover the published 1.1.0 implementation.

| Guide | Use it to |
| --- | --- |
| [Installation](installation.md) | Download, verify, activate, and configure a new site |
| [User guide](user-guide.md) | Build pages, menus, widgets, and the homepage hero |
| [Customizer guide](customizer-guide.md) | Configure typography, colors, branding, header, and footer |
| [Publications](publications-guide.md) | Manage Books, catalog metadata, covers, and PDF downloads |
| [Exhibitions](exhibitions-guide.md) | Publish permanent and special exhibitions and manage their lifecycle |
| [Events](events-guide.md) | Schedule events, manage registration, and link museum records |
| [Shortcodes](shortcodes-guide.md) | Configure automatic or manual content listings |
| [WPBakery integration](wpbakery-integration.md) | Understand optional element mappings, licensing, and verification limits |
| [Theme architecture](theme-architecture.md) | Follow the theme’s boot, query, and rendering paths |
| [Upgrade and rollback](upgrade-guide.md) | Upgrade from 1.0.0 and cut over canonical URLs safely |

## Two README audiences

The [public repository README](../README.md) presents the Meridian portfolio and links to these guides. Its eight original screenshots show the v1.0.0 demonstration. The README inside the installable ZIP serves administrators and focuses on installation, compatibility, migration, and licensing. It does not link to repository-only galleries or guides.

When synchronizing a future release, overlay approved runtime files while explicitly excluding the ZIP’s root README from that copy step. Review and update the public README separately. Preserve existing approved images and guide links, then validate relative references against the public tree. Use the release ZIP as the inventory for runtime code. Review repository documentation and archive documentation as separate deliverables.

See the [release history](../CHANGELOG.md) for features and verified scope, and the [development guide](../DEVELOPMENT.md) for local tooling.
