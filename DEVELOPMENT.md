# Exhibitio development

Use [Local](https://localwp.com/) for day-to-day WordPress development.

## Prerequisites and Local setup

- Git, Composer, Node.js 26 with npm, and Local with PHP 8.3 for development.
- The theme declares WordPress 6.5 and PHP 7.4 as minimums. The recorded development baseline used WordPress 7.1.5 and PHP 8.3.37. The PHP 8.3 run and static compatibility checks do not establish runtime coverage on PHP 7.4.
- WPBakery is optional for basic theme development. Use a trusted, separately obtained copy when working on builder-specific features.

Create and start a disposable Local site. In Local, open its site folder and locate `app/public/wp-content/themes`. Link the checkout into that directory as `exhibitio`, then activate **Exhibitio** under **Appearance → Themes**. From the checkout root, the link command is:

```sh
# Set LOCALWP_PUBLIC to the absolute path of your site's app/public directory.
test -d "${LOCALWP_PUBLIC:?Set the Local site public directory}/wp-content/themes" &&
  test ! -e "$LOCALWP_PUBLIC/wp-content/themes/exhibitio" &&
  test ! -L "$LOCALWP_PUBLIC/wp-content/themes/exhibitio" &&
  ln -s "$(pwd -P)" "$LOCALWP_PUBLIC/wp-content/themes/exhibitio"
```

Use Local's **Open Site Shell** for the site, then run `command -v php` and `php --version`. Use that executable for Composer and PHP validation. The bundled location varies by OS, architecture, and selected PHP version. The snippets below use Git Bash or a POSIX shell.

## Workflow and validation

Open the checkout in VS Code. Keep Local and the browser open for visual checks. Give Codex a focused task and have it read [AGENTS.md](AGENTS.md) before editing. Review its proposed scope, inspect the diff for each change, and record which checks were actually run.

From the repository root, with the intended PHP on `PATH`:

```sh
php_bin="$(command -v php)"
composer_bin="$(command -v composer)"
"$php_bin" --version
node --version
"$php_bin" "$composer_bin" install
npm ci
npm exec -- playwright install chromium

git ls-files -z -- '*.php' | xargs -0 -n1 "$php_bin" -l
git ls-files -z -- '*.js' | xargs -0 -n1 node --check
"$php_bin" "$composer_bin" run lint:phpcs:summary
"$php_bin" "$composer_bin" run lint:phpcs
```

These Composer examples use a PHP-script launcher or PHAR. If your installation uses a shell or batch wrapper, run Composer through that wrapper with the selected Local PHP on `PATH`.

The lint commands above cover tracked PHP and JavaScript files. Check new files explicitly before staging. PHPCS findings require review separately from syntax and browser results.

Set EXHIBITIO_BASE_URL to your local WordPress site origin and trust the Local certificate through your OS. Keep certificate verification and Chromium sandboxing enabled.

```sh
export EXHIBITIO_BASE_URL="https://your-local-site.local"
npm run test:e2e:smoke
npm run test:e2e:smoke -- --project=chromium-mobile-390x844 --project=chromium-mobile-360x800
```

The recorded LocalWP baseline passed all seven viewports. Inspect screenshots as well as assertions. Test results and the HTML report are written to ignored directories.

## Git checkpoints and production packaging

Review and stage explicit paths. Keep documentation, infrastructure, and theme changes in separate commits when they can be reviewed independently.

```sh
git status --short --branch
git diff
git diff --cached --stat
git diff --cached --check
```

To undo an approved committed change while preserving history, review it with `git show COMMIT_SHA` and run `git revert COMMIT_SHA` using the actual hash. For uncommitted work, inspect the diff and save anything needed before restoring individual paths.

Build production packages from the reviewed runtime allowlist. Exclude development tooling, tests, fixture code and media, vendor and npm dependencies, Git metadata, and generated reports. Keep credentials, private overrides, backups, database exports, and commercial plugin packages outside source control. A personal LocalWP site path, socket, or credential belongs in local setup only. Use a disposable site for test data and review screenshots and traces before sharing them.
