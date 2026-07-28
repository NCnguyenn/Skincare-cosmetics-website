# Lumenora Shop All — Balanced Luxury Retail Refinement

**Date:** 2026-07-28  
**Status:** Approved  
**Scope:** Proportion and responsive-layout refinement of the implemented Shop All V2

## Goal

Rebalance the Shop All page so the product grid feels commercially useful without overpowering the hero and editorial content. Preserve the existing ivory, ink, oxblood, and sand palette; the current product data; filtering and sorting; wishlist; and cart behavior.

## Approved direction

Use a **Balanced Luxury Retail** layout:

- five compact product cards per row on wide desktop;
- three cards per row on tablet;
- two cards per row on mobile;
- a larger, more confident hero;
- a taller Hydration Edit with clearer editorial hierarchy;
- a toolbar whose categories, result count, search, sort, and filter controls read as intentional groups.

## Product-card system

### Wide desktop

- Use five equal columns from 1280px upward.
- Keep product imagery prominent but reduce each card's footprint by roughly 20–25% compared with the current four-column layout.
- Use a slightly squarer media ratio so the grid is easier to scan vertically.
- Keep brand, product name, one-line benefit, size, rating, and price.
- Keep Quick Add collapsed until hover or keyboard focus. It must remain the existing `data-action="add-cart"` control.

### Tablet and mobile

- Use three columns from 768px through 1279px.
- Use two columns below 768px.
- Compact type and spacing on mobile without removing essential purchase information.
- Quick Add remains available through focus/tap and must not create horizontal overflow.

## Hero

- Increase desktop hero height to approximately 26–30rem.
- Give the headline, supporting copy, and stats more separation.
- Enlarge the image area so it anchors the top of the page rather than reading like a small banner.
- Preserve the current semantic heading structure and dynamic product/brand counts.
- On mobile, keep the image-first stack and a controlled height so the first product row remains reachable.

## Toolbar

- Preserve the sticky behavior.
- Keep category tabs as the primary control group.
- Place the result count next to the tabs.
- Keep product search visually separate but aligned with sort and filter.
- At tablet widths, allow wrapping into two deliberate rows rather than compressing controls.
- At mobile widths, retain horizontally scrollable tabs and full-width search, followed by sort/filter.

## Hydration Edit

- Increase the desktop minimum height to approximately 20–22rem.
- Keep three zones: editorial copy, campaign image, and three curated products.
- Give the image the largest visual weight.
- Keep curated product tiles compact so they support the campaign rather than compete with the main grid.
- At tablet widths, use a two-column copy/image row with curated products spanning the full row below.
- At mobile widths, stack image, copy, then products.

## Visual rhythm

- Reduce the product grid's vertical gaps slightly after cards become smaller.
- Increase spacing before and after the Hydration Edit.
- Maintain consistent left/right page gutters across hero, toolbar, product grid, and editorial block.
- Do not introduce new colors, shadows, gradients, or decorative components outside the approved V2 language.

## Functional constraints

- Filtering, sorting, search, wishlist, product links, and cart actions must remain unchanged.
- The Hydration Edit must remain after exactly eight products when at least nine products are available.
- Existing empty-state behavior must remain unchanged.
- No change is required to product data or unrelated Home/SePay work.

## Verification

- Run the existing Shop All editorial contract.
- Run the Lumenora brand contract.
- Run the Balanced Luxury V2 contract.
- Lint modified PHP files.
- Render at 1440px, 1024px, and 390px.
- Verify zero horizontal overflow, valid local image responses, the Hydration Edit position, and product-card metadata.
- Visually inspect the final desktop and mobile screenshots for hierarchy and proportions.

