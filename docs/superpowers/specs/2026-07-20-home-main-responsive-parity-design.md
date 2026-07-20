# Home Main Responsive Layout Parity Design

## Goal

Align the size, proportions, grid, and vertical rhythm of every section inside the Home page main content with the supplied full-page mockup. The result should feel like one coherent responsive layout system rather than a collection of independently scaled blocks.

This specification supersedes the narrower scope in `2026-07-20-home-lower-sections-scale-design.md`.

## Strict Scope

- Change only layout and sizing rules for content inside the Home page `<main>`.
- Keep the header and footer unchanged.
- Keep all existing image files, image sources, picture sources, copy, product data, icons, links, controls, and behavior unchanged.
- Do not add, remove, reorder, or replace Home sections or UI components.
- Do not change image focal positions, cropping rules, or visual treatments; only their containing layout boxes may change size.
- Preserve unrelated uncommitted changes in `index.php`, `css/home-editorial.css`, and image assets.

## Recommended Approach

Use section-level proportional tuning on top of one shared responsive system:

- A consistent content shell controls page width and horizontal gutters.
- A shared vertical rhythm controls section padding, heading gaps, and spacing between blocks.
- `clamp()` provides fluid but bounded sizing between breakpoints.
- Each section receives its own explicit grid and media-box proportion because the mockup uses different shapes for concern cards, product cards, editorial panels, ritual cards, and testimonials.
- Narrow-screen overrides protect tablet and mobile from desktop proportions.

Global scaling alone is not sufficient because it would preserve the current mismatched card aspect ratios. Fixed pixel reproduction is also rejected because it would only match one viewport.

## Responsive System

### Desktop

At `min-width: 1200px`, use the mockup-like full composition:

- Four columns for concern and best-seller cards.
- Two-column Cover Story.
- Three horizontal split cards for The Ritual Edit, matching the existing content count.
- Three columns for The Ritual steps, matching the existing content count.
- Three testimonial cells plus one badge cell for Community.

### Tablet

From `768px` through `1199.98px`:

- Use moderated `clamp()` values and narrower gutters.
- Transition four-column grids to two columns when content would become cramped.
- Stack or reduce multi-panel editorial layouts according to the existing responsive structure.
- Preserve substantial card proportions without inheriting desktop maximum heights.

### Mobile

At `max-width: 767.98px`:

- Preserve the current compact reading flow.
- Use explicit compact typography, spacing, media-box, and control sizes.
- Use one or two columns only where the existing content remains readable.
- Prevent horizontal overflow, clipped copy, and excessively tall cards.

## Shared Main Layout

- Keep one consistent maximum content width and responsive gutter for all contained Home sections.
- Reduce oversized blank vertical gaps and use a bounded section-padding scale.
- Standardize heading-to-content spacing and decorative rule alignment.
- Let full-width editorial panels retain their intended full-width behavior within the main-content scope.
- Do not modify shared header/footer containers or their spacing.

## Section Proportions

### Hero and Brand Rail

- Tune the hero container height, copy box width, internal padding, heading scale, and action spacing to match the mockup’s relative proportions.
- Tune the brand rail height, gaps, and alignment as part of the main content.
- Leave all image source, object-fit, object-position, overlay, and visual treatment rules unchanged.

### Shop by Concern

- Use four equal landscape-oriented cards on desktop rather than tall portrait cards.
- Bound card height and label spacing with fluid values.
- Keep existing images, labels, overlays, and links unchanged.
- Transition to a balanced two-column grid on tablet/mobile where already appropriate.

### Best Sellers

- Use four equal desktop columns with consistent card height.
- Balance the proportions of image media, product copy, metadata, and Add to Bag control.
- Keep all product content, image behavior, badges, wishlist, pricing, ratings, and actions unchanged.
- Ensure longer product names do not overlap pricing or controls.

### Cover Story

- Retain the existing two-panel desktop structure.
- Tune total height, column ratio, copy padding, heading scale, and button dimensions to match the mockup.
- Stack at narrower breakpoints using the existing content order.
- Do not modify the image, copy, color, or button behavior.

### The Ritual Edit

- Keep the existing three horizontal split cards on desktop.
- Balance image and content widths, card height, internal padding, title, description, price, and button sizing.
- Use moderated tablet sizing and a compact mobile reset.
- Preserve all product selection and Add to Bag behavior.

### The Ritual

- Keep the existing three-step bordered strip.
- Balance step height, icon box, number, title, description, gaps, and padding.
- Use the existing stacked responsive flow for narrower screens.
- Preserve SVG markup, copy, and semantic structure.

### Loved by Our Community

- Keep three testimonials plus the existing badge group.
- Balance cell height, padding, stars, quote text, author labels, icon size, and badge spacing.
- Use two testimonial columns plus a full-row badge group on tablet and a compact single-column flow on mobile.
- Preserve all testimonial and badge content.

### Newsletter Boundary

- The newsletter is part of the Home main content and may receive sizing/layout adjustments needed for page rhythm.
- Preserve its colors, copy, form fields, submission behavior, and visual treatments.
- The footer immediately following it remains untouched.

## Implementation Boundary

- Prefer targeted edits in `css/home-editorial.css`.
- Modify `index.php` only if a layout hook is strictly required; no content or asset changes are permitted.
- Avoid unrelated refactoring and avoid introducing a new component system.
- Keep selectors scoped under `.editorial-commerce-home .ec-home` or the existing equivalent Home scope.

## Accessibility and Behavior

- Preserve semantic markup, ARIA labels, focus behavior, keyboard behavior, and reduced-motion support.
- Keep interactive controls at usable touch sizes.
- Do not use fixed text heights or clipping to force visual parity.
- Allow copy to wrap without overlapping adjacent metadata or controls.

## Verification

- Add or update a lightweight CSS contract test for the shared responsive rules, breakpoint transitions, and bounded fluid sizing before implementation.
- Run the existing Home editorial contract test and PHP syntax checks for any touched PHP test or template file.
- Render current Home output at representative desktop, tablet, and mobile widths.
- Compare the desktop render section by section against the supplied mockup.
- Verify shell width, gutters, vertical rhythm, card aspect ratios, grid counts, panel ratios, control alignment, text wrapping, and absence of horizontal overflow.
- Confirm via diff and inspection that no image source, content, behavior, header rule, or footer rule changed.

## Success Criteria

- All Home main sections share a coherent responsive shell and vertical rhythm.
- Each section’s relative size and card/panel proportions closely match the mockup.
- Desktop composition is compact and balanced rather than containing oversized gaps or mismatched card shapes.
- Tablet transitions remain visually balanced and readable.
- Mobile remains compact, usable, and free of clipping or horizontal scrolling.
- Header, footer, images, content, and functionality remain unchanged.
