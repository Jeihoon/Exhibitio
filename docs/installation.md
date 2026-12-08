# Install Exhibitio

## Requirements

The theme requires WordPress 6.5 and PHP 7.4 or later. Exhibitio 1.1.0 was verified on WordPress 6.5 with PHP 7.4.30 and 8.3.37, and on WordPress 7.1.5 with PHP 8.3.37. Choose a currently supported PHP patch release compatible with the rest of your site. [PHP support schedule](https://www.php.net/supported-versions.php)

## Download and activate

1. Download `exhibitio-1.1.0.zip` and its `.sha256` file from the [official 1.1.0 release](https://github.com/Jeihoon/Exhibitio/releases/tag/v1.1.0). The packaged ZIP has the `exhibitio/` theme root.
2. Save both files in one directory and verify the package.

   ```sh
   shasum -a 256 -c exhibitio-1.1.0.zip.sha256
   ```

   On systems with GNU coreutils, use `sha256sum -c exhibitio-1.1.0.zip.sha256`. The approved digest is `901e3bb59d9177c8fbe8c7d30388131816fafd2a6c2545efdccfa9d79d96bd25`.

3. In WordPress, go to **Appearance → Themes → Add New → Upload Theme**. Choose the ZIP, install it, and activate **Exhibitio**.
4. Open the homepage and a standard Page. Check that the header and footer display, then assign menus, widgets, and branding following the [user guide](user-guide.md) and [Customizer guide](customizer-guide.md).

Exhibitio works with an empty site and with WPBakery inactive. Museum records and the Meridian demonstration are separate from the package. If you choose WPBakery, obtain and maintain your own appropriate license from the [official vendor](https://wpbakery.com/) and install it separately. See [integration and verification limits](wpbakery-integration.md).

Use the [upgrade and rollback guide](upgrade-guide.md) when replacing an existing installation. Canonical museum routes are an optional post-installation step.
