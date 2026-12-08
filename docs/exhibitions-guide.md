# Exhibitions guide

Use **Exhibitions** to manage permanent galleries and date-limited programs. Listings use one editorial row per exhibition.

## Create and publish

1. Add an exhibition and complete its title, content or excerpt, and featured image. Add the subtitle, gallery or location, and curator where relevant.
2. Set **Exhibition type** in the details box. A **Permanent Exhibition** accepts an optional opening date and no closing date. A **Special Exhibition** requires an opening and a closing date, with closing on or after opening.
3. Add a banner attachment ID and optional comma-separated gallery attachment IDs. Edit image alternative text and captions in the Media Library.
4. Select an admission type, and add admission information, a ticket or reservation URL, and visitor information as appropriate.
5. Link related publications and related exhibitions with comma-separated post IDs or the title search in the exhibition editor. Add events from the [event editor](events-guide.md) by selecting the exhibition there.
6. Preview the detail page and the archive, then publish.

## Lifecycle and display

The site timezone determines the current calendar date. A record with a future opening date is upcoming. An open permanent exhibition is ongoing. A special exhibition is current through its closing date, then past. The main archive previews permanent, current special, and upcoming listings and links to past exhibitions. Visitors can open each dedicated listing.

```text
[exhibitio_exhibitions heading="On view now" view="current" count="3"]
```

The combined shortcode view shows current specials first and fills remaining positions with open permanent exhibitions. Use `view="special"` for current specials only. See [shortcode options](shortcodes-guide.md) and [route migration](upgrade-guide.md).
