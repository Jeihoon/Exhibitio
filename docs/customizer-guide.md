# Customizer guide

Open **Appearance → Customize → Exhibitio Options**. Preview a representative homepage, detail page, and mobile viewport before publishing settings. Use WordPress’s own menus and widgets screens to assign content to the theme’s locations.

## Colors and typography

| Section | Controls and defaults |
| --- | --- |
| Colors | Main color `#373e43` and accent color `#503AA8` |
| Typography | Body and shared H1–H6 Google Fonts, initially Jost and Playfair Display |
| Body and H1–H6 | Individual size, color, and weight controls. Allowed sizes are 8–120px and weights are 100–900 in steps of 100. Default sizes for Body, H1, H2, H3, H4, H5, H6 are 17, 48, 40, 32, 26, 22, 18px. Body starts at weight 400 and `#7b7e86`. Headings start at weight 700 and `#373e43`. |

Preview type size on a publication title, an article, and a small screen. Check contrast for text, links, and buttons against the selected backgrounds.

## Header and top bar

- **Header:** Sticky mode and transparent homepage mode are off by default. Enable transparent mode for a static homepage with a valid native hero. Choose the default, sticky, and transparent logos. Set a logo width and horizontal and vertical padding. The registered controls default to 160px and zero padding, with input ranges of 60–400px for width and 0–60px for padding. **Display Search** defaults to on.
- **Ticket Button:** Set **Button Text** and **Button URL** for a real destination. The default text is **Ticket & Admission** and the default URL is `#`.
- **Top Bar:** Select both device groups, desktop only, mobile only, or hidden. The default is both. Set background, text, link, and link-hover colors separately. Put the content itself in the **Top Bar** widget area.
- **Off-Canvas Panel:** Choose the drawer logo and enter public address, phone, email, and Facebook, Twitter, Instagram, and YouTube URLs where appropriate. Assign menu links through **Appearance → Menus**.

## Footer

**Footer Colors** includes background color and optional background image, overlay color and opacity (0–100%), background position, title and text colors, and link and hover colors. The registered overlay opacity default is 65%. Positions are Center, Top, Bottom, Left, and Right. Enter copyright text using `{year}` and `{site_name}` if you want those values filled automatically.

Widget contents are edited in **Appearance → Widgets**. Check the footer on a short Page and a long archive to review layout and text contrast. See the [Customizer source](../inc/customizer/customizer.php) for registered settings and controls.
