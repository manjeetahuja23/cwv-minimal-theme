# Core Web Vitals lab report

Measured on **5 December 2026**. These are Lighthouse lab numbers for one local site. They are not Chrome UX Report field data, and they are not a guarantee for every host.

The design targets for the theme are still LCP under 2.5 s, CLS under 0.1, and TBT under 200 ms. On this fixture, every run below met those targets. Full floats, scores, and Lighthouse configuration are in [`docs/lighthouse/runs.json`](lighthouse/runs.json).

## Median of the current theme

Three runs were taken for each URL and form factor. The row below is the run whose LCP sits in the middle when the three LCP values are sorted. It is not an average.

| Page | Form factor | LCP | CLS | TBT | Lighthouse display for LCP | LCP element | Category scores |
| --- | --- | ---: | ---: | ---: | --- | --- | --- |
| Home | Mobile | 902.081 ms | 0 | 0 ms | 0.9 s | Hero image | 100 / 100 / 100 / 100 |
| Home | Desktop | 243.972 ms | 0 | 0 ms | 0.2 s | Hero heading | 100 / 100 / 100 / 100 |
| Single post | Mobile | 901.715 ms | 0 | 0 ms | 0.9 s | First content paragraph | 100 / 100 / 100 / 100 |
| Single post | Desktop | 242.457 ms | 0 | 0 ms | 0.2 s | First content paragraph | 100 / 100 / 100 / 100 |

Category scores are Performance, Accessibility, Best Practices, and SEO. Every individual run, not only the median, scored 100 in all four categories.

Milliseconds in the tables are `numericValue` from Lighthouse, rounded to 3 decimal places. The unrounded values are in `runs.json`.

## Every run of the current theme

| Page | Form factor | Run fetched (UTC) | LCP (ms) | CLS | TBT (ms) | LCP display |
| --- | --- | --- | ---: | ---: | ---: | --- |
| Home | Mobile | 2026-12-05T05:07:28.181Z | 902.081 | 0 | 0 | 0.9 s |
| Home | Mobile | 2026-12-05T05:08:09.887Z | 901.814 | 0 | 0 | 0.9 s |
| Home | Mobile | 2026-12-05T05:08:51.726Z | 902.800 | 0 | 0 | 0.9 s |
| Home | Desktop | 2026-12-05T05:07:38.641Z | 323.369 | 0 | 0 | 0.3 s |
| Home | Desktop | 2026-12-05T05:08:20.322Z | 243.972 | 0 | 0 | 0.2 s |
| Home | Desktop | 2026-12-05T05:09:02.305Z | 242.322 | 0 | 0 | 0.2 s |
| Single post | Mobile | 2026-12-05T05:07:49.014Z | 901.715 | 0 | 0 | 0.9 s |
| Single post | Mobile | 2026-12-05T05:08:30.788Z | 901.370 | 0 | 0 | 0.9 s |
| Single post | Mobile | 2026-12-05T05:09:12.732Z | 902.006 | 0 | 0 | 0.9 s |
| Single post | Desktop | 2026-12-05T05:07:59.436Z | 284.313 | 0 | 0 | 0.3 s |
| Single post | Desktop | 2026-12-05T05:08:41.300Z | 242.457 | 0 | 0 | 0.2 s |
| Single post | Desktop | 2026-12-05T05:09:23.282Z | 242.342 | 0 | 0 | 0.2 s |

Desktop LCP moved between about 242 ms and 323 ms across the three runs. The mobile runs stayed within about 1 ms. That spread is why the table uses a median and still lists every run.

On all three homepage mobile runs the LCP element was `main#main > section.hero > div.container > img` (the hero SVG, with `fetchpriority="high"` and no `loading="lazy"`). On all three homepage desktop runs it was the hero `h1`. On all six single-post runs it was the first paragraph in the post.

## Same environment before the theme edits

One run of the theme as it stood on `main`, on this same site, before the template and asset edits in this branch. There is no older production baseline.

| Page | Form factor | Fetched (UTC) | LCP (ms) | CLS | TBT (ms) | LCP display | LCP element |
| --- | --- | --- | ---: | ---: | ---: | --- | --- |
| Home | Mobile | 2026-12-05T05:00:01.341Z | 963.205 | 0 | 0 | 1.0 s | Hero image inside `<picture>` |
| Home | Desktop | 2026-12-05T05:00:12.033Z | 241.625 | 0 | 0 | 0.2 s | Hero heading |
| Single post | Mobile | 2026-12-05T05:00:22.561Z | 902.065 | 0 | 0 | 0.9 s | First content paragraph |
| Single post | Desktop | 2026-12-05T05:00:33.032Z | 241.343 | 0 | 0 | 0.2 s | First content paragraph |

Category scores were also 100 / 100 / 100 / 100. The homepage mobile `lcp-lazy-loaded` audit score was 0 because the hero used `loading="lazy"`. After the edit, that audit score was 1 on all three homepage mobile runs. Homepage mobile LCP in the single earlier run was 963.205 ms; the later three-run median was 902.081 ms.

## Method

- Tool: Lighthouse CLI **12.8.2** (`lighthouse` npm package), driving the system Google Chrome.
- Chrome: **157.0.8103.50**, launched with `--headless=new --no-sandbox --disable-dev-shm-usage --disable-gpu`.
- Categories: performance, accessibility, best-practices, seo.
- Throttling: Lighthouse **simulated** throttling (the CLI default). Mobile used the default mobile settings. Desktop used `--preset=desktop`.
- Mobile settings recorded in the JSON: form factor `mobile`, viewport 412×823, device scale factor 1.75, RTT 150 ms, throughput 1,638.4 Kbps, CPU slowdown 4×.
- Desktop settings recorded in the JSON: form factor `desktop`, viewport 1350×940, device scale factor 1, RTT 40 ms, throughput 10,240 Kbps, CPU slowdown 1×.
- Each URL was loaded by Lighthouse itself (cache cleared between runs). The three passes for a URL were consecutive, one Lighthouse process at a time.
- URLs:
  - Home: `http://127.0.0.1:8080/`
  - Single post: `http://127.0.0.1:8080/measuring-core-web-vitals/`
- `finalUrl` matched `requestedUrl` on every run. There was no redirect to a login page.

A file previously committed as `docs/lighthouse-home.html` was a Lighthouse report whose final URL was a GitHub login page, from a Codespaces port forward. It did not measure this theme, so it has been removed and none of its numbers are used here.

## Environment

| Piece | Version or detail |
| --- | --- |
| Date | 5 December 2026 (UTC timestamps above) |
| OS | Ubuntu 24.04.5, Linux 6.12 |
| CPU | 4 vCPU, Intel Xeon (family 6, model 173) |
| Memory | 15 GiB reported by the guest |
| Web server | Apache 2.4.58 with `mod_php`, document root on the WordPress install, pretty permalinks via `mod_rewrite` |
| PHP | 8.3.6 |
| WordPress | 7.1.5 |
| Database | SQLite 3.45.1 through the SQLite Database Integration plugin 3.1.3 (`wp-content/db.php` drop-in). Chosen because this machine had no Docker daemon and no MySQL server. |
| Theme | CWV Minimal 1.0.1, symlinked into `wp-content/themes/cwv-minimal` |
| Public network | The site was bound to `127.0.0.1:8080` only |

`wp-env` and `docker compose` are still in the repo. This report did not use them. Docker was not available in the measurement environment. Apache was used so Lighthouse could request CSS and the hero image in parallel. PHP's built-in server is single-threaded and would have queued those requests.

## Fixture

- Site title: CWV Minimal.
- Tagline: "A lightweight WordPress theme focused on Core Web Vitals and accessibility."
- Front page: `front-page.php` (the theme's landing markup, not a list of posts).
- Primary menu: Home, Product (`/product/`, template Product Landing), Contact (`/contact/`).
- Measured post: "Measuring Core Web Vitals in the lab", four paragraphs, no images, no third-party tags.
- No extra plugins on the front end beyond the SQLite drop-in. WordPress core still printed global styles, the block-library stylesheet, and the emoji loader. Those bytes are part of the measured pages.
- The theme enqueues `style.css` and `assets/css/main.css` only. It does not enqueue a theme script.

On the median homepage mobile run, Lighthouse still listed the two stylesheets as render-blocking and estimated 151 ms for `style.css` and 301 ms for `main.css` in the `wastedMs` field. Those are Lighthouse estimates for that run, stored in `runs.json`.

## Reproduce

With the theme active and the same two URLs responding:

```bash
export CHROME_PATH="$(command -v google-chrome || command -v google-chrome-stable)"
npx --yes lighthouse@12.8.2 http://127.0.0.1:8080/ \
  --only-categories=performance,accessibility,best-practices,seo \
  --output=json --output-path=home-mobile.json \
  --chrome-flags="--headless=new --no-sandbox --disable-dev-shm-usage"

npx --yes lighthouse@12.8.2 http://127.0.0.1:8080/ \
  --preset=desktop \
  --only-categories=performance,accessibility,best-practices,seo \
  --output=json --output-path=home-desktop.json \
  --chrome-flags="--headless=new --no-sandbox --disable-dev-shm-usage"
```

Repeat for the single-post URL. Compare `audits['largest-contentful-paint'].numericValue`, `audits['cumulative-layout-shift'].numericValue`, and `audits['total-blocking-time'].numericValue`. A later Chrome or Lighthouse release can move simulated numbers even when the theme is unchanged.
