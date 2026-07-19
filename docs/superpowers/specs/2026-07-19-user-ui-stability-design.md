# User UI Stability Design

**Date:** 2026-07-19  
**Scope:** Stabilize the existing PHP/MySQL User storefront before Admin UI/database work.

## Goal

Make the User storefront consistent and safe across catalog discovery, product details, cart, wishlist, checkout, navigation, and persisted catalog data. The User experience must use MySQL as the source of truth and must not display stale prices, invented product metadata, or broken product media.

## Decisions

### 1. Catalog visibility and media readiness

- MySQL remains the source of truth for product availability.
- The ten active records without a complete local image set are marked `inactive` by a forward-only migration. They remain in the database for later Admin media upload and reactivation.
- The PHP catalog layer also validates the primary image path with one URL-decoding pass before exposing a product to User catalog pages. This is defense in depth if an image is removed after the migration.
- Product Detail must never render a missing image URL. A missing or unavailable product redirects to Shop; a missing gallery image uses the shared placeholder only where a product remains otherwise renderable.
- Products with encoded percent characters in paths are considered valid after URL decoding; valid encoded paths must not be accidentally filtered out.

### 2. Canonical product presentation

- Home, Shop, Product Detail, Wishlist, Cart, and recommendation blocks use the same current product fields: ID, name, price, image, stock, brand, and description.
- The Home “Ritual Edit” remains editorial in copy, but each add-to-cart action uses the real product name, real DB price, and real product ID. No static invented bundle price may be attached to a single product ID.
- Real bundles, if needed later, are a separate Admin-managed domain object and are out of this stabilization scope.

### 3. Cart and Wishlist persistence

- Cart local storage is normalized to `{ id, quantity }` entries only.
- Wishlist local storage is normalized to `{ id }` entries only.
- Legacy entries containing names, prices, or images are migrated on page load. Invalid or inactive User-catalog IDs are removed.
- Current product metadata is hydrated from the server-rendered catalog map on every page load. A price/name/image change in MySQL therefore becomes visible immediately in Cart and Wishlist.
- Cart remains browser-local in this phase; cross-device account synchronization is intentionally deferred to a future authenticated persistence feature.

### 4. One quote path

- Cart preview and authenticated Checkout both call the same `quoteCheckout()` service logic.
- A read-only cart quote endpoint accepts product IDs, quantities, shipping code, and promotion code and returns canonical line items and totals.
- Client-side Cart no longer hardcodes shipping fees, promotion rules, or tax calculations. Client code renders the server response and invalidates the displayed quote whenever inputs change.
- Checkout remains authoritative and re-quotes immediately before order placement.

### 5. Navigation, branding, and data quality

- Every User-facing footer link must resolve to a real internal page or a real URL; no placeholder `href="#"` remains.
- Apache’s ErrorDocument points to the project’s actual `/Lumenora/404.php` path in the current Laragon deployment.
- Visible legacy “GlowCare” copy is replaced with “Lumenora” unless it is an internal storage key that is intentionally kept for backward-compatible localStorage migration.
- Known mojibake in product data is corrected by migration and in the catalog seed so fresh installations receive clean UTF-8 text.

## Error handling

- Missing/invalid catalog products are treated as unavailable to User discovery and redirect to Shop.
- Invalid cart entries are removed locally and reported through the existing toast/status pattern.
- Quote errors show a clear recoverable message and disable checkout actions until a fresh quote succeeds.
- API responses remain JSON with explicit `ok`, `code`, and `error` fields.
- No client-provided name, price, image, promotion result, tax, or shipping amount is trusted for persisted orders.

## Verification requirements

- Add failing tests before production changes for media visibility, stale storage hydration, Ritual metadata, canonical Cart quote, footer/404 contracts, and encoding corrections.
- Run PHP lint across project PHP files.
- Run all existing PHP service/HTTP tests and JavaScript tests.
- Run browser smoke tests for desktop and mobile public pages, including scrolling Shop, opening all catalog-eligible product details, Cart/Wishlist interactions, search/filter navigation, and unauthenticated Checkout redirect.
- Confirm no User-facing internal request returns 404 except an intentionally invalid URL, which must render the project 404 page.

## Out of scope

- Admin UI and Admin database screens.
- Cross-device persistent Cart/Wishlist synchronization.
- Payment provider integration; existing simulated COD and bank transfer behavior remains unchanged.
- Creating new bundle/catalog content beyond removing invented Ritual pricing.
