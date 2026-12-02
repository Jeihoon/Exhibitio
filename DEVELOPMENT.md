# Exhibitio development

## Prerequisites

Use Git, [Local](https://localwp.com/), Composer, Node.js 26 with npm, and a WordPress installation you can use for development. The theme declares WordPress 6.5 and PHP 7.4 minimums. The recorded LocalWP baseline used WordPress 7.1.5 and PHP 8.3.37. PHP 7.4 was checked statically.

## Set up WordPress

1. Create and start a disposable Local site. Open its site folder and locate `app/public/wp-content/themes`.
2. Copy the production theme there as `exhibitio`, or link the checkout as that directory for local development. Check that the destination is free before copying or linking.
3. Activate **Exhibitio** under **Appearance → Themes**. Follow the setup instructions for optional WPBakery features only if you have an official vendor package.

From the checkout root on a system that supports symbolic links:

```sh
# Set LOCALWP_PUBLIC to your site's app/public directory.
test -d "${LOCALWP_PUBLIC:?Set the Local site public directory}/wp-content/themes" &&
  test ! -e "$LOCALWP_PUBLIC/wp-content/themes/exhibitio" &&
  test ! -L "$LOCALWP_PUBLIC/wp-content/themes/exhibitio" &&
  ln -s "$(pwd -P)" "$LOCALWP_PUBLIC/wp-content/themes/exhibitio"
```

Use **Open Site Shell** in Local and run `php --version` to confirm which PHP installation is active. Put the intended PHP on `PATH` when running Composer and PHP validation.

## Install dependencies and validate

```sh
composer install
npm ci
npx playwright install chromium

git ls-files -z -- '*.php' | xargs -0 -n1 php -l
git ls-files -z -- '*.js' | xargs -0 -n1 node --check
composer run lint:phpcs:summary
composer run lint:phpcs
```

The syntax commands cover tracked files. Check new files separately before staging. Review PHPCS findings independently of syntax or browser results.

## Browser testing

Set `EXHIBITIO_BASE_URL` to an explicit HTTP or HTTPS origin for the test site. The smoke suite navigates to the root homepage. For a Local HTTPS site, trust its certificate through the operating system. Keep Chromium sandboxing and HTTPS certificate verification enabled.

```sh
EXHIBITIO_BASE_URL="https://your-local-site.local" npx playwright test
EXHIBITIO_BASE_URL="https://your-local-site.local" npm run test:e2e:smoke
```

The suite defines seven viewport projects. Check visual output as well as assertions. Reports, traces, and failure screenshots remain local. Review them before sharing.

## Git workflow and rollback

Read [AGENTS.md](AGENTS.md), confirm the authorized scope, review each diff, and stage explicit paths.

```sh
git status --short --branch
git diff
git diff --cached --stat
git diff --cached --check
```

For an approved rollback that preserves history, inspect the affected commit with `git show COMMIT_SHA`, then use `git revert COMMIT_SHA`. Review and save any needed uncommitted changes before restoring individual paths.

## Production packaging

Build the ZIP from the reviewed production allowlist. Use a single `exhibitio/` root with `style.css`, `functions.php`, `index.php`, and both license notices. Keep documentation for developers, dependencies, tests, screenshots, fixtures, database extracts, credentials, commercial plugins, and generated reports out of the production package. Verify the archive against its approved file inventory and checksums. Use a separate disposable site for installation testing.
