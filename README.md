# JAWS Starter Theme

A classic (PHP template) WordPress starter theme with block editor support, an ACF block and a React block to copy from, and a webpack build based on `@wordpress/scripts`.

More background: [JAWS Docs](https://jaws.justdev.co).

## Requirements

| Tool      | Version                                        |
| --------- | ---------------------------------------------- |
| WordPress | 6.5 or newer                                   |
| PHP       | 8.1 or newer                                   |
| Node.js   | 22.22.2+ (or 24.15+). Run `nvm use` (`.nvmrc`) |
| npm       | 10+                                            |
| Composer  | 2.x (linting, tests, translation template)     |

## Setup

```bash
nvm use
npm run setup        # composer install && npm ci && npm run build
```

### Renaming the theme for a project

Run this once, on a fresh copy, before you make other changes:

```bash
npm run config
```

It asks for a theme name, slug (also the text domain and block namespace), Composer vendor and local URL. Then it replaces `jaws` / `jaws_` / `jaws-` / `jaws/` and the related values across the theme. Review the result with `git diff`, then run `npm run build` and `npm run build:pot`.

## Development

```bash
npm start                                    # webpack in watch mode
WP_URL=https://my-site.local npm run watch   # watch + BrowserSync proxy with live reload
```

`npm run sync` and `npm run watch` proxy the site in `WP_URL` (default `https://jaws.local`, see `bs-config.cjs`). No other environment variables are used.

### Where things go

```text
*.php                 Template hierarchy (index, archive, search, single, page, 404, comments, header, footer)
components/           Template parts (content-*.php, loop.php). Any components/**/*.scss is compiled
                      automatically and any components/**/script.js is bundled automatically.
inc/                  Theme PHP (see inc/README.md)
src/index.js          Front-end entry: src/scss/index.scss + src/js
src/critical.js       Above-the-fold CSS, inlined in <head>
src/editor.js         Block editor only: block styles, variations and filters
src/admin.js          wp-admin CSS
src/blocks/<name>/    Blocks (block.json + render.php + styles). Built to build/blocks/<name>/
src/images/icons/     SVG icons combined into build/images/icons/sprite.svg
src/images, src/fonts Copied to build/ as-is
acf-json/             ACF field groups (ACF's default load/save point)
languages/            Translation template (jaws.pot)
```

## Build

```bash
npm run build        # production build to /build (minified, deterministic)
npm run build:pot    # regenerate languages/jaws.pot
```

- `/build` is **not committed** (it is git-ignored). Run `npm run build` locally or in your deploy pipeline before deploying.
- `/build` is emptied before every build, so deleted sources never leave stale files.
- Build output is deterministic: the same sources always produce byte-identical files. Asset URLs use content-hash versions (`?ver=` from `*.asset.php` and `block.json`) that only change when the file changes.
- `src/scss/components/_components-auto.scss` is generated on every build and git-ignored.

## Production packaging

```bash
npm run build
npm run plugin-zip   # creates jaws-theme.zip with only the runtime files (see "files" in package.json)
```

Upload the zip under **Appearance → Themes → Add New**, or deploy the repository after running `npm run build` (excluding `node_modules` and `vendor`).

## Theme configuration

| What                           | Where / how                                                                                            |
| ------------------------------ | ------------------------------------------------------------------------------------------------------ |
| Colors, spacing, fonts, layout | `theme.json`. Keep `layout.contentSize` in sync with `$content_width` (1142px) in `inc/setup/setup.php` |
| Menus                          | Primary and Footer locations (Appearance → Menus)                                                      |
| Logo                           | Custom logo (Appearance → Customize → Site Identity)                                                   |
| Widget area                    | `sidebar-1`. Display it with `dynamic_sidebar( 'sidebar-1' )` where you need it                        |
| Comments                       | Disabled site-wide (`inc/hooks/disable-comments.php`)                                                  |
| Open Graph tags                | Printed unless an SEO plugin is active. Disable with `jaws_enable_og_tags`                             |
| Header/footer scripts          | Appearance → Theme Settings (needs ACF PRO). See below                                                 |
| Embed player parameters        | `jaws_embed_query_args` filter, e.g. `[ 'rel' => 0 ]`                                                  |
| XML-RPC                        | Disabled in `inc/hooks/security.php`. Remove those lines if you need Jetpack or the mobile apps        |
| SVG uploads                    | Allowed only for users with `unfiltered_html` (`inc/hooks/custom-mime-types.php`)                      |
| Customizer                     | "Additional CSS" and "Homepage Settings" sections are removed (`inc/setup/overrides.php`)              |

### Header and footer scripts

The Theme Settings page stores raw HTML/JS for analytics or verification snippets and prints it unescaped. It is only reachable by users with `manage_options`. Values are only saved for users who also have `unfiltered_html`, which administrators lack on multisite or when `DISALLOW_UNFILTERED_HTML` is set.

## Blocks

Every `src/blocks/*/block.json` is built and then registered automatically by `inc/blocks/blocks.php`.

- **`jaws/callout`** (React): an editor UI in `edit.js`, rendered by `render.php`. `save()` only stores the inner blocks.
- **`jaws/acf-section`** (ACF): rendered by `render.php` from the fields in `acf-json/group_jaws_acf_section.json`. It is only registered while ACF PRO is active.

To add a block, copy one of these folders, change `name`/`title` in `block.json`, then run `npm start`. Blocks in the `jaws/` namespace are always allowed in the inserter.

### Allowed blocks

`inc/blocks/allowed-blocks.php` limits the **post editor** inserter to a curated list of core blocks (synced patterns included), the theme's blocks, and optional plugin blocks (for example WPForms) while that plugin is active. The site and widget editors aren't restricted. Change the list with `jaws_allowed_blocks`, or return `true` to allow everything.

### Icons

Put SVGs in `src/images/icons/`. They are combined into a sprite, which is inlined in the footer and the block editor. Print an icon with `jaws_print_sprite_svg( [ 'icon' => 'arrow' ] )` in PHP, or use `<Icon name="arrow" />` from `src/blocks/utilities/icon.js` in React. Icons are decorative unless you pass a `title`. Restart `npm start` after adding the first icon.

## Plugins

TGM Plugin Activation (wp-admin only, `tgmpa/plugins.php`) lists the theme's plugins. **Required:** ACF PRO, Crop-Thumbnails, EWWW Image Optimizer, Force Regenerate Thumbnails, Permalink Manager Lite, SVG Support. **Recommended:** ACF Extended PRO, All-in-One WP Migration. ACF PRO and ACF Extended PRO are commercial and must be installed manually.

### Optional integrations

- **ACF PRO**: ACF block, Theme Settings page, `jaws_get_acf_fields()`. All ACF calls are guarded.
- **SEO plugins** (Yoast, Rank Math, AIOSEO, SEOPress, The SEO Framework, Slim SEO): the theme's Open Graph output turns itself off.
- **WPForms**: its block is allowed when the plugin is active.

## Lint and test

```bash
npm run lint           # JS, SCSS, Markdown, package.json and PHP (syntax + WordPress Coding Standards)
npm run lint:php       # composer lint: php -l on every file, then PHPCS (WordPress-Extra, -Docs, PHPCompatibilityWP 8.1+)
npm run format         # auto-format JS/SCSS
composer format        # auto-fix PHPCS issues

npm test               # JS unit tests (node --test) + PHP unit tests (PHPUnit + Brain Monkey)
npm run test:smoke     # renders every template through a real WordPress install (see below)
```

### Smoke tests

`npm run test:smoke` runs WP-CLI against a real WordPress install. It loads this theme **for that process only**: it doesn't activate the theme or write to the database. It then renders the home page, a post, a page, a category archive, search (with and without results), a 404 and the theme blocks. It checks for the landmarks, skip link, a single `<h1>`, asset loading, and that the theme raised no PHP notices.

```bash
# WordPress three levels up (wp-content/themes/<theme>) and `wp` on PATH:
npm run test:smoke

# Other installs, or Local (WP-CLI needs Local's MySQL socket):
WP_PATH=/path/to/wordpress \
WP_CLI='php -d mysqli.default_socket=/path/to/mysqld.sock /usr/local/bin/wp' \
npm run test:smoke
```
