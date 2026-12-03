# CupConvert — Live Routing Verification Checklist

Run this once the theme is activated on a real WordPress install. Nothing
here can be confirmed from source review alone — it needs a live request/response.

## 0. Before anything else
- [ ] Activate the theme (triggers `cupconvert_flush_rewrites_on_activation` and
      `cupconvert_seed_legal_pages` automatically).
- [ ] **Settings > Permalinks > Save Changes** anyway, even though activation
      flushes rewrites — if the theme was already active when these routes
      were added (an update, not a fresh activation), the flush hook won't
      re-fire and this manual save is the only thing that registers the
      `/convert/...` rewrite rule.
- [ ] Confirm `WP_DEBUG` is `true` and `WP_DEBUG_DISPLAY` is `false` with
      `WP_DEBUG_LOG` `true` in `wp-config.php` while testing, so PHP notices
      write to `wp-content/debug.log` instead of leaking onto the page.

## 1. Valid slug route
- [ ] Visit `/convert/100-grams-all-purpose-flour-to-cups/`
  - [ ] Returns HTTP 200 (check Network tab, not just that a page renders)
  - [ ] Converter box is pre-filled: Ingredient = All-Purpose Flour, Amount = 100, From = grams, To = cups
  - [ ] Result box shows the correct value on load, before touching any input
  - [ ] Page `<title>` is the conversion sentence, not the site's default title
  - [ ] View source: exactly one `FAQPage`, one `BreadcrumbList`, one `HowTo` `<script type="application/ld+json">` block each, and all three parse as valid JSON (paste into https://validator.schema.org if unsure)
  - [ ] "Advertisement" placeholder slot appears below the converter with visible gap before it (inspect — `.ad-safe-spacer` should have real height, not collapsed)

## 2. Valid query-string route
- [ ] Visit `/convert/?amount=100&from=grams&to=cups&ingredient=all-purpose-flour`
  - [ ] Same checks as above — result should be identical to the slug version
- [ ] Try `/convert/?amount=50&from=cups&to=ml&ingredient=honey` to confirm a second ingredient/unit pair also works, not just the first one tested

## 3. Invalid input — must fail cleanly, not silently serve the homepage
- [ ] Visit `/convert/not-a-real-slug/` → must return **HTTP 404** (check Network tab status code, not just page appearance) and render the theme's normal 404 page, not the front page
- [ ] Visit `/convert/100-grams-fake-ingredient-xyz-to-cups/` → must also 404 (unknown ingredient key)
- [ ] Visit `/convert/100-parsecs-all-purpose-flour-to-cups/` → must 404 (unit "parsecs" isn't in the allowed unit vocabulary)
- [ ] Visit `/convert/?amount=100&from=grams&to=cups` (missing `ingredient` param) → must 404, not throw a PHP notice/warning in the page or in `debug.log`
- [ ] Visit `/convert/100.5-grams-all-purpose-flour-to-cups/` (decimal amount) → must return 200 with amount 100.5 honored correctly — this specifically exercises the fix for `sanitize_title()` corrupting periods in slugs; if this regresses to a 404 or shows "1005", that fix broke

## 4. Regression check — nothing else on the site should change
- [ ] Homepage (`/`) still loads normally, still 200
- [ ] An ordinary page (e.g. one of the seeded legal pages once published) still loads at its own URL, still 200
- [ ] Site search (`?s=flour`) still returns results and doesn't 404
- [ ] `/wp-admin/` still loads and functions normally (the `is_admin()` guards in `pre_get_posts`/`posts_pre_query` exist specifically so this can't regress)
- [ ] If any SEO plugin is active (Yoast, Rank Math, etc.), confirm it doesn't mark `/convert/...` pages as "noindex" or flag them as duplicate/thin content in its own audit

## 5. Performance sanity check
- [ ] On a valid `/convert/...` URL, enable Query Monitor (or similar) and confirm the main query made **zero** `wp_posts` SELECT statements — this is what the `posts_pre_query` short-circuit in `inc/conversion-routes.php` is for; if you see a real posts query running, that filter isn't firing
