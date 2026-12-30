# AGENTS.md

## Repo state (the key thing to know)
- WordPress theme "Frutiger Aero", currently **v2.0.0-dev mid-migration** from a classic Underscores (`_s`) theme (v1.4.1) to a block theme. `theme.json` (v3), `templates/*.html`, and `parts/*.html` are WIP and coexist with the full classic PHP template tree and `inc/`.
- WordPress resolves block templates before PHP ones, so edits to root `*.php` templates are mostly inert on the front end; make equivalent changes in `templates/` or `parts/`.
- `style.css` is still classic `_s` CSS (no `wp-block-*` rules); block colors/spacing/typography come from `theme.json`.
- Known hybrid gaps: `parts/footer.html` hardcodes credits (ignores the `frutiger_aero_show_footer_credit` Customizer option) and omits the `sidebar` that `footer.php` renders.
- `diff.txt` and `assets/css/theme.css` (stub comment) are untracked; neither is loaded by the theme.

## Commands & verification
- No test suite, CI, lockfiles, or installed `vendor/` / `node_modules/`. Verify directly with `php -l <file>` and `node -e 'JSON.parse(require("fs").readFileSync("theme.json"))'`; linters require `npm install` and `composer install` first.
- After any `style.css` edit, run `npm run compile:rtl` to regenerate `style-rtl.css` (`functions.php` declares `rtl` => `replace`). Keep the theme header block identical in both files.
- Other scripts: `npm run lint:js`, `npm run bundle`; `composer lint:php`, `composer lint:wpcs`, `composer make-pot`.
- `npm run watch` / `compile:css` / `lint:scss` point at `sass/`, which does not exist — edit `style.css` directly.

## Stale `_s` scaffolding (don't trust blindly)
- `phpcs.xml.dist` still enforces text domain `_s`, global prefix `_s`, `minimum_supported_wp_version` 4.5, and `testVersion` 5.6-, while the theme uses `frutiger-aero` / `frutiger_aero_`, requires WP ≥ 6.6 and PHP ≥ 7.4. `composer lint:wpcs` will report mismatches until that config is updated.
- `composer make-pot` writes `languages/_s.pot` instead of the real catalog `languages/frutiger-aero.pot`; `npm run bundle` outputs `../_s.zip` and excludes `README.md` (this repo uses `readme.txt`).

## Metadata & release consistency
- Bump the version in all six places: `FRUTIGER_AERO_VERSION` in `functions.php`, `style.css`, `style-rtl.css`, `readme.txt`, `Project-Id-Version` in `languages/frutiger-aero.pot`, and `package.json`.
- `readme.txt` (not `README.md`) holds WordPress theme metadata and the changelog.

## Runtime quirks
- `frutiger_aero_custom_background()` in `functions.php` appends inline `body` CSS with `!important` via `wp_add_inline_style`: header image → custom background image → default linear gradient over `#9fffc5` (`FRUTIGER_AERO_DEFAULT_COLOR_HEX`), `background-attachment: fixed`. Overriding it requires `!important`.
- Frontend assets: `style.css`, `js/navigation.js`, `js/customizer.js`. Text domain `frutiger-aero`; sidebar ID `sidebar`; PHP functions prefixed `frutiger_aero_`.
