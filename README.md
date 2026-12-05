# CWV Minimal Theme

A small classic WordPress theme by Manjeet Ahuja. It is meant to be shown to employers as a readable, accessible starting point with a measured lab report, not as a claim about field Core Web Vitals.

**Design targets:** LCP under 2.5 s, CLS under 0.1, and TBT under 200 ms.

**Lab result on 5 December 2026:** on a local WordPress 7.1.5 site, the homepage mobile median LCP was **902.081 ms** (Lighthouse displayed 0.9 s), CLS was **0**, and TBT was **0 ms**. Desktop and the single post were faster. Every run scored 100 for performance, accessibility, best practices, and SEO. The method, machine, fixture, and all 12 runs are in [`docs/cwv-report.md`](docs/cwv-report.md). Those figures are simulated Lighthouse lab data for that fixture. Field data was not collected.

## Features

- Classic theme with a front-page landing, single posts, pages, archives, a product landing template, and a 404 template.
- Skip link, one `h1` per view, and a primary menu registered as a theme location.
- Open Graph tags, a meta description, and JSON-LD for the organization and for breadcrumbs on singular views.
- `wp-env.json` and `docker-compose.yml` for local WordPress. The lab report itself was collected with Apache, PHP, and WP-CLI.

## Performance techniques in the theme

What the templates and assets actually do:

- Two stylesheets only: the theme `style.css` and `assets/css/main.css`. There is no theme JavaScript and no jQuery.
- The font stack is `system-ui` and other installed UI fonts. The theme does not request a web font.
- The homepage hero is an SVG with `width`, `height`, `decoding="async"`, and `fetchpriority="high"`. It is not lazy-loaded, because Lighthouse identified it as the mobile LCP element.
- Attachment images from `wp_get_attachment_image()` get `loading="lazy"` when they do not already set `fetchpriority="high"`.
- `prefers-reduced-motion: reduce` shortens animations and transitions.

WordPress core still prints global styles, the block-library CSS, and the emoji loader on these pages. That output was included in the Lighthouse runs. On the median homepage mobile run, Lighthouse still marked the two theme stylesheets as render-blocking.

## Accessibility techniques in the theme

- `language_attributes()` on the document element, a viewport meta tag, and a skip link that is hidden until it receives focus.
- `header`, `nav` (with an accessible name), `main`, and `footer` landmarks. Redundant ARIA roles are not added on those elements.
- Section headings are wired with `aria-labelledby`. The front page, posts, pages, archives, the product template, and the 404 view each expose an `h1`.
- The hero image has alternative text. Decorative check icons are `aria-hidden`.
- `:focus-visible` outlines on links, buttons, and `summary`. In-content links keep an underline. The site title, the navigation, and the pill-shaped call to action are presented as their own controls.
- Navigation links use a 2.75 rem minimum height. FAQ answers use native `details` and `summary`, so they work without script.
- `prefers-reduced-motion` is honored.

Lighthouse's accessibility category scored 100 on every recorded run. That score is part of the lab report. It is not a full manual audit.

## Screenshots

Taken from the same local site used for Lighthouse, after the theme edits.

![Homepage at a 1280 by 900 desktop viewport, including the hero, feature list, call to action, and footer](docs/screenshots/home-desktop.png)

![Homepage at a 390 by 844 mobile viewport, with the navigation links stacked under the site title](docs/screenshots/home-mobile.png)

![Single post "Measuring Core Web Vitals in the lab" at desktop width](docs/screenshots/post-desktop.png)

![Product landing page with the benefits list, FAQ, and call to action](docs/screenshots/product-desktop.png)

## Install

The theme directory is `theme/`. WordPress sees it as **CWV Minimal**.

### wp-env

Requires Node, Docker, and `@wordpress/env`.

```bash
npm install -g @wordpress/env
wp-env start
```

`wp-env.json` loads `./theme`. The default site is `http://localhost:8888`. In WP Admin, activate **CWV Minimal**. Create a published page with the slug `contact` so the homepage "Get Started" link resolves, and assign a menu to the Primary location.

This measurement environment had no Docker daemon, so the lab report was not collected with wp-env.

### Docker Compose

```bash
docker compose up -d
```

Compose publishes WordPress on port 8080 and mounts this theme at `wp-content/themes/cwv-minimal`. Finish the browser installer, then activate **CWV Minimal**. The database service is MariaDB 10.11. This path was not the one used for the numbers in `docs/cwv-report.md`.

### Apache, PHP, and WP-CLI

This is the path that produced the report. Versions that were actually running: PHP 8.3.6, Apache 2.4.58, WordPress 7.1.5, WP-CLI 3.0.1, SQLite 3.45.1 via the [SQLite Database Integration](https://wordpress.org/plugins/sqlite-database-integration/) plugin.

```bash
wp core download --path=/var/www/cwv
# Install and copy the plugin's db.copy to wp-content/db.php, then point DB_PATH
# at a SQLite file outside the web root. wp config create --skip-check still
# needs placeholder MySQL constants.
wp core install --path=/var/www/cwv --url="http://127.0.0.1:8080" \
  --title="CWV Minimal" --admin_user=admin --admin_password='replace-me' \
  --admin_email="admin@example.com" --skip-email
ln -sfn /absolute/path/to/theme /var/www/cwv/wp-content/themes/cwv-minimal
wp theme activate cwv-minimal --path=/var/www/cwv
wp rewrite structure '/%postname%/' --path=/var/www/cwv
```

Apache needs `mod_rewrite`, `AllowOverride All`, and a WordPress `.htaccess`. The report's fixture was:

- Tagline: "A lightweight WordPress theme focused on Core Web Vitals and accessibility."
- Pages: Product (template **Product Landing**) and Contact (slug `contact`).
- Posts: "Measuring Core Web Vitals in the lab" (slug `measuring-core-web-vitals`) and a second short post.
- A Primary menu containing Home, Product, and Contact.

## PHPCS

Standard: WordPress (WordPress-Core, WordPress-Extra, and WordPress-Docs) from `wp-coding-standards/wpcs` 3.4.1 and PHP_CodeSniffer 3.13.6.

```bash
composer install
composer phpcs
```

On 5 December 2026, `composer phpcs` against `theme/` reported **0 errors and 0 warnings**.

Before those edits, the same standard on the same files reported **264 errors and 65 warnings** in 12 PHP files. Most were indentation, array syntax, and file comments. The remaining fixes were escaping the footer year, replacing the unsanitized `$_SERVER['REQUEST_URI']` read in the SEO tags, and adding docblocks. `phpcbf` can still apply the mechanical fixes:

```bash
composer phpcbf
```

## License

MIT. Copyright 2025 Manjeet Ahuja.
