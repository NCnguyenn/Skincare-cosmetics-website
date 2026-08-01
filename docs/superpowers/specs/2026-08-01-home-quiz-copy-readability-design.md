# Home Beauty Quiz Copy Readability Design

**Date:** 2026-08-01
**Status:** Approved direction 1

## Goal

Make the Beauty Quiz panel's right-hand copy more readable and visually balanced while preserving the existing two-column layout and image treatment. The dark CTA must always render with white text.

## Context

The panel is rendered by `index.php` with the `.ec-home-quiz-panel` structure and styled by the final authority rules in `css/home-editorial.css`. The current final rules make the supporting paragraph 14px in a light serif treatment and the benefit list 11px in a muted color, which makes the right side feel faint and under-filled. The ink button sets a dark background but does not force a contrasting text color in the final rule set.

## Design

- Keep the existing two-column desktop layout, image asset, copy order, labels, link destination, and mobile stacking behavior.
- Increase the quiz heading scale slightly while keeping the existing Cormorant Garamond editorial style and tight line height.
- Render the supporting paragraph in the existing sans-serif UI font at a more comfortable reading size and darker ink color.
- Increase the benefit list to a readable 14px range, use the primary ink color instead of the muted gray, preserve the oxblood checkmark, and add modest vertical spacing.
- Keep the button's black/ink background and explicitly set its label to the ivory paper color with `!important` so later global anchor rules cannot make it black-on-black.
- Keep the existing focus-visible treatment and ensure the larger copy does not introduce horizontal overflow or clipped content on tablet/mobile widths.

## Scope

### In scope

- CSS-only styling changes for `.ec-home-quiz-panel__copy`, its heading, supporting paragraph, benefit list, and ink CTA.
- Contract assertions covering the readability and button-contrast rules.
- Existing desktop/tablet/mobile home responsive verification.

### Out of scope

- Replacing or cropping `beauty-quiz.webp`.
- Changing the panel markup, copy, CTA destination, or page section order.
- Restyling other homepage sections or global button variants.

## Testing

1. Add failing CSS contract assertions before changing production CSS.
2. Run the focused homepage contract and confirm it fails because the new readability rules are absent.
3. Add the minimal CSS override near the final homepage authority rules.
4. Re-run the focused contract and the existing homepage responsive parity check at desktop, tablet, and mobile viewports.
5. Inspect the final diff to confirm only the Beauty Quiz styling, its focused test assertions, and this design/plan documentation changed.
