# Upgrade, migrate, and roll back

## Upgrade from Exhibitio 1.0.0

1. Back up the database and the theme directory together. Restore them on a disposable site and verify that the original theme and data load.
2. Review your current permalink structure, Page slugs and child paths, plugin-owned content types, and any rewrites or redirects that affect Books or museum content.
3. Upload the official 1.1.0 ZIP through **Appearance → Themes → Add New → Upload Theme** and choose to replace the existing theme. Keep the folder named `exhibitio`.
4. Verify existing Book IDs, metadata, retailer links, Pages, menus, hero slides, widgets, Customizer settings, and stored builder markup. Preview archive and detail templates. A label change to Publications leaves existing `book` records in place.
5. Leave canonical route options at their prior values until you have checked URL ownership.

## Activate canonical routes

The default Publications base is `/books/`. Exhibitions and Events use query-based archives by default. With pretty permalinks enabled, the canonical options permit:

| Option | Canonical destinations |
| --- | --- |
| `exhibitio_publications_canonical` | `/publications/` and publication detail URLs |
| `exhibitio_exhibitions_canonical` | `/exhibitions/`, views `permanent`, `special`, `upcoming`, and `past`, and exhibition detail URLs |
| `exhibitio_events_canonical` | `/events/`, its `past` view, and event detail URLs |

Inventory root Pages, child paths, custom rewrites, and competing plugin routes. Exhibitions and Events defer to an existing root Page or Post and to competing route matches. Resolve Publications conflicts explicitly before enabling its rewrite base. The switches leave existing content in place. Move a conflicting Page only after confirming its destination, preserving its ID and content, and obtaining site-owner approval. Review inbound links. A path that becomes an archive cannot also redirect to its former Page.

Run the appropriate commands against the **verified disposable copy** first, from its WordPress site shell. Apply only the reviewed options to the live site afterward.

```sh
wp option update exhibitio_publications_canonical 1
wp rewrite flush
wp option update exhibitio_exhibitions_canonical 1
wp option update exhibitio_events_canonical 1
```

The soft rewrite flush is for the Publications change. The other two options use query routing and do not need their own flush. Verify archive, detail, pagination, filter, and feed URLs as applicable, the three public REST post type endpoints, and expected 404s. Verify supported legacy Books archive, published detail, pagination, and feed redirects. Update approved menu, hero, and builder links separately.

```mermaid
flowchart TD
    Backup["Verify restorable backup"] --> Upgrade["Upgrade a disposable copy"]
    Upgrade --> Audit["Audit Pages, permalinks, and plugin routes"]
    Audit --> Decision{"Namespace available?"}
    Decision -->|Yes| Enable["Enable the reviewed option"]
    Decision -->|No| Resolve["Preserve default routing or resolve the conflict"]
    Enable --> Verify["Verify archive, detail, and legacy links"]
    Verify --> Rollback["Restore prior options and flush Publications if needed"]
```

## Roll back

For a routing reversal, restore each option’s previous value or delete it if it was previously absent. Soft-flush rewrites once if you changed the Publications option. Reverse any approved Page moves and manual reference changes separately, then verify the former URLs. Redirects may already be cached by clients, so check with a fresh browser session or an HTTP client.

For a full theme rollback, restore the matching 1.0.0 theme files and database backup. This returns the database to the backup point, so preserve any content entered after the backup before rolling back. Recheck Pages, Books, navigation, and the homepage. See [installation](installation.md) for the official package and checksum.
