# Included PHP files

`functions.php` loads every `.php` file in these directories (alphabetically). Files only declare functions and register hooks, so the order between files does not matter. A missing directory is skipped.

```text
inc/
├── blocks/         Block registration, allowed blocks, categories and core block filters
├── functions/      Helpers that return values (no output)
├── hooks/          Filters and actions (Open Graph, comments, security, SVG uploads, ...)
├── post-layouts/   Custom post types and taxonomies
├── setup/          Theme setup, asset loading, widgets, Customizer, Theme Settings
├── shortcodes/     Shortcodes
└── template-tags/  Functions that print markup for templates
```

## Conventions

- One function (plus the hook that registers it) per file. The file name matches the function name without the `jaws_` prefix, e.g. `jaws_print_posted_on()` lives in `template-tags/print-posted-on.php`.
- Prefix every global function, hook name and handle with `jaws` (PHPCS enforces this).
- Use named functions for hooks so they can be removed with `remove_filter()` / `remove_action()`.
- Escape on output. Functions that return markup document whether it is already escaped.
