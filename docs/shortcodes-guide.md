# Museum shortcodes

Add a **Shortcode** block to a Page or paste a shortcode into supported classic editor content. Each instance renders independently using the same display components as the archives. Native shortcodes work with WPBakery inactive.

| Shortcode | Default heading | Default view | Default link label |
| --- | --- | --- | --- |
| `exhibitio_exhibitions` | Current Exhibitions | `current` | View All Exhibitions |
| `exhibitio_events` | Upcoming Events | `upcoming` | View All Events |
| `exhibitio_publications` | Publications | `all` | View All Publications |

## Complete attribute reference

| Attribute | Default | Supported values and behavior |
| --- | --- | --- |
| `heading` | By shortcode, above | Plain text. Use `heading=""` to hide the visible heading. |
| `intro` | Empty | Plain text displayed before the records. |
| `count` | `3` | Numeric strings are clamped to 1–12. Nonnumeric input falls back to 3. Applies to either selection mode. |
| `view` | By shortcode, above | Exhibitions accept `current`, `permanent`, `special`, `upcoming`, and `past`. Events accept `upcoming` and `past`. Publications accept `all`. Unrecognized values fall back to the default. Used for automatic selection. |
| `filter` | Empty | In automatic mode, one Event Category or Publication Type slug or positive term ID. An unknown term produces an empty list. Leave this empty for Exhibitions, which use `view`. |
| `selection` | `automatic` | Set to `manual` to choose record IDs. Other values use automatic selection. |
| `ids` | Empty | Comma-separated positive WordPress post IDs for manual selection. The parser examines the first 50 entries, removes duplicates, and rejects a list longer than 1,000 characters. Display order follows the supplied IDs up to `count`. |
| `show_image` | `yes` | Show record images. |
| `show_description` | `yes` | Show record descriptions. |
| `show_view_all` | `yes` | Show the archive link. |
| `view_all_label` | By shortcode, above | Plain-text archive link label. An empty value uses the default. |

For the three `show_*` attributes, `yes`, `true`, `1`, and `on` enable the option, case-insensitively. Other values, including `no`, disable it.

Only published, non-password-protected records of the requested type are shown. Manual selection ignores automatic taxonomy, lifecycle, and scheduling filters. The archive link uses the site’s active route configuration and carries the applicable automatic listing or taxonomy filter. The combined current Exhibitions view and manual selections link to the general archive.

## Examples

Show current special shows first and fill remaining positions with open permanent exhibitions.

```text
[exhibitio_exhibitions heading="Now on view" intro="Explore our current galleries." view="current" count="4" view_all_label="Browse exhibitions"]
```

List upcoming and ongoing workshops from the Workshops category and omit record images. Replace the filter slug if your site uses a different one.

```text
[exhibitio_events heading="Museum workshops" view="upcoming" filter="workshops" count="6" show_image="no"]
```

Feature three publications in a specific order. Replace the sample IDs with published publication IDs on your site.

```text
[exhibitio_publications heading="From the catalog" selection="manual" ids="42,17,23" count="3" show_description="no" show_view_all="no"]
```

If a list is empty, verify that the records are published and public, confirm their post type, and check the term slug or dates in automatic mode. See the [shortcode source](../inc/blocks/museum-components.php) for query and rendering details.
