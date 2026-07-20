# Home Lower Sections Responsive Scale Design

## Goal

Bring the Home page sections “The Ritual Edit,” “The Ritual,” and “Loved by Our Community” into visual balance with the larger editorial blocks shown in the supplied mockups. The scale increase should be strongest on desktop, moderated on tablet, and should preserve the current compact mobile experience.

## Scope

- Update only the relevant rules in `css/home-editorial.css`.
- Preserve the existing PHP markup, product data, copy, controls, icons, and section order.
- Preserve unrelated uncommitted work in `index.php`, `css/home-editorial.css`, and image assets.
- Do not redesign the header, hero, preceding sections, newsletter, or footer.

## Responsive Strategy

Use fluid values with `clamp()` for typography, spacing, media sizing, and minimum heights, combined with explicit breakpoints:

- Desktop (`min-width: 992px`): retain the mockup-like multi-column layouts and apply the largest scale.
- Tablet (`768px–991.98px`): retain the existing responsive column changes while using moderated fluid sizing and generous horizontal-card proportions.
- Mobile (`max-width: 767.98px`): explicitly restore compact spacing, typography, media dimensions, and button sizing so the larger desktop rules do not create overly tall sections.

## Section Design

### The Ritual Edit

- Keep three horizontal split cards on desktop and the current single-column treatment on tablet/mobile.
- Increase desktop card height, image share, internal padding, title, description, price, and Add to Bag button using bounded fluid values.
- Keep the action row aligned at the bottom and allow content to wrap without overlapping or overflowing.
- On tablet, cards remain visually substantial but do not inherit the desktop maximum sizes.
- On mobile, reduce card height, image padding, copy size, and button dimensions to the current compact rhythm.

### The Ritual

- Keep the three-column bordered strip on desktop.
- Increase the strip height, icon size, step number, title, description, gaps, and padding using bounded fluid values.
- Keep the current stacked tablet/mobile structure, with borders separating steps.
- Apply an explicit mobile reset so each step remains short and easy to scan.

### Loved by Our Community

- Keep the desktop layout of three testimonial cells plus one badge cell.
- Increase testimonial padding, stars, serif quote text, author label, and overall visual density.
- Preserve the existing tablet behavior: testimonial cells use two columns and the badge group spans the full row.
- Preserve the existing single-column mobile structure and reduce typography/padding there.
- Maintain cell borders and vertically balanced badge alignment at every breakpoint.

## Accessibility and Behavior

- Do not change semantic markup, focus behavior, ARIA labels, or button behavior.
- Keep touch controls at least 44px high on desktop/tablet and use a compact but usable mobile size consistent with the current site.
- Avoid fixed text heights, clipping, and overflow-hidden rules on content areas.
- Continue honoring the existing reduced-motion behavior; this change adds no motion.

## Verification

- Add or update a lightweight stylesheet contract test covering the new breakpoint and `clamp()` rules before implementation.
- Run PHP syntax checks for touched PHP-facing test files and the existing Home editorial contract test.
- Render the Home page at representative desktop, tablet, and mobile widths.
- Visually confirm section proportions, text wrapping, image containment, borders, action alignment, and absence of horizontal overflow.
- Compare desktop output against the supplied mockups and confirm mobile remains compact.

## Success Criteria

- The three target sections no longer appear undersized relative to adjacent Home page blocks on desktop/tablet.
- Desktop composition matches the mockup’s generous card/strip/testimonial scale without changing content structure.
- Tablet remains balanced and readable after its existing column transitions.
- Mobile remains compact, usable, and free of clipping or horizontal scrolling.
