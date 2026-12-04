# CupConvert — Competitor Page Parity Plan (gramstocups.io)

Goal: cover every page-type gramstocups.io has, built in small daily batches
(5/day) so Google indexes gradually instead of flagging a mass page-dump at
once. This file is the tracker — update checkboxes as pages go live.

## Reality check: competitor has 1,875 URLs, but most are auto-covered already

| Category | Count | Status |
|---|---|---|
| Numbered "N-grams-to-cups" (5g–1000g) | 96 | **Already covered** — our `/convert/{amount}-g-{ingredient}-to-cup/` route handles any amount live, no static page needed |
| Numbered "N-grams-INGREDIENT-to-cups" | 1,366 | **Already covered** — same route, any ingredient |
| Numbered "N-cups-INGREDIENT-to-grams" | 73 | **Already covered** — same route, reverse direction |
| **Subtotal auto-covered** | **1,535** | No manual work needed — this is `inc/conversion-routes.php`'s whole point |

That leaves **~340 real, distinct pages** worth building by hand. After
dedup (many "other unit pairs" are just more amount-variants of the same 13
pair-types, also auto-coverable by extending the unit-pair system later),
the actual **manual build queue is ~74 pages**. That's the list below.

## Manual build queue — 74 pages, 5/day ≈ 15 days

### Batch group A: Generic unit pairs (21 remaining — system already built in `inc/unit-pairs-data.php`, just add entries)

Already done (13): grams-to-cups, cups-to-grams, grams-to-tablespoons,
tablespoons-to-grams, grams-to-teaspoons, teaspoons-to-grams,
pounds-to-grams, ounces-to-grams, grams-to-ounces, cups-to-tablespoons,
tablespoons-to-cups, cups-to-ml, ml-to-cups.

- [ ] Day 1: `fahrenheit-to-celsius`, `celsius-to-fahrenheit`, `cups-to-liters`, `liters-to-cups`, `kg-to-pounds`
- [ ] Day 2: `ml-to-ounces`, `ounces-to-ml`, `cups-to-fluid-ounces`, `fluid-ounces-to-cups`, `tablespoons-to-ounces`
- [ ] Day 3: `ml-to-tablespoon`, `tablespoon-to-ml`, `teaspoon-to-ml`, `ml-to-teaspoon`, `tablespoons-to-ml`
- [ ] Day 4: `quarter-cup-to-grams`, `third-cup-to-grams`, `half-cup-to-grams`, `two-thirds-cup-to-grams`, `three-quarter-cup-to-grams`
- [ ] Day 5: `1-cup-to-grams`, `1-5-cups-to-grams`, `2-cups-to-grams`, `2-25-cups-to-grams`, `2-5-cups-to-grams`
- [ ] Day 6: `3-cups-to-grams`, `3-5-cups-to-grams`, `4-cups-to-grams`, `cups-to-pounds`, `pounds-to-cups`

### Batch group B: Ingredient-specific landing pages (20 — thin wrapper around existing `/convert/` data, SEO entry points)

Pattern: `/grams-to-cups/{ingredient}` — one per top-searched ingredient,
reuses `cupconvert_get_ingredient_data()`, just a dedicated SEO URL +
richer intro than the generic page.

- [ ] Day 7: flour, sugar, butter, brown-sugar, powdered-sugar
- [ ] Day 8: rice, oats, cocoa-powder, honey, milk
- [ ] Day 9: water, peanut-butter, yogurt, greek-yogurt, bread-flour
- [ ] Day 10: almond-flour, cake-flour, whole-wheat-flour, oat-flour, cream-cheese

### Batch group C: Reference/guide pages (8 — no calculator math, pure content+schema)

- [ ] Day 11: `how-many-grams-in-a-cup`, `how-many-cups-in-a-quart`, `conversion-charts`, `measurement-abbreviations`, `half-of-a-measurement`
- [ ] Day 12: `cups-pints-quarts-gallons`, `oven-temperature-guide`, `meat-temperature-guide`

### Batch group D: Calculators — new features, build after pages above are stable (13 highest-value first)

- [ ] Day 13: Recipe Scaler (upgrade our existing widget to a full page), Baker's Percentage, Substitution Calculator, Egg Size Converter, Cake Pan Converter
- [ ] Day 14: Yeast Converter, Air Fryer Converter, Slow Cooker Converter, Cake Servings Calculator, Food Cost Calculator
- [ ] Day 15: Macro Calculator, Portion Calculator, Turkey/Meat-per-person Calculator

(Remaining competitor-only tools — Sourdough Calculator, Pizza Dough
Calculator, Bread Calculator, Ingredient Converter, Butter Converter,
Recipe Converter, My Kitchen account feature — are bigger builds, scope
separately once Batches A–D are live.)

## Daily workflow (keep index-safe)

1. Build 5 pages/day using the existing reusable systems (`unit-pairs-data.php` /
   `page-unit-pair.php` for Batch A/B, new lightweight templates for C/D).
2. Verify each batch live on `cupconvert-test` (HTTP 200, title, schema,
   no PHP notices) before marking its checkbox done here.
3. Only deploy a batch to the real domain once verified — never push
   untested pages live.
4. After deploy, submit each batch's URLs via Search Console (manual or
   IndexNow) in small groups, not all 1,875 at once — avoids Google
   treating the site as a sudden spam-like mass-publish.

## Keyword-priority rebuild (from 4,916-row ranking export, Dec 2026)

Competitor's own keyword data shows they frequently rank WEAK (position 10-50)
on their own highest-volume terms — meaning "has a page" ≠ "wins the search."
That gap is our actual opportunity, bigger than just filling page-type gaps.

### Tier 1 — huge volume, competitor ranks weak (highest-leverage targets)
- `cups-to-ounces` / `ounces-to-cups` family — "how many ounces in a cup" is
  **1,000,000/mo volume** and competitor sits at position 26. "oz to cups"
  110K vol, position 10. This single page-pair is worth more than almost
  everything else combined if we can out-rank it.
- Temperature conversions (`celsius-to-fahrenheit`, `fahrenheit-to-celsius`,
  plus specific-degree pages like `180-c-to-f`, `220-c-to-f`, `350-f-to-c`) —
  individually 10K-110K volume each, KD mostly 25-45 (moderate, winnable),
  and competitor often ranks 7-30 even on their own dedicated pages. We have
  **zero temperature pages today** — pure greenfield opportunity.
- `pounds-to-grams`, `kg-to-pounds` — 18-40K volume, KD ~45-53, competitor
  rank 6-16 (beatable with a denser/better page, already built for
  pounds-to-grams).

### Tier 2 — already strong for competitor, harder but high-value
- `grams-to-cups` (40.5K vol, KD 43, competitor position 2) and
  `cups-to-grams` — core brand keyword, worth contesting directly since our
  ingredient-density table is a genuine differentiator vs. their single
  number.
- `tablespoons-to-cups` / `cups-to-tablespoons` (90.5K vol, KD 26-35,
  competitor position 3-11) — fixed-ratio page, we already have this; needs
  on-page strengthening (schema, speed, depth) to actually move past them.
- `grams-to-tablespoons`, `tablespoons-to-grams`, `grams-to-teaspoons` —
  14-22K volume each, competitor position 2-5 (strong), density-dependent —
  our multi-ingredient table is the right differentiator here.

### Tier 3 — long-tail, auto-covered
- Every `{amount}-{unit}-{ingredient}-to-{unit}` combination (the 1,535
  numbered pages) — already served live by `/convert/`, no action needed.

### What actually wins Tier 1 (temperature + oz/cup) against a weak-ranking competitor
1. Build the missing pages (temperature set is 100% new, oz/cup pair exists
   but may need a content depth pass).
2. Answer the exact query in the first sentence (e.g. "There are 8 fluid
   ounces in 1 US cup") — competitor's weak rank on these often means thin or
   buried answers, an easy AEO/featured-snippet win.
3. Full FAQ + HowTo + Breadcrumb schema on every one (already our pattern).
4. Internal-link these high-volume pages prominently from the homepage and
   footer mega-nav (see "All conversion tools" directory, still pending) —
   competitor's own weak rank suggests their internal linking isn't
   reinforcing these pages either.

## Open items

- [ ] Confirm domain (`gramscupsconverter.com` vs `easygramstocups.com`) — needed before any of this goes live on a real site.
- [ ] Batch D calculators need their own math/data design — not started.
