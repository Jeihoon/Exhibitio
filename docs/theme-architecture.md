# Theme architecture

Exhibitio is a classic WordPress theme. The [bootstrap](../functions.php) loads setup, menu metadata and walkers, Customizer settings, content models, editor metaboxes, widgets, the hero, and the optional WPBakery integration. WordPress selects a root template for the request.

```mermaid
flowchart TD
    Boot["functions.php"] --> Setup["Theme setup, menus, assets, and widgets"]
    Boot --> Models["Museum post types, metadata, and routing"]
    Boot --> Customize["Customizer and editor controls"]
    Request["WordPress request"] --> Route["Main query and template hierarchy"]
    Models --> Route
    Route --> Templates["Page, archive, and detail templates"]
    Customize --> Templates
    Templates --> Parts["Reusable rows, cards, hero, header, and footer"]
```

| Area | Location and responsibility |
| --- | --- |
| Setup | [inc/setup.php](../inc/setup.php) registers WordPress theme support and menu locations and handles frontend assets. |
| Content | [inc/post-types/](../inc/post-types/) registers models, validates metadata, and controls archives or optional route matching. [inc/admin/](../inc/admin/) provides editor controls. |
| Presentation | Root templates select layouts and [template-parts/](../template-parts/) contains shared markup. [assets/](../assets/) holds frontend styles and interactions. |
| Site settings | [inc/customizer/](../inc/customizer/) defines persisted theme settings and computed styling. [inc/widgets/](../inc/widgets/) registers sidebar, top-bar, and footer widget areas. |
| Native components | [museum-components.php](../inc/blocks/museum-components.php) registers shortcode handlers, bounds queries, establishes per-instance headings, and restores the caller’s post context. |
| Optional builder adapter | [museum-wpbakery.php](../inc/integrations/museum-wpbakery.php) maps the existing shortcode attributes when the required API is available. |

## Data model and ownership

| Admin content | Post type | Taxonomy | Detail and archive templates |
| --- | --- | --- | --- |
| Publications | `book` | `publication_type` | `single-book.php`, `archive-book.php` |
| Exhibitions | `exhibit` | `exhibition_type` | `single-exhibit.php`, `archive-exhibit.php` |
| Events | `event` | `event_category` | `single-event.php`, `archive-event.php` |

WordPress stores post content and relationships in its standard post, metadata, and taxonomy tables. Existing Book IDs and metadata keys are retained. Exhibitions and Events defer registration if their post type or taxonomy is already owned by another component. The hero uses `_hero_slides` metadata on the static front Page.

```mermaid
flowchart LR
    Native["WordPress Shortcode block"] --> Handler["Native shortcode renderer"]
    Adapter["Optional WPBakery mapping"] --> Handler
    Handler --> Options["Normalize attributes and bound selections"]
    Options --> Query["Query published records"]
    Query --> Markup["Shared archive cards and rows"]
```

Event schedules convert local input into UTC timestamps for comparisons. Exhibition lifecycles use calendar dates in the site timezone. Canonical routing and legacy links are covered in the [upgrade guide](upgrade-guide.md).
