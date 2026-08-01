# Home and Shop All Product Card Parity Design

**Date:** 2026-08-01
**Status:** Approved direction 1

## Goal

Make every Home product card use the same visual component contract as the Shop All card shown in the reference image, while preserving the Home sections' existing grid geometry and card footprint.

## Context

Home and Shop All already render the same `partials/product-card.php` partial and load the focused `css/product-card.css` stylesheet. The visual mismatch comes from legacy Home-only rules in `css/home-editorial.css`: the compositions cards hide benefit, size, rating, wishlist, and add-to-cart content, while the new-edit cards override the shared frame, typography, padding, and CTA treatment. These rules prevent the shared stylesheet from being the final authority for Home cards.

## Design

- Keep `partials/product-card.php`, product data, links, badge rendering, and all cart/wishlist/quick-view data attributes intact.
- Treat `css/product-card.css` as the final visual authority for both `body.editorial-commerce-shop .ec-shop-grid .ec-product-card` and `body.editorial-commerce-home .ec-home .ec-product-card`.
- Apply the same card internals on Home and Shop All: ivory outer frame, media treatment, badge placement, visible eye/heart actions, brand label, two-line product name, benefit copy, size, rating, price, and full-width ink Add to Cart button with oxblood hover/focus state.
- Remove or override Home-only declarations that hide shared card content, make the CTA transparent, or reduce Home card typography to a different component style. The parity override must be loaded after legacy Home CSS and may use `!important` only where necessary to defeat an existing Home `!important` rule.
- Preserve Home-only geometry: section placement, grid column count, grid gap, card width/height footprint, media dimensions/aspect ratio, section padding, and responsive breakpoints remain unchanged.
- Preserve Shop All geometry and existing interactions. The change is limited to making Home card internals match Shop All.

## Scope

### In scope

- Final shared card styling and targeted Home parity overrides in `css/product-card.css`.
- Contract assertions proving shared Home/Shop selectors and visible Home card content/actions.
- Browser comparison of Home and Shop All computed card internals at desktop and mobile widths, allowing the documented Home geometry differences.

### Out of scope

- Changing the product card PHP markup or commerce action hooks unless a contract exposes a missing parity hook.
- Changing product data, copy, prices, images, grid column counts, or section spacing.
- Redesigning unrelated Home sections, Shop All filters, or global navigation.

## Testing

1. Extend the product-card contract with a failing assertion for the Home parity authority and visible content/actions.
2. Run the focused contract and confirm it fails before the parity override exists.
3. Add the minimal shared/parity CSS override.
4. Run the focused contract, PHP syntax checks, and existing Home/Shop contracts.
5. Render Home and Shop All at desktop and mobile widths and compare card internals: computed font, colors, borders, media treatment, action visibility, metadata display, CTA treatment, and hover/focus behavior. Assert that Home grid/card dimensions remain unchanged.
6. Inspect the diff and confirm unrelated working-tree changes remain untouched.
