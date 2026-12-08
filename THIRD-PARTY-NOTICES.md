# Third-party notices

## Bundled assets

### Bootstrap 4.4.1

Exhibitio bundles Bootstrap CSS at `assets/css/bootstrap.min.css`. The existing CSS banner identifies the release and its MIT license. The full [upstream license for 4.4.1](https://raw.githubusercontent.com/twbs/bootstrap/v4.4.1/LICENSE) follows.

```text
The MIT License (MIT)

Copyright (c) 2011-2019 Twitter, Inc.
Copyright (c) 2011-2019 The Bootstrap Authors

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in
all copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
THE SOFTWARE.
```

### First-party artwork

The file `assets/images/placeholder.jpg` is original artwork created by Mohammad Amin Rahnama, the Exhibitio theme author. It displays the word “Exhibitio” on a gray background and serves as a fallback image for blog cards, related posts, and the Exhibitio Recent Posts widget when a featured image is unavailable.

The artwork is licensed under GPL-2.0-or-later. The author has explicitly authorized its redistribution as part of Exhibitio, including its public source repository and installable theme package.

## Externally loaded assets

| Dependency | Delivery and attribution |
| --- | --- |
| **Swiper** | CSS and JavaScript are loaded from jsDelivr through `swiper@10` URLs. The WordPress enqueue label is `10.3.1`. The URL selects the major release line. Swiper is MIT-licensed, with copyright credited to Vladimir Kharlampidi in the [10.3.1 upstream license](https://raw.githubusercontent.com/nolimits4web/swiper/v10.3.1/LICENSE). |
| **Font Awesome Free 6.4.0** | CSS and webfonts are served through cdnjs. Credit to Fonticons, Inc. The [6.4.0 upstream notice](https://raw.githubusercontent.com/FortAwesome/Font-Awesome/6.4.0/LICENSE.txt) specifies MIT for code, SIL OFL 1.1 for fonts, and CC BY 4.0 for icons packaged as SVG or JavaScript. |
| **Google Fonts** | The theme requests fonts through the Google Fonts CSS API. No font files or versions are bundled. The upstream [Jost](https://raw.githubusercontent.com/google/fonts/main/ofl/jost/OFL.txt), [Roboto](https://raw.githubusercontent.com/google/fonts/main/ofl/roboto/OFL.txt), and [Playfair Display](https://raw.githubusercontent.com/google/fonts/main/ofl/playfairdisplay/OFL.txt) notices credit their respective project authors and specify SIL OFL 1.1. Additional Customizer families have their own upstream notices. Verify the terms for each exact font release before redistributing it. |

The theme uses WordPress's registered jQuery dependency. Development packages and integration images are referenced in their manifests and are excluded from the production theme package. WPBakery is an optional external plugin. Keep its commercial packages, license keys, and credentials outside the public repository and production package.
