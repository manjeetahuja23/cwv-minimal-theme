# CWV documentation

The filled lab report is [`cwv-report.md`](cwv-report.md). The raw `numericValue` fields for every run are in [`lighthouse/runs.json`](lighthouse/runs.json). Screenshots of the fixture are in [`screenshots/`](screenshots/).

## What was measured

Lighthouse CLI 12.8.2 against a local WordPress 7.1.5 site on Apache and PHP 8.3, with this theme active. The homepage and one single post were each measured with the default mobile settings and with `--preset=desktop`. The report lists the date, the machine, the throttling settings, and every run.

Those numbers are lab results for that fixture. The design targets remain LCP under 2.5 s, CLS under 0.1, and TBT under 200 ms.

## Run it again

1. Start WordPress with the theme active. `wp-env start` and `docker compose up -d` are both described in the repository README. The published report used Apache, PHP, WP-CLI, and SQLite because that environment had no Docker daemon.
2. Open the homepage and a single post and confirm they render the theme.
3. Run Lighthouse CLI for mobile (the default) and desktop (`--preset=desktop`). The exact commands are at the bottom of `cwv-report.md`.
4. Read `numericValue` from the JSON. Replace the tables in `cwv-report.md` only with numbers from that output.

## Screenshots

- [Homepage, desktop](screenshots/home-desktop.png)
- [Homepage, mobile](screenshots/home-mobile.png)
- [Single post, desktop](screenshots/post-desktop.png)
- [Product landing page, desktop](screenshots/product-desktop.png)

## How to read the metrics

- **Largest Contentful Paint (LCP):** when the largest element in the viewport was painted. The usual lab target is under 2.5 s.
- **Cumulative Layout Shift (CLS):** how much the layout moved. The usual lab target is under 0.1.
- **Total Blocking Time (TBT):** main-thread time that blocked input. Lighthouse uses it as the lab stand-in for responsiveness. The usual lab target is under 200 ms.

Lighthouse's rounded display value (for example "0.9 s") is coarser than `numericValue`. The report quotes both.
