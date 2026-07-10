# Shop All usability polish — design

## Goal

Make the Shop All page easier to scan and shop by removing distracting card
interactions, preventing image/content overlap, and replacing the oversized
filter experience with a compact, usable panel. Give Shop All a distinct hero
image and ensure the hero's art and copy remain in separate, stable regions.

## Shop All hero

- Replace the current Shop All hero image, which is shared with Home, with a
  new AI-generated editorial still used only by Shop All.
- The new image should feel like a quiet premium skincare collection: a styled
  arrangement of unbranded glass skincare vessels, botanical shadows, warm
  ivory and muted sage tones, no people, no legible packaging text, and room
  for a crop at desktop and mobile widths.
- Store the generated image in `images/Editorial/shop-all-cover.webp` and use
  it only from `shop.php`.
- Build the hero as a two-column grid on desktop: copy stays in the left
  column and the image stays in the right column. Do not use absolute
  positioning for either content block.
- On narrow screens, stack copy above the image with a fixed, responsive image
  frame. No copy may be clipped, layered under, or covered by the image.

## Product grid and cards

- Use one consistent standard product-card layout on Shop All; disable the
  oversized feature-card composition that currently lets product media crowd
  the adjacent copy.
- Keep the product image inside a fixed media frame with `overflow: hidden` and
  `object-fit: cover`; no image may overlap the card copy or a neighbouring card.
- Keep product metadata, name, and price below the image frame.
- Remove the eye / Quick View control from product cards and remove its related
  interaction from this page.
- Render a full-width **Add to cart** button directly below each image frame,
  matching the Home page's clear purchase affordance. It is always visible,
  rather than appearing only on hover.
- Retain only useful, restrained badges and the wishlist control. Avoid tilt,
  zoom, or other decorative motion that interferes with reading the card.

## Sorting and filter entry point

- Keep category chips, but make the current sort and Filter controls high
  contrast, aligned, and visually clear in the sticky toolbar.
- Preserve all existing sort choices: Best Sellers, price low-to-high, price
  high-to-low, New Arrivals, and Top Rated.
- Keep the Filter feature because it supports meaningful product discovery.

## Compact filter panel

- Open a right-side panel on desktop, approximately 440px wide and capped to
  the viewport height. On mobile it becomes a full-width sheet.
- Use an opaque/light panel and a subtle dark backdrop only. Do not blur the
  page behind it or heavily dim header controls.
- Put a concise header ("Filter products"), visible close button, and search at
  the top.
- Present Categories, Formula Types, Skin Compatibility, and Max Price as
  compact accordion groups. Only the first relevant group is expanded by
  default; groups can be opened independently.
- Add a persistent footer with a result count and **Clear filters** action.

## Immediate update behavior

- Applying/removing a category, type, skin concern, price value, or search term
  updates results immediately without an extra Apply button.
- The selected state remains represented in the URL so refreshes and shared
  links preserve the result set.
- Debounce free-text search and the price range input to avoid accidental
  requests while the user is typing or dragging.
- Show active filters in the toolbar area; each can be removed individually,
  and Clear filters returns to the unfiltered collection.

## Responsive and accessibility behavior

- The filter trigger exposes correct expanded state. Opening the panel moves
  keyboard focus to its title/close control; closing returns focus to the
  trigger.
- Close via Escape, close button, or backdrop.
- Controls retain visible focus rings, usable label associations, and touch
  targets of at least 44px.
- Product actions remain reachable by keyboard and on touch devices without
  hover.

## Verification

- Test product images at desktop and mobile widths to ensure content never
  overlays images or adjacent cards.
- Verify each sort option and each filter type updates the result set and URL.
- Verify quick-view controls no longer appear on Shop All.
- Exercise keyboard focus, Escape, panel close behavior, and mobile sheet
  layout.
