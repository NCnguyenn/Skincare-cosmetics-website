# Lumenora Use-Case Overview Archify Design

## Goal

Create a standalone UML Use Case overview for the current Lumenora PHP/MySQL e-commerce system, with exactly four external actors, one system boundary, all requested atomic use cases, and visually separated relationship corridors.

## Repository evidence

- `README.md` confirms public catalog, product details, Quiz recommendations, browser-local Cart/Wishlist, canonical quote, authenticated/profile-complete Checkout, orders, profile/address management, Admin modules, and SePay webhook processing.
- `lib/checkout_service.php` creates orders, snapshots shipping addresses and order items, creates pending payment records, applies promotions, and requires an active profile-complete customer.
- `lib/admin_catalog_service.php` supports product create/edit, taxonomy references, price/stock changes, image uploads, and active/inactive status only; activation requires a valid primary image.
- `lib/admin_order_service.php`, `lib/admin_customer_service.php`, `lib/admin_content_service.php`, and `lib/admin_settings_service.php` support the requested Admin operations and status updates.
- `sepay_webhook.php` authenticates a token, extracts an order number, verifies incoming transfer amount, updates payment status, and moves the order to processing.
- Relevant migrations and tests cover identity, addresses, catalog, blog/content, shipping, promotions, orders, payments, Admin status transitions, and SePay security.

## Scope and counts

- Exactly 4 actors: `Visitor / Guest`, `Authenticated Customer`, `Admin`, `SePay`.
- Exactly 1 boundary: `Lumenora E-commerce System`.
- Exactly 74 use cases, matching the six groups in the user specification.
- 30 actor associations, 42 `<<include>>` relationships, 7 `<<extend>>` relationships, and 1 Customer-to-Visitor generalization.
- No `Delete Product` use case; product removal is represented by `Deactivate Product`.

## Rendering architecture

Use a custom Archify fallback because Archify has no native UML Use Case schema. `scripts/lumenora-use-case-model.mjs` is the authoritative model, and its `writeModelJson()` function is the only JSON writer. `docs/lumenora-use-case-overview-archify.json`, `.svg`, and `.html` are generated outputs; do not edit them as sources. A deterministic Node generator writes the standalone HTML and separate SVG from that model. The HTML embeds the same SVG and exposes light/dark theme, pan, zoom, reset, and case-insensitive focus search without external runtime dependencies.

All actor, group, use-case, note, and relationship coordinates live in the JSON model. The SVG generator contains drawing primitives and derived endpoint math only; it does not contain scattered node coordinates.

## Layout and geometry

- Actors remain outside the boundary: Visitor / Guest upper-left, Authenticated Customer lower-left, Admin upper-right, SePay lower-right.
- The boundary is centered and contains only six lightly tinted dashed group rectangles and ellipse use cases.
- Use cases use a multi-column staggered grid. Primary use cases sit near their actor rail; included children occupy adjacent columns.
- Associations use outer actor corridors. Include relationships use group-local include corridors; extend relationships use separate corridors with distinct offsets.
- Edge endpoints are calculated on ellipse boundaries. A custom validator checks bounding boxes, segment bounds, unrelated ellipse crossings, relation-label overlap, and actor/boundary placement.
- The visual palette follows the requested navy boundary, teal Discovery, blue Customer, orange Admin, and purple Payment colors.

## Constraints shown in the diagram

- Checkout note: `{authenticated customer}`, `{profile completed}`, `{cart not empty}`.
- Cart/Wishlist note: `Browser-local storage only`.
- Activate Product note: `Requires valid primary image`.
- Product retention note: `Historical products and orders are retained; product removal is represented by Deactivate Product.`

## Verification and delivery

1. Run Archify doctor before authoring.
2. Run the custom validator after the first candidate and after every focused geometry edit.
3. Render the standalone HTML with Puppeteer Core, capture page/console errors, and export a high-resolution PNG. The receipt remains failed with `visualReview: "pending"` until a reviewer has inspected the PNG and deliberately reruns the renderer with `LUMENORA_VISUAL_REVIEW=pass`.
4. Inspect the PNG with `view_image` for clipping, label collisions, crossing lines, actor placement, and correct arrow directions.
5. Freeze the final model and report the four requested artifact paths plus `docs/lumenora-use-case-overview-validation.json`.
