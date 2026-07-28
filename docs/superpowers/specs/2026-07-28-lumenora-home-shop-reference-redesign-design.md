# Lumenora Home + Shop All — Reference-Led Redesign

**Date:** 2026-07-28  
**Status:** Approved mockup; implementation pending  
**Scope:** Rework the public Home and Shop All presentation to closely follow the two supplied Lumenora reference screenshots, while preserving the existing catalog, commerce behavior, and responsive accessibility.

## Goal

Bring the current Home and Shop All pages back to the editorial luxury language shown in the supplied references:

- warm ivory canvas, ink typography, oxblood accents, muted sage editorial panels;
- compact centered Lumenora masthead with restrained navigation and utility icons;
- large still-life photography, generous serif headlines, and quiet uppercase labels;
- real product cards, filters, wishlist controls, and Quick Add behavior from the current application.

The approved mockup files are:

- `docs/mockups/lumenora-home-mockup-v1.png`
- `docs/mockups/lumenora-shop-all-mockup-v1.png`

The final implementation may use different local/licensed imagery where necessary, but should preserve the mockup's composition, hierarchy, and palette.

## Approved Home direction

Home is an editorial commerce landing page, ordered as:

1. Existing site header.
2. Full-width still-life hero with “Less routine. More ritual.”, supporting copy, and Shop the Edit CTA.
3. **The Houses We Curate brand block immediately below the hero.** It shows a configurable list of unique brand names from the real catalog and an Explore All Brands link.
4. “Four shelves. Many houses.” introduction.
5. Four collection tiles: Skincare, Bodycare, Suncare, Fragrance.
6. Trust strip for authentication, shipping, curation, and returns.
7. Morning Sequence split editorial module with three real products.
8. Compositions for the Skin asymmetric editorial product story.
9. Oxblood “Many houses. One considered edit.” brand story.
10. Beauty Quiz split panel.
11. Cleanse / Treat / Protect three-step ritual module.
12. New & Most Loved real product row.
13. Lumenora Journal feature and supporting articles.
14. Existing newsletter and footer.

The brand block is intentionally near the top so visitors understand Lumenora is a multi-brand marketplace before reaching the deeper editorial sections. Its list, count, order, and links must be easy to adjust later.

## Approved Shop All direction

Shop All follows the supplied catalog screenshot:

1. Existing site header.
2. Split hero: ivory editorial copy on the left, still-life product image on the right, dynamic product and brand counts.
3. Toolbar with category tabs, result count, All Filters, search (where supported), and Featured sort.
4. Four-column desktop product grid using real filtered catalog products.
5. Product cards with image, optional New/Sale/Best Seller badge, brand, name, type/benefit line, rating, size, price, wishlist control, and Quick Add.
6. Editorial campaign insert after the catalog: muted sage copy with an oxblood/dark botanical image.
7. Existing near-black footer.

The existing filtering, sorting, search, pagination/empty state, product links, wishlist, and cart actions remain the source of truth. The redesign changes hierarchy and styling, not the commerce contract.

## Data and asset rules

- Product names, IDs, prices, sale prices, brands, ratings, sizes, badges, images, links, and cart actions come from `getProducts()` and the existing product-card contract.
- `getProducts()` remains database-first with the current JSON fallback for local resilience.
- Home product modules select real catalog rows; no product names, prices, or image paths are invented in PHP.
- The Home brand block derives unique non-empty brand names from the same catalog and links each brand to the existing Shop All brand filter.
- Hero, editorial, category, and campaign imagery may use existing local/licensed assets; product media must use the catalog image paths.
- If a local image is missing, preserve the existing placeholder/error fallback instead of fabricating a product image.

## Component boundaries

- `index.php`: Home section order, catalog selection, dynamic brand list, and semantic markup.
- `shop.php`: Shop hero, toolbar, filtered product output, editorial insert placement, and existing query-state behavior.
- `partials/product-card.php`: shared product-card metadata and commerce hooks; styling changes must not remove `data-action="add-cart"` or wishlist attributes.
- `css/editorial-commerce.css` and `css/home-editorial.css`: page-scoped layout, type, color, spacing, and responsive rules.
- `header.php` / `footer.php`: reuse existing global behavior; only make scoped visual adjustments required for masthead/footer parity.
- `lib/home_catalog.php`: keep selection helpers deterministic and catalog-backed; add only focused helpers needed by the brand block.

## Responsive behavior

- Desktop: centered max-width content with the reference's generous gutters; Home collection tiles remain four-up; Shop All remains four-up.
- Tablet: Home collection tiles become two-up and product grids become two-up; Shop All toolbar may wrap into two deliberate rows.
- Mobile: hero becomes a controlled image-first stack; brand names become a horizontally scrollable or wrapped list; product grids become two-up without horizontal overflow; editorial modules stack in reading order.
- Respect `prefers-reduced-motion`; no autoplay is required for the new composition.
- Keep all headings semantic, links keyboard reachable, focus states visible, and icon controls labelled.

## Verification

- Run PHP syntax checks for all modified PHP files.
- Run existing Home editorial, catalog, responsive, interaction, Lumenora brand, and Shop All contract tests.
- Render Home and Shop All at 1440px, 1024px, and 390px.
- Confirm zero horizontal overflow and no broken local image responses.
- Confirm the Home brand block appears directly below the hero and contains only catalog-derived brands.
- Confirm Shop All product cards preserve real catalog metadata, filters, sorting, wishlist, and Quick Add behavior.

## Out of scope

- Replacing the database schema or product catalog.
- Changing checkout, cart quote, wishlist storage, authentication, or order behavior.
- Adding a new brand-management admin workflow; the first version only derives and displays existing catalog brands.

