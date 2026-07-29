# Lumenora Reference Parity Pass — Home + Shop All

**Date:** 2026-07-29  
**Status:** Approved design  
**Scope:** Refine the existing server-rendered Home and Shop All pages to closely match the supplied Lumenora reference mockups while preserving the current catalog and commerce contracts.

## Goal

Bring the current Lumenora storefront to approximately 80–90% visual parity with the approved Home and Shop All mockups:

- warm ivory canvas, ink typography, oxblood campaign accents, and muted sage editorial panels;
- restrained centered Lumenora masthead;
- still-life hero photography with editorial serif headlines;
- real catalog products, brands, filters, wishlist, and Quick Add behavior.

This is a presentation pass on the existing implementation, not a commerce or schema rewrite.

## Architecture

Keep the current PHP server-rendered boundaries:

- `index.php` composes Home sections and requests catalog-backed brand/product data.
- `shop.php` owns query normalization, filtering, sorting, search, result rendering, and the Shop All campaign insert.
- `partials/product-card.php` remains the shared product-card contract.
- `lib/home_catalog.php` provides deterministic Home catalog selectors, including unique brands.
- `header.php` and `footer.php` retain existing navigation and commerce behavior.
- `css/home-editorial.css` and `css/editorial-commerce.css` contain the scoped visual and responsive changes.

## Home composition

Home order follows the reference:

1. Header.
2. Full-width still-life hero with “Less routine. More ritual.” and Shop the Edit CTA.
3. Database-backed “The Houses We Curate” brand rail.
4. Four shelves: Skincare, Bodycare, Suncare, Fragrance.
5. Trust strip.
6. Morning Sequence using real products.
7. Compositions for the Skin.
8. Oxblood “Many houses. One considered edit.” campaign block.
9. Beauty Quiz split panel.
10. Cleanse / Treat / Protect ritual module.
11. New & Most Loved real-product row.
12. Lumenora Journal.
13. Existing newsletter and footer.

The brand rail removes blank/duplicate brands, preserves display names, sorts deterministically, and links each brand to the existing Shop All brand filter.

## Shop All composition

Shop All follows the reference catalog hierarchy:

1. Header.
2. Split editorial hero with dynamic product and brand counts.
3. Category/filter toolbar.
4. Four-column desktop product grid, two-column tablet/mobile grid.
5. Real product cards with image, optional tag, brand, name, benefit/type, rating, size, price, wishlist, and Quick Add.
6. Editorial campaign insert after the catalog products.
7. Existing footer.

The existing filter, sort, search, empty-state, product-link, wishlist, and cart contracts remain authoritative.

## Data and media rules

- Product metadata, IDs, prices, sale prices, brands, ratings, sizes, badges, and product images come from `getProducts()` and the shared product-card partial.
- Home selections remain catalog-backed; no product metadata is hard-coded in the composition.
- Editorial/campaign images may use existing local or licensed assets.
- Missing product media continues to use the existing placeholder/error fallback.
- No checkout, cart quote, wishlist storage, authentication, or unrelated schema behavior changes are in scope.

## Responsive and accessibility behavior

- Desktop uses generous centered gutters, four-up Home collections, and four-up Shop All cards.
- Tablet reduces collections and catalog cards to two-up and allows the toolbar to wrap into deliberate rows.
- Mobile stacks editorial modules, keeps a two-column product grid, and makes the brand rail horizontally scrollable without page overflow.
- Icon controls remain labelled; keyboard focus remains visible; headings remain semantic.
- No new autoplay is required; reduced-motion preferences are respected.

## Verification

Run PHP syntax and contract tests for Home, Shop All, catalog helpers, interactions, and responsive selectors. Render both pages at 1440px, 1024px, and 390px and confirm:

- hero → brand rail → collection ordering;
- brand links filter Shop All correctly;
- real catalog product IDs and images are rendered;
- Quick Add and wishlist hooks remain present;
- no broken local images, runtime errors, or horizontal overflow;
- the local session warning does not pollute verification captures.

