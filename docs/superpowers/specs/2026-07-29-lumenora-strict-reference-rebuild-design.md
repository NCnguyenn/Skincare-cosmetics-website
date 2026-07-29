# Lumenora Strict Reference Rebuild — Home + Shop All

**Date:** 2026-07-29  
**Status:** Approved direction; implementation pending  
**Scope:** Rebuild the existing Home and Shop All presentation to closely match the two supplied Lumenora mockups, including a purpose-built editorial image set, while preserving real catalog and commerce behavior.

## Goal

Reach strong visual parity with the supplied desktop mockups by matching:

- section order and relative section heights;
- warm ivory, muted botanical, oxblood, and near-black palette;
- serif/display typography scale and restrained uppercase labels;
- image crops, shadows, gutters, borders, and card density;
- editorial still-life photography across all non-product media slots.

Desktop at 1440px is the primary parity target. Tablet and mobile remain responsive adaptations rather than scaled screenshots.

## Chosen approach

Use a strict reference rebuild with newly generated editorial assets. Do not use full-page screenshot composites. Each visual slot remains an independent image so the interface stays responsive and semantic.

Catalog product images remain the real product media supplied by Lumenora. Generated imagery is limited to editorial hero, collection, campaign, quiz, ritual, and journal-supporting media.

## Home reference composition

Home follows this exact order:

1. Compact masthead with left navigation, centered Lumenora wordmark, and right utility icons.
2. Full-width still-life hero with centered “Less routine. More ritual.” copy and Shop the Edit CTA.
3. “Four shelves. Many houses.” introduction.
4. Four equal collection tiles: Skincare, Bodycare, Suncare, Fragrance.
5. Four-column trust strip.
6. “The Houses We Curate” database-backed brand rail.
7. Morning Sequence split module with one large editorial image and three real products.
8. Compositions for the Skin asymmetric image/product module.
9. Oxblood “Many houses. One considered edit.” split campaign.
10. Beauty Quiz split module.
11. Cleanse / Treat / Protect ritual introduction and three editorial tiles.
12. New & Most Loved row using real product cards.
13. The Lumenora Journal using real published blog rows.
14. Newsletter and near-black footer.

Existing Home sections that do not fit this hierarchy will be removed or repurposed rather than left as extra blocks.

## Shop All reference composition

Shop All follows:

1. The same compact masthead.
2. A 50/50 split hero: ivory copy left and botanical still-life image right.
3. A single catalog toolbar containing category tabs, All Filters, dynamic product count, and sort.
4. A four-column desktop catalog grid with square image regions and restrained product metadata.
5. Visible full-width outlined Quick Add controls.
6. A muted sage/oxblood editorial campaign after the catalog.
7. The shared near-black footer.

Search remains available through the global header and filter drawer; the desktop toolbar should not become taller than the reference merely to expose another search field.

## Editorial asset set

Create a coherent set with warm natural daylight, soft botanical shadows, beige stone/linen surfaces, muted green foliage, amber glass, and no visible third-party logos:

- Home hero, wide landscape.
- Skincare collection tile.
- Bodycare collection tile.
- Suncare collection tile.
- Fragrance collection tile.
- Morning Sequence wide landscape.
- Compositions feature landscape.
- Compositions product portrait A.
- Compositions product portrait B.
- Oxblood botanical campaign landscape.
- Beauty Quiz landscape.
- Cleanse ritual landscape.
- Treat ritual landscape.
- Protect ritual landscape.
- Shop All hero landscape.
- Shop campaign dark botanical landscape.

Images must contain no embedded text. All visible text remains live HTML.

## Data boundaries

- `getProducts()` remains authoritative for product IDs, names, brands, prices, ratings, sizes, badges, and product images.
- `ecHomeBrandOptions()` remains authoritative for unique Home brand links.
- Morning Sequence and New & Most Loved use deterministic real catalog selections.
- Shop filter, sort, wishlist, Quick Add, cart, and empty-state behavior remain unchanged.
- Journal content uses `getBlogPosts()`.
- No checkout, authentication, order, wishlist-storage, or catalog-schema change is in scope.

## Component boundaries

- `index.php`: exact Home section order and data-backed content.
- `shop.php`: exact Shop hierarchy and preserved filter/query behavior.
- `partials/product-card.php`: shared commerce hooks and metadata.
- `css/home-editorial.css`: strict Home dimensions, grids, type scale, and responsive adaptation.
- `css/editorial-commerce.css`: shared masthead/footer, Shop dimensions, toolbar, and cards.
- `images/editorial-reference/`: generated editorial media set.
- Home/Shop contract tests: section order, data hooks, and required assets.
- Browser render scripts: 1440px, 1024px, and 390px screenshots plus overflow/broken-image checks.

## Responsive behavior

- Desktop: Home collections and Shop cards are four-up; split modules retain reference proportions.
- Tablet: two-column catalogs and balanced split modules where copy remains readable.
- Mobile: two-column product grids, one-column editorial modules, image-first reading order, horizontally scrollable brand rail, and no page-level horizontal overflow.
- Interactive controls remain keyboard accessible, labelled, and at least 44px on touch layouts.
- Reduced-motion preferences remain respected.

## Verification

- Run PHP syntax and focused Home/Shop contracts.
- Run all PHP and JavaScript regression suites.
- Render Home and Shop at 1440px, 1024px, and 390px.
- Confirm zero horizontal overflow and zero broken local images.
- Confirm Home section order matches this specification.
- Confirm Shop hero, toolbar, four-column catalog, Quick Add, campaign, and footer proportions match the reference.
- Compare 1440px renders side by side with the supplied mockups and iterate on the largest visible differences first: macro layout, imagery, type scale, then fine spacing.

