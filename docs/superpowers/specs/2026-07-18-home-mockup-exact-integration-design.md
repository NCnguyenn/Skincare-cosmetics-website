# Lumenora Home Mockup Integration Design

## Objective

Rebuild the current Lumenora Home page so its desktop and mobile presentations closely reproduce the two approved mockups, including visible brand names, product names, prices, ratings, review counts, editorial copy, component proportions, spacing, and section order. The result must remain a real commerce interface: brand links, product links, wishlist, cart, Shop filtering, Product details, Quiz navigation, and Checkout must use valid catalog records rather than display-only aliases.

## Approved Direction

Use a fully integrated mockup catalog. Keep the existing catalog intact and add every brand and product needed by the desktop and mobile Home compositions. Each visible mockup product receives a stable catalog identifier, a canonical server-side price, stock, product details, rating metadata, and local image assets. Home may select different approved records for desktop and mobile because the two mockups intentionally contain different brands and products.

The implementation must not relabel an existing product only on Home. A product's brand, name, price, image, and detail content must remain consistent when the customer moves from Home to Shop, Product, Wishlist, Cart, and Checkout.

## Visual System

- Background: warm ivory paper with restrained white content surfaces.
- Primary text: near-black charcoal.
- Accent: oxblood for the mobile primary actions, editorial campaign, and newsletter.
- Supporting accent: muted botanical olive where the mockup uses foliage or circular quick-add controls.
- Display type: elegant high-contrast serif for headlines, product names, and editorial titles.
- Utility type: compact sans-serif with tracked uppercase labels for navigation, metadata, ratings, and calls to action.
- Shape language: square corners, thin rules, light borders, and minimal shadow.
- Controls: at least 44 CSS pixels high on touch layouts and fully usable without hover.

The supplied mockups are flattened reference images rather than source assets. The page must therefore be implemented as real HTML/CSS. Local imagery may be cropped, optimized, or recreated to match the reference composition and warm directional light; the full mockup image must not be used as a non-interactive page background.

## Desktop Composition

The desktop layout follows this order and density:

1. Minimal header with compact navigation on the left, centered Lumenora wordmark, and search/account/bag actions on the right.
2. Wide hero directly beneath the header, with the approved "Skin, edited with light." headline and two actions over a warm model-and-product composition.
3. Single-line brand discovery rail using the desktop mockup brand names.
4. "Shop by Concern" row with four photographic cards.
5. "Best Sellers" grid with four complete product cards showing image, brand, name, price, rating, review count, wishlist, and persistent Add to Bag.
6. Oxblood-and-image cover story block.
7. "The Ritual Edit" row with four integrated catalog products and a Shop the Event action.
8. Three-step ritual guide with an adjacent Skin Quiz callout.
9. Three customer review panels followed by compact trust indicators.
10. Oxblood newsletter bar and a low-height grouped footer.

Desktop content width, section rules, card gaps, and vertical rhythm must track the reference rather than the current oversized editorial layout. The hero remains the main visual anchor, while later sections stay compact enough for the full commerce journey to remain visible in a long-page scan.

## Mobile Composition

At the mobile breakpoint, Home uses the mockup's dedicated composition rather than merely stacking the desktop page:

1. Header with hamburger, centered wordmark, and bag action.
2. Portrait-oriented split hero with the approved headline and two full-width actions.
3. Five-name brand discovery rail.
4. Two-by-two concern grid with horizontal image-and-copy cards.
5. Two visible mobile Best Seller cards with side-by-side image and details.
6. Horizontal editorial cover story.
7. Four-item Ritual Edit strip.
8. Three compact ritual steps.
9. Three community reviews.
10. Oxblood newsletter, accordion-style footer groups, social links, and copyright.

Desktop-only and mobile-only Home selections may coexist in the document but must be hidden from both layout and assistive technology at the breakpoint where they are not used. Every visible product remains a valid catalog product and every visible action remains interactive.

## Catalog and Data Integration

Add the mockup brands to both catalog sources used by the application: the JSON-backed runtime catalog and the re-runnable database seed. Add corresponding mockup product records with consistent identifiers and values across both sources. Required product fields include:

- stable legacy/catalog identifier and slug;
- brand and category/type relationships;
- canonical USD price and stock;
- short description, product detail, benefits, and usage copy;
- rating and review count shown in the mockup;
- best-seller or ritual selection flags where required;
- primary local image and optional gallery images.

Shop filters must expose the added brands. Product links must resolve through `product.php?id=<catalog-id>`. Shared product action hooks must continue to use the canonical identifier, name, price, and image. Checkout must reload the catalog record server-side and calculate using its canonical price.

## Component and Interaction Boundaries

- `index.php` owns Home section order and curated desktop/mobile selections.
- A focused Home catalog helper owns the stable mockup product/brand identifiers and selection logic.
- The shared product card remains the source for commerce actions when its structure can reproduce the reference; Home-specific variants may be added without changing behavior on other pages.
- `header.php` and `footer.php` expose Home-only visual variants while preserving existing markup and behavior elsewhere.
- Home CSS is scoped beneath the Home body class to prevent regressions on Shop, Product, Cart, and Checkout.
- Existing delegated `data-action="add-cart"` and `data-action="toggle-wish"` behavior remains the interaction contract.

All navigation targets must be real: hero and event actions lead to Shop filters, concern cards lead to suitable catalog queries, brand links open filtered Shop results, product media/names open Product details, and quiz actions open the existing Quiz page.

## Responsive and Accessibility Requirements

- No horizontal page overflow at 390, 768, 1024, 1280, or 1440 CSS pixels.
- Exactly one Home `h1`; subsequent section titles use a logical heading hierarchy.
- Decorative imagery uses empty alternative text; product and editorial imagery receives meaningful text.
- Hidden breakpoint-specific content is removed from keyboard and screen-reader access.
- Focus indicators remain visible against ivory, image, charcoal, and oxblood surfaces.
- Primary touch controls meet the 44-pixel target size.
- Product actions and prices never depend on hover.
- Motion respects `prefers-reduced-motion`.

## Testing and Verification

Implementation follows a test-first cycle.

1. A Home source contract test first fails on the missing approved section order, copy, brand/product names, price markers, responsive variants, and required action hooks.
2. A catalog integration test first fails until every mockup brand and product has a unique identifier, correct canonical price, valid local image, and consistent JSON/seed representation.
3. PHP syntax and existing catalog/cart/checkout tests run after each relevant change.
4. Browser checks cover 1440-pixel desktop and 390-pixel mobile first, then intermediate breakpoints. They assert one H1, no overflow, visible action controls, correct breakpoint content, valid links, cart/wishlist updates, Product consistency, and Cart/Checkout price consistency.
5. Fresh full-page screenshots are compared against both approved mockups. Typography scale, crop, gaps, borders, section height, and footer density are refined until the page rhythm closely matches the references.

## Scope Boundaries

This work redesigns Home and adds the catalog records required for real cross-page interactions. It does not redesign the visual layout of Shop, Product, Wishlist, Cart, Checkout, or Quiz. Those pages retain their current UI but must display and process the newly integrated mockup brands and products correctly.

Existing unrelated dirty worktree changes must be preserved. Implementation commits, if requested later, must stage only files belonging to this feature.
