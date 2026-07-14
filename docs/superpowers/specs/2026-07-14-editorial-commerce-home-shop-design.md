# Lumenora Editorial Commerce — Home & Shop All Design

**Date:** 2026-07-14
**Branch:** `feature/editorial-luxury-ui`
**Reference:** Violet Grey's editorial-commerce spirit, without copying its page composition or brand identity
**Approved direction:** Editorial Commerce / Ink + Oxblood / Asymmetric Cover / Clean Product Index

## 1. Goal

Redesign the full content and layout of `index.php` and `shop.php` so Lumenora feels art-directed by a designer rather than assembled from familiar “luxury AI” motifs. The result must present Lumenora accurately as a multi-brand beauty retailer and curator, not as the manufacturer of every formula it sells.

The pages must remain clear commercial experiences. Editorial styling should improve hierarchy, discovery, and trust; it must not make shopping harder.

This spec supersedes earlier Home and Shop All visual specs wherever they conflict with the decisions below. Existing functional behavior remains unless this document explicitly changes it.

## 2. Scope

### In scope

- Complete content-flow and visual redesign of Home.
- Complete content-flow and visual redesign of Shop All.
- A shared product-card presentation for these two pages.
- Brand-first catalog presentation and a Brand filter sourced from existing catalog data.
- Light visual refinements to the existing shared header only when Home or Shop All is active.
- Responsive behavior, accessibility, image loading, empty states, and regression verification for these pages.
- English interface and marketing copy, consistent with the current site.

### Out of scope

- Rebuilding the header's HTML structure, utility actions, menus, search, cart, wishlist, or profile behavior.
- Redesigning product detail, quiz, blog, authentication, cart, checkout, account, or footer.
- Database schema changes, migrations, or manual brand-data normalization.
- New AI-generated campaign photography.
- Copying Violet Grey's exact typography, assets, page order, or proprietary editorial names.
- Automatic carousels, parallax, decorative folio strips, magazine page numbers between sections, or a new Quick View modal.

## 3. Design principles

1. **Brand-first commerce:** show the product's brand before its name wherever a product is presented.
2. **One editorial idea per viewport:** use a small number of purposeful compositions instead of repeating “Issue”, “Edit”, “Chapter”, quotes, and decorative rules.
3. **Real products as art direction:** hero and feature imagery must come from identifiable catalog or brand-supplied product photography.
4. **Typography creates hierarchy:** use scale, alignment, rules, and white space rather than rounded cards, gradients, shadows, or ornamental pills.
5. **Commerce stays explicit:** Shop All, filters, price, wishlist, and add-to-cart actions remain immediately understandable.
6. **Restrained motion:** no auto-advancing UI. Motion is limited to short reveals and hover/focus feedback.

## 4. Visual system

### Color tokens

| Token | Value | Use |
|---|---:|---|
| Paper | `#F3EEE5` | Primary page background |
| Paper light | `#FFF8EF` | High-contrast light surfaces and reversed text |
| Ink | `#171312` | Primary text, rules, controls |
| Oxblood | `#7D1428` | Active state, campaign panel, editorial accent |
| Sand | `#DED4C8` | Neutral product-media surface |
| Muted ink | `rgba(23, 19, 18, 0.68)` | Supporting copy |
| Rule | `rgba(23, 19, 18, 0.22)` | Hairline dividers |

Oxblood is an accent, not a general background color. It appears in one dominant editorial block at a time, active navigation/filter states, restrained badges, and the newsletter strip.

### Typography

- Retain the current `Cormorant Garamond` and `Manrope` font loading so the redesigned pages remain compatible with the rest of the site.
- Use Cormorant Garamond for display headlines and editorial titles only.
- Use Manrope for navigation, product metadata, body copy, filters, prices, and buttons.
- Display headlines use tighter tracking and deliberate line breaks; body copy uses a readable maximum measure of approximately 55–65 characters.
- Avoid italic display text except for a single optional editorial title. Do not use italics as a general luxury signal.

### Shape and depth

- Product cards, section containers, and toolbar controls use square or nearly square corners.
- Default depth is flat. Use hairline rules and color fields instead of drop shadows.
- Rounded pills are limited to compact status badges or removable filter tags.
- Focus rings must remain clearly visible in ink or oxblood.

### Image policy

- Stop using generic unbranded model/product imagery such as the current `quiet-cover` or `shop-all-cover` as the leading visual on these pages.
- Use real catalog product images or verified brand-supplied lifestyle photography with visible, identifiable packaging.
- The Home hero uses one existing product photograph with an intentional crop and a visible text credit containing brand and product name.
- The Shop All page does not need a decorative hero photograph.
- Hero media loads eagerly with explicit dimensions and `fetchpriority="high"`; images below the fold use lazy loading and asynchronous decoding.
- Missing images use the existing neutral fallback asset or a stable sand media field; layout dimensions must not collapse.

## 5. Shared header treatment

The current header structure and all functionality remain intact. No links, icons, utility controls, search behavior, or responsive menu behavior are removed or reordered.

When the current page is Home or Shop All:

- change the header surface to Paper/Paper light;
- use Ink for the masthead and controls;
- use Oxblood for the current navigation item and restrained hover/focus feedback;
- use one-pixel Ink/Rule dividers;
- tighten excessive vertical padding only if needed to align the header with the editorial grid.

These refinements must be page-scoped so unrelated pages are not unexpectedly restyled. The header remains recognizably the existing Lumenora header.

## 6. Home page

Home uses seven purposeful blocks. Repeated folios, rewritten testimonial cards, the pull quote, auto-moving best-seller conveyor, and generic “quiet ritual” language are removed.

### 6.1 Asymmetric Cover Hero

- Desktop composition: 41% copy / 59% image.
- Left column contains a concrete curator statement, short supporting copy, and two actions.
- Approved content direction:
  - kicker: `THE LUMENORA SELECTION`
  - headline: `Beauty worth knowing.`
  - supporting copy: one sentence explaining that Lumenora selects independent and established beauty across skin, body, and sun.
  - primary CTA: `SHOP THE SELECTION`
  - secondary CTA: `EXPLORE BRANDS`
- `SHOP THE SELECTION` links to the normal Shop All catalog. `EXPLORE BRANDS` links to `shop.php#brand-filter`; Shop All opens the filter drawer with the Brand group expanded and focus placed on that group heading.
- Right column uses a real catalog product image, not an unbranded editorial render.
- Image credit contains the product brand and name. The product may link to its detail page.
- No overlay paragraph on the image and no parallax.
- Mobile order: copy first, image second; actions remain visible without horizontal scrolling.

### 6.2 The Lumenora Standard

A single ruled strip communicates three concrete promises:

- `AUTHENTIC PRODUCTS`
- `CONSIDERED SELECTION`
- `CLEAR PRODUCT GUIDANCE`

This is not a set of floating rounded cards. Copy is brief and factual, and it must not imply Lumenora manufactures the products.

### 6.3 New & Noted

- Show four products selected from current new-arrival data.
- Use the shared editorial product card.
- Header contains title, product count or short descriptor, and a `VIEW ALL` link.
- No automatic horizontal movement. A horizontal touch scroll is acceptable only on narrow screens if the two-column grid cannot preserve legibility.

### 6.4 The Feature

- One editorial spread, not a sequence of repeated issues.
- Combine one large real product/brand image with a short story about a brand, ingredient, category, or routine.
- Include two or three directly related shoppable products.
- Copy must be specific and verifiable from existing catalog content. Avoid unsupported efficacy claims and invented editorial approval language.
- The block may use Oxblood as its dominant color field.

### 6.5 Best Sellers

- Present four best sellers in a stable grid.
- Add restrained ranking labels `01` through `04` as metadata, not oversized decoration.
- Do not use an auto-playing conveyor or carousel controls.

### 6.6 Shop by Category

- Three large destinations: `SKIN`, `BODY`, and `SUN`.
- Each destination uses real category imagery, a short descriptive line, and a direct link to the corresponding Shop All filter.
- Desktop may use an asymmetric three-column rhythm; mobile stacks the destinations.

### 6.7 Newsletter

- Use one Oxblood strip before the existing footer.
- Keep the existing form behavior.
- Use short copy, one email field, and one unambiguous subscribe action.
- Validation and success/error behavior must remain understandable without relying only on color.

## 7. Shop All page

Shop All becomes a clean product index. Category “chapters” and the decorative image hero are removed.

### 7.1 Catalog introduction

- Use a compact text-only intro.
- Approved hierarchy:
  - kicker: `THE COMPLETE SELECTION`
  - title: `Shop All`
  - one-line description of the multi-brand assortment
  - product count and, when more than one non-empty brand exists, brand count
- The catalog and filters should begin within the first desktop viewport under normal header height.

### 7.2 Sticky commerce bar

- Left: `ALL`, `SKIN`, `BODY`, `SUN` category tabs.
- Right: current Sort control and `FILTER +` trigger.
- Bar sticks directly beneath the header and must not cover focused content.
- Active category uses Oxblood and a bottom rule; inactive items remain Ink.
- Preserve current sort choices and URL-backed state.

### 7.3 Filter drawer

Filter order:

1. Brand
2. Category
3. Product Type
4. Skin Compatibility
5. Price

- Brand values are derived from non-empty existing product `brand` values, normalized for comparison and deduplicated for display.
- The existing query-string approach remains the source of truth so refresh and shared links preserve state.
- The `#brand-filter` fragment is a presentation-only deep link: it opens the drawer and expands Brand without changing the current product result set.
- Current filters appear as removable tags above the product grid.
- Desktop uses the existing right-side drawer pattern; mobile uses a full-width sheet/bottom-drawer treatment.
- Opening moves focus into the drawer; Escape, the close control, or the backdrop closes it; focus returns to the trigger.
- Immediate update behavior remains. Search and range inputs retain debounce behavior where already implemented.

### 7.4 Continuous product grid

- Remove category chapter headings and group boundaries.
- Responsive columns:
  - four columns at wide desktop widths;
  - three columns at laptop and landscape-tablet widths;
  - two columns on mobile;
- Use consistent 4:5 media frames and stable row spacing.
- Do not use card shadows, tilt, decorative zoom, or oversized featured-card exceptions.

### 7.5 Shared product card

Content order:

1. product image;
2. optional restrained badge (`NEW`, `BEST SELLER`, or `EDITOR'S PICK`);
3. brand in uppercase UI typography, when present;
4. product name;
5. price;
6. rating and review count, when present.

Behavior:

- Wishlist remains over the image and retains its current state and data attributes.
- Quick Add appears on hover and `:focus-within` for fine-pointer desktop devices.
- Quick Add remains persistently available on coarse-pointer/touch devices.
- The product image and name link to the product detail page.
- No Quick View action is introduced.
- If brand, rating, review count, or badge data is absent, omit that row without leaving blank space.

### 7.6 Empty and invalid states

- Empty heading: `No products match these filters.`
- Supporting copy asks the user to remove a filter or clear all filters.
- Primary recovery action: `CLEAR FILTERS`.
- Do not use a large folder icon or poetic error copy.
- Unexpected/unknown query values must not produce notices, broken selected states, or empty labels.

## 8. Component and code boundaries

### Page templates

- `index.php` owns Home section order and Home-specific content selection.
- `shop.php` owns server-side filter/sort state, catalog intro, toolbar, active tags, grid, and empty state.
- `header.php` may add a page-scoped body class and conditionally load the editorial stylesheet for Home/Shop All; its component structure stays unchanged.

### Shared product card

- Refine `partials/product-card.php` into the single product-card presentation used by Shop All and reusable Home product sections.
- Variant inputs may control rank or badge metadata, but markup order and action data attributes remain consistent.
- The partial must not perform catalog queries or filtering. It receives a normalized product array from its caller.

### Styles

- Add a focused stylesheet such as `css/editorial-commerce.css` and load it after `css/custom.css` only for Home and Shop All.
- Scope selectors under a page/body class to prevent regression on unrelated pages.
- Do not append another large, unscoped block to `css/custom.css`.
- Existing obsolete `.qam-home` and `.qam-shop` rules may remain temporarily if they no longer match the new page root classes; targeted removal is allowed only when verified unused.

### JavaScript

- Reuse existing cart, wishlist, filter-drawer, and reveal infrastructure where compatible.
- Remove page initialization for deleted Home carousel/parallax/Quick View elements only when no remaining page depends on it.
- Do not introduce a new animation library.

## 9. Data flow

1. Existing catalog retrieval returns product arrays, including image, category, type, brand, price, rating, review count, and merchandising flags when available.
2. Home selects subsets for hero, New & Noted, The Feature, and Best Sellers without mutating catalog data.
3. Shop All reads query parameters, validates them against known option sets, filters and sorts server-side, and passes normalized products to the shared card.
4. Cart and wishlist actions continue through existing `data-*` hooks and JavaScript handlers.
5. No new API endpoint, persistence layer, or client-side catalog state is introduced.

Existing catalog brand values are treated as the source of truth. Correcting inaccurate brand assignments is a separate data-quality task and is not hidden by invented fallback brand names.

## 10. Responsive and accessibility requirements

- Maintain a useful layout at approximately 360, 390, 768, 1024, 1280, and 1440+ pixel widths.
- No horizontal page overflow.
- Interactive touch targets are at least 44px in the primary shopping flows.
- Visible focus states are required for navigation, cards, filters, drawer controls, and CTAs.
- Semantic headings follow a logical order with one page-level `h1` per page.
- Images have accurate, product-specific alt text; decorative images use empty alt text.
- Color contrast must meet WCAG AA for normal text and controls.
- Motion duration is approximately 160–220ms and must respect `prefers-reduced-motion: reduce`.
- Sticky header/toolbar offsets must not hide anchor targets or focused controls.

## 11. Performance and failure handling

- Do not add a frontend framework, animation dependency, or extra icon system.
- Preserve explicit image dimensions to reduce layout shift.
- Load only the page-specific CSS needed for Home and Shop All.
- A missing featured product must degrade to the next eligible catalog product rather than render an empty hero.
- An empty product subset hides that Home section or uses the next eligible products; it must not duplicate the same product solely to fill a row.
- Missing optional product metadata is omitted cleanly.
- Filter requests with no matches render the designed empty state with a valid recovery URL.

## 12. Verification plan

### Automated and structural checks

- Run PHP lint on every modified PHP file.
- Run the existing project test suite relevant to catalog, cart, wishlist, and page rendering.
- Confirm no server-side warnings/notices appear for Home, unfiltered Shop All, filtered URLs, and an intentionally empty result.
- Confirm deleted selectors/initializers are not referenced by remaining markup or JavaScript.

### Functional checks

- Verify all category tabs, brand/category/type/skin/price filters, active tags, clear action, and every existing sort option.
- Verify the Home `EXPLORE BRANDS` deep link opens Shop All with the Brand group expanded and a sensible keyboard focus target.
- Refresh and directly open filtered URLs to confirm state persistence.
- Verify product detail links, wishlist state, Quick Add, cart counts, search, profile, and the unchanged header navigation.
- Verify drawer focus entry, focus return, Escape close, backdrop close, and keyboard-only operation.

### Visual checks

- Capture and review Home and Shop All at mobile, tablet, laptop, and wide desktop widths.
- Confirm Home hero uses real identifiable product imagery and maintains the approved 41/59 desktop relationship.
- Confirm Shop All begins catalog content promptly and uses a continuous 4/3/2-column grid.
- Confirm brand precedes product name, cards align despite missing optional metadata, and no image overlaps copy.
- Confirm the existing header remains structurally familiar and unrelated pages are visually unchanged.

## 13. Acceptance criteria

The redesign is complete when:

- Home follows the seven-block approved flow and no longer presents Lumenora as the maker of all formulas.
- Home no longer depends on generic AI-looking hero imagery, repeated folios, a pull quote, rewritten testimonial cards, or an automatic product conveyor.
- Shop All uses the approved text intro, sticky commerce bar, Brand-first filter drawer, and continuous product grid without chapter sections.
- Product cards show brand-first hierarchy and preserve working wishlist/cart actions across mouse, keyboard, and touch.
- Header structure and functionality remain unchanged, with only page-scoped visual refinements.
- English copy is concise, concrete, and consistent across both pages.
- Accessibility, responsive, functional, and visual checks pass without regressions on unrelated pages.
