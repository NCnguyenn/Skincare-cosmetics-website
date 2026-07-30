# Home Editorial Block Scale Design

## Goal

Give the Home page's editorial feature blocks more visual presence on desktop while keeping the current content, palette, and responsive structure intact.

## Scope

- Increase the desktop height of the burgundy brand-story block to a 420–480px fluid range.
- Increase the desktop height of the beauty-quiz media/copy block to the same range.
- Restore the three ritual images to a 3:2 aspect ratio and give their labels and links more breathing room.
- Keep the existing single-column mobile presentation and existing image crops.

## Implementation

Add final desktop-only overrides in `css/home-editorial.css`, after the current density-lock rules. The overrides will use `clamp()` values so blocks scale smoothly across desktop widths and will not require markup or JavaScript changes.

## Validation

Check CSS syntax and inspect the effective final rules for desktop and mobile breakpoints. Confirm only the Home editorial stylesheet changes.
