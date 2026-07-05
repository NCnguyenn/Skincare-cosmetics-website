# Lumenora Quiet Art Magazine Homepage Design

Date: 2026-07-05
Status: Approved concept, pending implementation plan

## Goal

Redesign the Lumenora homepage toward a quiet, luxurious art-magazine experience for cosmetics and skincare. The page should feel minimal, refined, and artistic while still making products easy to discover and buy.

The approved direction is **Quiet Art Magazine**: warm restraint, strong editorial photography, precise typography, generous spacing, and product information integrated like captions in a magazine spread rather than displayed as heavy ecommerce cards.

## Current Issues To Correct

- The existing homepage has an editorial luxury intent, but it still reads as a premium product catalog because many sections rely on rounded cards and ecommerce blocks.
- Current editorial images include non-Lumenora visual language and visible third-party text such as `GLOW`, `THE FACE SHOP`, `Papa Recipe`, or legacy `GlowCare` references.
- Product information is visually separated from photography instead of becoming part of the editorial composition.
- The page has too many decorative frames, borders, and card shells, which reduces the feeling of a high-end magazine spread.
- The brand world is not fully unified across homepage copy, product imagery, and product data.

## Design Principles

- Treat the homepage as a digital magazine issue, not a marketing landing page.
- Use fewer, larger visual moments instead of many small decorative cards.
- Let real product and model imagery carry the page. Avoid generic stock-like, dark, blurred, or purely atmospheric imagery.
- Keep typography elegant and quiet: large serif display type for editorial titles, clean sans-serif for product details and navigation.
- Use thin rules, captions, issue labels, and small product annotations instead of filled badges and heavy panels.
- Use a restrained palette: warm ivory, ink black, soft sage, muted clay, and small champagne/gold accents.
- Keep all visible brand signals aligned with Lumenora.
- Preserve clear shopping actions, but make commerce feel composed and editorial.

## Homepage Structure

### 1. Cover Ritual Hero

The first viewport becomes the main magazine cover moment.

- Use a large model-and-product image as the dominant visual.
- The model should be holding or presenting a Lumenora product.
- Place `Lumenora` and the hero title directly into the composition, with no heavy card around the image.
- Replace generic copy with short editorial lines such as `The Quiet Ritual Issue` and a concise product promise.
- Keep two actions: primary `Shop The Edit`, secondary `Take The Quiz`.
- Add small magazine details such as issue number, season, formula note, and product size, but keep them sparse.
- The hero should show a hint of the next section on desktop and mobile.

### 2. Objects of Light

Show selected products as art objects.

- Present 3 or 4 featured products in a still-life style grid.
- Use asymmetry: one large product feature, then smaller supporting products.
- Replace rounded product cards with unframed or lightly ruled layouts.
- Product information should appear as captions: product name, category, price, and one short benefit.
- Shopping controls remain available, but visually quiet.

### 3. The Ritual Edit

Explain routine steps in a minimal magazine layout.

- Use four steps: cleanse, treat, seal, protect.
- Pair each step with one product or category.
- Use thin dividers, step numbers, and compact text instead of big badges.
- Link each step to the relevant shop filter.

### 4. Editor's Selection

Keep best sellers, but make them feel curated.

- Replace the moving runway with a quieter editorial selection layout.
- Use a lead product story and a small list/grid of supporting best sellers.
- Include product image, name, price, category, and a small editorial note.
- Avoid motion that distracts from the art direction.

### 5. Lumenora Letter

Finish with a minimal newsletter section.

- Remove heavy nested card styling.
- Use a full-width quiet band or unframed layout.
- Keep the form simple and elegant.

## Image Direction

The homepage needs Lumenora-specific images. Existing third-party-looking editorial assets should not be the final visual source unless they are edited or replaced so they clearly belong to Lumenora.

Required image set:

- Hero cover image: model holding a Lumenora skincare product, warm natural light, clean background, visible premium packaging.
- Product still-life image: Lumenora products arranged on stone, glass, fabric, or warm ivory surface.
- Ritual image: model applying or holding product in a quiet morning setting.
- Optional editor image: only if it can avoid third-party brand labels and feel like Lumenora.

If generated images are used, labels should be simple and brand-safe. If product text is unreliable, avoid close-up readable packaging text and use layout captions for exact product information.

## Copy Direction

The homepage copy should be shorter and more editorial.

Use:

- `The Quiet Ritual Issue`
- `Skin, edited with light.`
- `Barrier-first formulas, soft textures, and a polished finish.`
- `Objects of Light`
- `The Ritual Edit`
- `Editor's Selection`
- `The Lumenora Letter`

Avoid:

- Long generic skincare claims.
- Excessive percentages unless backed by product data.
- Copy that makes the page sound like a template.
- Third-party brand names in visible homepage editorial areas.

## Components And Data

- `index.php` remains the main homepage composition file.
- `css/custom.css` remains the design-system and homepage styling file.
- Existing product arrays from `db.php` and `products.json` can continue to power product links, prices, and categories.
- Homepage-specific editorial metadata can live in arrays at the top of `index.php`, matching the current pattern.
- Shared product card markup should not be broadly refactored unless necessary; homepage can use a quieter custom presentation.
- Avoid changing cart, wishlist, checkout, or product detail behavior as part of this homepage redesign.

## Responsive Behavior

- Desktop: magazine-like spread with strong horizontal composition and generous whitespace.
- Tablet: preserve the hero image as the main signal; stack captions cleanly.
- Mobile: hero becomes a vertical cover, text must not overlap faces or product, actions remain easy to tap, and product sections become concise editorial blocks.
- No text should overflow buttons, captions, image overlays, or product cells.
- Fixed-format areas should use stable aspect ratios to avoid layout jumps.

## Motion

- Use motion sparingly.
- Keep subtle reveal transitions.
- Remove or reduce continuous marquee/runway motion on the homepage because the approved direction is quiet and minimal.
- Respect reduced-motion settings.

## Accessibility And Usability

- All editorial images need meaningful alt text.
- Links and buttons must remain keyboard accessible.
- Product names, prices, and primary actions must be available as real text, not only baked into images.
- Contrast must remain readable on warm backgrounds.
- Shopping actions should still be discoverable even if visually restrained.

## Verification

After implementation:

- Start the local PHP server and confirm `index.php` returns 200.
- Inspect desktop, tablet, and mobile viewport screenshots.
- Check that the first viewport clearly reads as Lumenora and not a third-party beauty brand.
- Check that no visible homepage image or copy says `GlowCare`, `GLOW`, `THE FACE SHOP`, or unrelated product-brand text.
- Confirm add-to-cart and wishlist controls still work for homepage products.
- Confirm layout is stable with reduced motion enabled.

## Non-Goals

- Do not redesign the entire shop, product page, cart, checkout, or account flow.
- Do not rewrite the product database as part of this homepage pass.
- Do not create a marketing landing page separate from the usable ecommerce homepage.
- Do not add heavy visual effects, decorative gradient orbs, or overly loud fashion-campaign styling.
