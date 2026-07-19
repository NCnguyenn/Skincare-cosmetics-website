# Lumenora Home — Editorial Commerce Design

**Date:** 2026-07-15

**Scope:** Home page only

**Language:** English

**Approved direction:** Editorial Commerce

## 1. Goal

Redesign the Lumenora Home page as a premium editorial-commerce experience inspired by the supplied mockups. The page must feel like a carefully art-directed beauty publication while remaining a clear shopping interface for a multi-brand retailer.

The page must position Lumenora as a marketplace and curator, not as the manufacturer of the products it sells. Product names, brands, prices, ratings, reviews, promotional prices, and product images must come from the existing catalog. Campaign imagery may be created specifically for the Home page, but it must remain editorial and must not display invented brand labels or imply that Lumenora manufactures the pictured products.

This specification supersedes the Home-page portions of `2026-07-14-editorial-commerce-home-shop-design.md` where they conflict. It does not supersede that document's Shop All design.

## 2. Scope

### In scope

- Redesign the Home page content flow and presentation.
- Retain the existing header and footer structure and behavior, with Home-scoped visual refinements.
- Select real products from the same catalog used by Shop All.
- Reuse the shared product card and preserve product, wishlist, and add-to-cart behavior.
- Create one Home hero image and category campaign images in the approved visual direction.
- Add New In, Best Sellers, Brand Discovery, Shop by Category, Seasonal Event, More to Discover, marketplace benefits, and newsletter content.
- Provide responsive, accessible, and failure-safe behavior.

### Out of scope

- Redesigning Shop All or changing its filtering behavior.
- Changing the database schema or inventing catalog fields.
- Rebuilding the shared header or footer components.
- Redesigning product detail, cart, checkout, wishlist, account, blog, or authentication pages.
- Adding an automatic carousel, parallax, a new frontend framework, or a new animation dependency.
- Displaying invented publication endorsements, ratings, reviews, discounts, product descriptions, or brand names.

## 3. Visual foundation

### Palette

| Token | Value | Use |
|---|---:|---|
| Warm paper | `#F7F5F0` | Primary Home background |
| White | `#FFFFFF` | Header, product media, high-contrast surfaces |
| Ink | `#171717` | Primary text and controls |
| Muted ink | `rgba(23, 23, 23, 0.64)` | Supporting copy and metadata |
| Rule | `rgba(23, 23, 23, 0.18)` | Hairline dividers |
| Black | `#050505` | Newsletter and selected campaign blocks |

The design uses flat color fields, hairline rules, typography, photography, and white space. It does not use gradients, decorative shadows, glass effects, or large rounded corners.

### Typography

- Retain the currently loaded Cormorant Garamond and Manrope families.
- Use Cormorant Garamond for the masthead, hero headline, editorial headings, and category titles.
- Use Manrope for navigation, kickers, body copy, prices, ratings, product metadata, buttons, and form controls.
- Display typography may be large but must preserve readable line lengths and deliberate line breaks.
- Product information remains compact and factual.

### Header and footer

- Preserve all current header links, icons, menus, search, profile, wishlist, and cart behavior.
- On Home only, use a white header, ink controls, a large serif logo, and a thin bottom rule.
- Preserve the existing footer structure and links. Home-specific content must connect cleanly to the footer without restyling unrelated pages.
- Header and footer refinements must be scoped beneath the existing Home/editorial body class.

## 4. Home content flow

The approved order is:

1. Hero
2. Discover the Brands
3. New In Spotlight
4. Best Sellers
5. Shop by Category
6. Seasonal Event
7. More to Discover
8. Marketplace Benefits
9. Newsletter
10. Existing Footer

### 4.1 Hero

- Use an inset, boxed composition with breathing room on desktop rather than a viewport-wide image.
- Desktop media ratio is approximately `16:7`.
- The campaign image shows a premium beauty still life on pale stone with angled sunlight, natural shadows, warm neutrals, and a restrained green botanical accent.
- The image must contain no invented readable branding and must not imply that Lumenora manufactures a pictured formula.
- Place copy over a naturally darker or deliberately reserved area of the image:
  - kicker: `THE SUMMER EDIT`
  - headline: `Less routine. More ritual.`
  - supporting copy: `A seasonal edit across skin, body and sun.`
  - primary CTA: `SHOP THE EDIT`
  - secondary CTA: `EXPLORE BRANDS →`
- `SHOP THE EDIT` links to the relevant Shop All collection or the unfiltered catalog when no stable seasonal query exists.
- `EXPLORE BRANDS` links to the Shop All Brand filter deep link already supported by the project.
- The hero image loads eagerly with explicit dimensions and high fetch priority.
- Mobile uses a portrait crop with a controlled focal point, readable contrast, stacked or wrapping actions, and no horizontal overflow.

### 4.2 Discover the Brands

- Replace the unverified `As Seen In` publication list with `DISCOVER THE BRANDS`.
- Build the visible brand list from unique, non-empty catalog brand values.
- Brand names link to stable Shop All brand-filter URLs when the current catalog/filter implementation supports them.
- The list may horizontally scroll on narrow screens but must not auto-move.
- If fewer than two valid brands exist, omit the section rather than rendering placeholder names.

### 4.3 New In Spotlight

- Use a two-column editorial split modeled on the supplied mockup: large product media on one side and commercial information on the other.
- Select one renderable item from current New In data, falling back to the first eligible catalog product.
- Display only available catalog fields in this order: kicker, brand, product name, price, description, rating and review count, primary action, product-detail link.
- Do not substitute sample copy or sample review counts when catalog metadata is absent.
- The primary purchase action must use the existing add-to-cart behavior rather than a product-detail link styled as a cart button.
- The product-detail action remains a normal link.
- On mobile, place media before copy unless testing shows that copy-first materially improves purchase clarity.

### 4.4 Best Sellers

- Present up to six unique catalog best sellers in a stable horizontal row on wide desktop.
- Use the shared product-card partial with brand-first hierarchy, product link, wishlist, price, optional rating/reviews, and existing add-to-cart hooks.
- Desktop shows six columns when space permits and reduces columns at intermediate widths without shrinking text below a legible size.
- Mobile uses a user-controlled horizontal scroll with CSS scroll snap and a visible partial next card as an affordance.
- There is no automatic playback, carousel timer, or hidden-only navigation.
- `VIEW ALL →` links to the existing Best Sellers catalog view.

### 4.5 Shop by Category

- Present three large visual destinations: `SKINCARE`, `BODYCARE`, and `SUNCARE`.
- Category images use campaign/lifestyle photography rather than catalog product-card imagery.
- Titles appear in large white serif type near the lower edge over a controlled darkening treatment when necessary for contrast. The treatment may be a solid translucent scrim but not a decorative gradient.
- Each card links to the matching Shop All category filter.
- Desktop uses three equal or lightly asymmetric columns; mobile stacks the cards.

### 4.6 Seasonal Event

- Add one editorial campaign block titled `THE SUMMER BEAUTY EVENT`.
- Curate eligible hydration and sun-care products from existing catalog categories/types.
- The block may use a wide campaign image plus short, concrete copy and one CTA.
- It is a seasonal collection by default, not a sale claim.
- Display a discount, original price, percentage, or `SALE` label only when the catalog provides valid promotion data for that product.
- If no eligible seasonal products exist, omit the product subset and link to the closest stable category collection; never invent products or promotional terms.

### 4.7 More to Discover

- Display a secondary grid of unique catalog products not already used in New In Spotlight or Best Sellers where enough products are available.
- Use the shared product card and the same brand-first metadata order.
- Show four columns on wide desktop, three on tablet/laptop, and two on mobile.
- Do not duplicate a product solely to fill the final row.
- `SHOP ALL →` links to the complete Shop All catalog.

### 4.8 Marketplace Benefits

Replace manufacturer-style `Why Choose Us` claims with a ruled four-column strip describing Lumenora's role:

- `MULTI-BRAND SELECTION` — A considered assortment across established and emerging beauty brands.
- `COMPARE IN ONE PLACE` — Browse products, formats, and prices in one consistent catalog.
- `GUIDED DISCOVERY` — Navigate by category, product type, and skin compatibility.
- `ONE SEAMLESS BASKET` — Add products from across the selection to one shopping flow.

The strip uses simple line icons only if the existing icon system can supply them consistently. Copy, rules, and spacing carry the design; it must not become a group of raised cards.

### 4.9 Newsletter

- Use a black editorial block titled `THE EDIT`.
- Supporting copy: `Curated beauty intelligence, delivered to your inbox.`
- Include one labeled email input and one `SUBSCRIBE` button.
- Submit through the existing `subscribe.php` flow.
- Provide clear idle, submitting, success, invalid-email, and server-error states.
- Status messages must be announced to assistive technology and must not depend on color alone.

## 5. Component and data boundaries

### Page template

- `index.php` owns Home section order and selection of New In, Best Sellers, Seasonal Event, and More to Discover subsets.
- Selection helpers must return unique products and must not mutate catalog data.
- The page template must not hard-code product names, prices, brands, ratings, reviews, or descriptions.

### Product cards

- Continue using `partials/product-card.php` for Best Sellers and More to Discover.
- Preserve existing data attributes and JavaScript hooks for wishlist and add-to-cart behavior.
- Optional fields are omitted without empty visual gaps.

### Styles

- Keep Home styles in `css/editorial-commerce.css` or a smaller Home-specific stylesheet loaded after shared styles.
- Scope new selectors beneath `.editorial-commerce-home` or `.ec-home` plus a Home-specific ancestor so Shop All and unrelated pages are not changed accidentally.
- Remove or stop matching obsolete Home selectors only after verifying that no remaining markup depends on them.

### JavaScript

- Reuse current cart, wishlist, reveal, and newsletter infrastructure where compatible.
- Add only the minimal logic required for newsletter state and existing commerce hooks.
- Use native CSS scrolling and scroll snap for mobile Best Sellers; do not add a carousel library.
- Respect `prefers-reduced-motion` for reveals and hover transitions.

## 6. Data selection and failure handling

1. Load the existing catalog once through the current data layer.
2. Select a unique New In spotlight product with a valid image.
3. Select up to six unique Best Sellers.
4. Build category URLs from the existing stable category values.
5. Select Seasonal Event products from hydration/sun-related catalog data without inventing promotion metadata.
6. Select More to Discover from remaining eligible products.
7. Build the Brand Discovery list from unique non-empty catalog brands.

Failure behavior:

- A missing optional field removes only that row from the UI.
- A missing product image excludes that item from image-led Home placements and falls back to the next eligible product.
- An undersized collection renders fewer products; it never duplicates products to fill a row.
- A fully empty collection hides its section and preserves surrounding spacing.
- A missing campaign image uses a stable neutral field with readable copy until the asset is restored.
- Newsletter validation and server failures remain visible and recoverable without reloading the page unnecessarily.
- No PHP warning, notice, broken link, or layout collapse may be exposed to the user.

## 7. Responsive and accessibility requirements

- Validate at approximately 390, 768, 1024, and 1280 pixels, plus one wide-desktop viewport.
- Prevent horizontal page overflow at all supported widths.
- Interactive controls in primary shopping paths have a minimum target size of 44 by 44 pixels.
- Maintain one page-level `h1` and a logical heading outline.
- Use product-specific alt text for catalog products and empty alt text for decorative campaign images when their content is fully represented by adjacent copy.
- Provide visible keyboard focus for links, buttons, product cards, wishlist controls, the newsletter form, and horizontal-scroller contents.
- Ensure normal text and controls meet WCAG AA contrast.
- Horizontal Best Sellers remains keyboard reachable and touch scrollable.
- Animation is restrained and disabled or simplified when reduced motion is requested.
- Image dimensions or aspect ratios reserve layout space to limit cumulative layout shift.

## 8. Verification plan

### Automated and structural

- Run PHP lint on every modified PHP file.
- Extend the existing Home layout check before implementation so the approved section order and required content are asserted.
- Verify there is exactly one Home `h1`.
- Verify publication endorsements, sample product descriptions, fake review counts, and fake discount claims are absent.
- Verify all Home catalog cards are produced through the shared product-card partial.
- Run relevant existing catalog, cart, wishlist, newsletter, and Shop regression checks.

### Functional

- Verify hero, brand, category, Best Sellers, seasonal, and Shop All links resolve to valid destinations.
- Verify add-to-cart and wishlist actions on Home update the existing UI state.
- Verify New In and More to Discover do not duplicate products selected earlier when sufficient catalog products exist.
- Verify the newsletter's success, invalid-email, and server-error states.
- Verify missing optional metadata and intentionally undersized subsets render cleanly.

### Visual

- Render and review Home at mobile, tablet, laptop, desktop, and wide desktop widths.
- Confirm the hero has the approved boxed `16:7` desktop composition and a deliberate mobile crop.
- Confirm product text remains legible, cards align despite missing optional fields, and horizontal Best Sellers provides a clear scrolling affordance.
- Confirm category imagery and overlay text retain sufficient contrast.
- Confirm Home-scoped styles do not visibly regress Shop All or another unrelated page.

## 9. Acceptance criteria

The Home redesign is complete when:

- It follows the approved ten-part content flow and matches the supplied mockups' restrained editorial-commerce character.
- The visual system uses warm paper, white, and ink with flat surfaces, hairline rules, serif display type, and generous spacing.
- The boxed campaign hero uses purpose-created editorial imagery with no invented branding and responsive readable copy.
- All commercial product data comes from the existing catalog; absent data is omitted rather than fabricated.
- Best Sellers uses up to six real products with desktop columns and a manual snap scroller on mobile.
- Brand Discovery replaces unsupported publication endorsements.
- Seasonal Event remains a truthful curation unless valid promotion data exists.
- Marketplace Benefits clearly position Lumenora as a multi-brand shopping platform.
- Shared header, footer, cart, wishlist, product links, and newsletter behavior remain functional.
- Automated, functional, responsive, accessibility, and visual verification pass without regressions to Shop All or unrelated pages.
