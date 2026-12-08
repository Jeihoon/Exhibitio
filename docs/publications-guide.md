# Publications guide

The **Publications** menu uses the existing `book` post type. Existing Books remain in place with their IDs, metadata, and retailer links.

## Create a publication

1. Open **Publications → Add New Publication**. Enter a title and description, and assign a **Publication Cover** using the featured-image control.
2. Choose a **Publication Type** taxonomy term for archive and shortcode filtering. The **Literary format** field is separate and retains the older Book formats.
3. In **Publication Details**, enter the subtitle, author or editor, literary format, publication language, publisher, release date, ISBN, page count, and availability as needed.
4. Set a **Publication status** of Published, Coming Soon, or Currently Writing as appropriate. If entering a price, use a valid three-letter currency code. This metadata is distinct from the WordPress publication state.
5. Add an optional public PDF and retailer purchase or reading links. Use a PDF attachment from the Media Library and confirm that it is suitable for public download. Preview links and metadata before publishing.

Use a real calendar date, a valid ISBN-10 or ISBN-13 checksum when entering an ISBN, and a positive whole number for page count. A detail page can show up to three related publications when other published items share publication types.

## Find and feature records

The archive defaults to the Books namespace. The responsive grid orders publications by menu order, then newest publication post date first. Use the Publication Type filter on the archive or supply a taxonomy slug or ID to the shortcode. The WordPress REST base remains `book`.

```text
[exhibitio_publications heading="Collection guides" filter="museum-guides" count="4"]
```

See [shortcode options](shortcodes-guide.md) and [canonical route migration](upgrade-guide.md) before changing public links to the Publications namespace.
