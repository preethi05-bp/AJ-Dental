# Performance Audit Report — AJ Multispeciality Dental Clinic (`aj-dental-premium`)

## 1. Baseline Lighthouse `13.9.1` Measurements (Before Optimization)

Source: `scratch/lh_baseline/summary.json` (captured on `http://127.0.0.1:8788/` before optimization edits).

| Target | Perf | A11y | BP | SEO | FCP | LCP | TBT | CLS | SI | Reqs | Total KB |
|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| `home-mobile` | 56 | 95 | 100 | 92 | 2.6 s | 2.6 s | 150,170 ms | 0 | 7.1 s | 24 | 1197.2 |
| `home-desktop` | 63 | 95 | 100 | 92 | 0.6 s | 0.6 s | 25,540 ms | 0.01 | 3.0 s | 32 | 1476.4 |
| `treatments-mobile` | 75 | 95 | 100 | 100 | 2.3 s | 5.5 s | 80 ms | 0 | 3.7 s | 29 | 1355.0 |
| `contact-mobile` | 94 | 96 | 100 | 100 | 2.3 s | 2.3 s | 10 ms | 0 | 3.6 s | 40 | 1533.6 |
| `implant-mobile` | 96 | 96 | 100 | 100 | 1.7 s | 2.4 s | 10 ms | 0 | 3.3 s | 23 | 1132.4 |
| `about-mobile` | 93 | 91 | 100 | 100 | 2.4 s | 2.4 s | 90 ms | 0 | 3.7 s | 24 | 1224.6 |
| `dentists-mobile` | 94 | 95 | 100 | 100 | 2.4 s | 2.4 s | 10 ms | 0 | 3.4 s | 22 | 1083.0 |
| `pedo-mobile` | 91 | 97 | 100 | 100 | 2.3 s | 3.0 s | 60 ms | 0 | 3.7 s | 23 | 1135.0 |
| `tourism-mobile` | 95 | 96 | 100 | 100 | 1.7 s | 2.8 s | 0 ms | 0 | 2.9 s | 23 | 1165.0 |
| `gallery-mobile` | 88 | 95 | 100 | 100 | 2.4 s | 3.3 s | 20 ms | 0.003 | 3.4 s | 29 | 1310.2 |

### Key Bottlenecks Identified in Baseline
- `three.core.min.js` (362.3 KB) + `three.module.min.js` (328.4 KB) loaded statically on every page (~690.7 KB unused JS on non-hero routes).
- Unbounded 60fps Three.js loop + `MeshPhysicalMaterial` / `PMREMGenerator` caused severe main-thread blocking on headless software WebGL (`home-mobile` TBT `150,170 ms`, `home-desktop` TBT `25,540 ms`).
- Above-the-fold first cards on `/treatments/` (LCP `5.5 s`) and `/gallery/` (LCP `3.3 s`) used `loading="lazy"`.
- Full-screen `.aj-preloader` delayed FCP/LCP perception.
- 6 separate unminified CSS stylesheets and unminified JS (`aj-theme.js`, `tooth3d-engine.js`).

## 2. Optimizations Implemented

- **Asset Bundling & Minification (`esbuild`)**:
  - 6 CSS sources (`45,997 B`) -> `assets/css/aj-bundle.min.css` (`35,042 B`).
  - `assets/js/aj-theme.js` (`28,586 B`) -> `assets/js/aj-theme.min.js` (`15,275 B`).
  - `assets/js/tooth3d-engine.js` (`23,028 B`) -> `assets/js/tooth3d-engine.min.js` (`11,992 B`).
- **3D Tooth Engine & Dynamic Import**:
  - Moved `ANATOMY_REGIONS` inline and switched Three.js scene to dynamic `import()`, eliminating ~690.7 KB from non-hero routes.
  - Replaced `MeshPhysicalMaterial` + `PMREMGenerator` cubemap with `MeshStandardMaterial` + 4-light studio rig, `IntersectionObserver`/`visibilitychange` pausing, demand-driven sleep (`wake()`), and frame-rate throttling (`33 ms` mobile / `20 ms` desktop).
  - Desktop auto-hydrates via `requestIdleCallback`/`pointerenter`; mobile defaults to instant SVG + explicit `Enable Interactive 3D` (`data-activate-3d`) button.
- **Responsive Imagery (`-480w.webp`) & LCP Priority**:
  - Generated 11 `-480w.webp` responsive variants in `assets/images/`.
  - Added `aj_render_img()` emitting `srcset`, `sizes`, `width`, `height`, `decoding="async"`, `loading`, and `fetchpriority="high"`.
  - Applied `eager: true, priority: true` on primary above-the-fold media in `archive-aj_treatment.php` (index 0), `single-aj_treatment.php`, `templates/page-about.php` (operatory), `templates/page-pedocare.php`, `templates/page-dental-tourism.php`, and `templates/page-gallery.php` (index 0).
- **CSS/JS Enqueue & Fonts**:
  - Single CSS bundle enqueue, pruned `wp-block-library`/`global-styles` when no Gutenberg blocks are present, removed frontend emoji scripts, preloaded 2 critical WOFF2 fonts, conditionally deferred GSAP/ScrollTrigger, and added CSS + `IntersectionObserver` reveal fallback on mobile.
  - Replaced full-screen `.aj-preloader` blackout with a non-blocking 3px top shimmer bar.
- **Accessibility & Heading Hierarchy Fixes**:
  - Fixed nested `<a>` in `aj_format_about_leader_bio()` via single-pass `strtr()`.
  - Fixed `.footer-links a` WCAG 24px target padding.
  - Updated heading tags: `hero-3d.php` (`h3 -> h2`), `footer.php` (`h3 -> h2`), `archive-aj_treatment.php` (`heading_tag => 'h2'`), `archive-aj_visiting_dentist.php` (`'h2'`), `page-pedocare.php` (`<h2>` above service cards), `page-gallery.php` (`<h2 class="sr-only">`), `page-faq.php` (`<h2 class="sr-only">`), and `page-sitemap.php` (`h3 -> h2`).

## 3. Post-Optimization Runtime / Lighthouse Verification Status

- **Status: BLOCKED (not fabricated).**
- During the single combined verification run (`run_final_verify.mjs`), MySQL 8.4 did not start on `127.0.0.1:33077`.
- Exact error from `scratch/wp-mysql-data/PREE05.err`:
  - `[ERROR] [MY-012271] [InnoDB] The innodb_system data file 'ibdata1' must be writable`
  - `[ERROR] [MY-010020] [Server] Data Dictionary initialization failed.`
- Because WordPress/MySQL could not initialize a writable data file inside the sandboxed process, live HTTP checks and post-optimization Lighthouse runs could not be executed in this run. No post-optimization scores are invented.
- Run Lighthouse again on a live LocalWP/staging host after installing `dist/aj-dental-premium.zip` and `dist/aj-dental-core.zip` to record measured post-optimization Core Web Vitals.
