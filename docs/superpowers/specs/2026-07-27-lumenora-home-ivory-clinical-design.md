# Lumenora Home Ivory Clinical Design

## Goal

Rebuild the real desktop Home page to match the approved Direction 3 Ivory
Clinical mockup while retaining the current header, commerce behavior, and
catalog data.

## Approved layout

The Home main content renders in this order:

1. Split hero with editorial copy, catalog-backed metrics, and a licensed
   lifestyle skincare photograph.
2. Four Shop by Skin Goal cards.
3. Recommended Formulas with eight real catalog products in a 4-by-2 grid.
4. Four-column Botanical Ingredients, Clinical Impact editorial strip.
5. New Clinical Edit with six to eight non-duplicate catalog products in a
   single accessible conveyor.
6. Three-step Build Your Routine module.
7. Four-item trust row.
8. Lifestyle testimonial.
9. Oxblood newsletter band.
10. Existing site footer in near-black.

The current header structure and behavior remain unchanged.

## Visual system

- Main canvas: warm ivory `#F7F4EE`.
- Cards: soft paper `#FFFDF8`.
- Text, borders, and primary buttons: charcoal `#171717`.
- Badges, active controls, step numbers, and newsletter: oxblood `#8F2434`.
- Sage appears only in botanical photography and small decorative details.
- Desktop content width is capped at 1440px with fluid gutters.
- Hero is a 46/54 split and approximately 620-680px high on wide desktop.
- Product media uses a portrait-friendly 5:6 ratio.

## Real content rules

- `getProducts()` remains the catalog source: database first, JSON fallback.
- Product names, IDs, prices, images, links, cart actions, and wishlist actions
  are never fabricated.
- Recommended Formulas contains eight image-ready products, prioritizing Best
  Sellers and skincare.
- New Clinical Edit contains six to eight image-ready products not already in
  Recommended Formulas, prioritizing New products and treatment types.
- Hero metrics use catalog facts instead of unsupported clinical percentages.
- Hero and lifestyle imagery is downloaded into the project from a source with
  commercial web usage rights. The selected hero is Pexels photo 7690307 by
  Jep Gambardella and contains no competing skincare branding.

## Brand migration

- Rename the catalog brand `GlowCare` to `Lumenora` in `products.json`.
- Update the catalog seed for clean installations.
- Add an idempotent SQL migration for existing databases.
- Do not change product IDs or image paths.
- Preserve legacy browser storage keys such as `glowcare_cart` and
  `glowcare_wishlist` so existing user data is not lost.

## Responsive and interaction behavior

- Hero stacks image above copy on mobile.
- Skin goals render 4/2/1 columns across desktop/tablet/mobile.
- Recommended products render 4/2 columns.
- Ingredient cards become a horizontal scroll region on small screens.
- The product conveyor shows four cards on desktop, two to three on tablet,
  and about 1.25 cards on mobile.
- Conveyor motion pauses on hover or keyboard focus and is disabled when
  `prefers-reduced-motion: reduce` is active.
- Previous/next controls and a live status label make the conveyor operable
  without pointer input.

## Verification

- Contract tests assert section order, product density, real catalog selection,
  the Lumenora brand migration, and preserved commerce hooks.
- PHP syntax checks cover every modified PHP file.
- Visual checks cover desktop, tablet, and mobile layouts.
