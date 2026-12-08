# Optional WPBakery integration

Exhibitio is a free, open-source GPL-2.0-or-later theme. Its native content management and [museum shortcodes](shortcodes-guide.md) work without WPBakery. If you choose to use WPBakery Page Builder, obtain and maintain your own appropriate commercial license directly from [WPBakery](https://wpbakery.com/) and install the official vendor package separately. Exhibitio includes no commercial plugin files or keys, performs no automatic commercial plugin downloads, and does not restrict theme features based on plugin license ownership.

## Mapped elements

The adapter hooks into `vc_before_init` and registers **Exhibitio Exhibitions**, **Exhibitio Events**, and **Exhibitio Publications** under the **Exhibitio** category when `vc_map()` is available. The mappings use the native shortcode renderer.

| Element settings | Behavior defined by the mapping |
| --- | --- |
| Section heading, introductory text, number of items | Display text and an item count of 1–12 |
| Automatic or manual selection | Automatic mode exposes listing choices for Exhibitions and Events, and taxonomy filters for Events and Publications |
| Selected records | Manual mode offers ordered autocomplete by title or ID. The lookup requires permission to edit posts and accepts published, non-password-protected records of the correct type. |
| Display controls | Toggle images, descriptions, and the View All button. Supply a custom label when the button is shown. |

Exhibitio also restores its classic page template when WPBakery selects its recognized blank layout on a Page or the front page. The mapper and template behavior are defined in the [integration source](../inc/integrations/museum-wpbakery.php) and [theme bootstrap](../functions.php).

## Verification status

All three native shortcodes passed runtime tests with WPBakery inactive. Element registration and autocomplete passed API stub testing. Live backend and frontend editor behavior, settings persistence, and builder-specific row layout combinations await verification with an official vendor package. If you use the builder, preview changes on a disposable copy before depending on those workflows on a live site.
