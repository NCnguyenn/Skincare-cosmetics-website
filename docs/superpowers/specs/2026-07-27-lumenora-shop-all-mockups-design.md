# Lumenora Shop All — Four Desktop Mockup Directions

Date: 2026-07-27
Status: Approved concept set

## Goal

Create four polished, full-page desktop mockup images for a redesigned Lumenora “Shop All” page. The four directions must be visually and structurally distinct enough to support a meaningful design choice while remaining recognizably part of the same Lumenora brand.

The images are concept mockups only. This scope does not include implementation in PHP, CSS, or JavaScript.

## Shared Brand System

All four mockups use the same visual foundation:

- Ivory paper background: `#F3EEE5`
- Light paper surface: `#FFF8EF`
- Ink black: `#171312`
- Oxblood accent: `#7D1428`
- Soft sand neutral: `#DED4C8`
- Display typography: elegant high-contrast editorial serif
- Interface typography: clean geometric sans serif
- Thin ink rules, restrained shadows, square or lightly rounded components
- Premium skincare photography with warm, natural, editorial lighting
- English interface copy to match the current website
- Consistent LUMENORA wordmark, global navigation, utility actions, and footer treatment

The designs must avoid glossy gradients, generic dashboard styling, excessive pills, loud colors, glassmorphism, and dense decoration.

## Shared Page Content

Each mockup presents a complete desktop-page composition at approximately 1440px viewport width. The visible page should include:

1. Announcement or utility line where appropriate
2. LUMENORA header and global navigation
3. Shop All title or hero
4. Category navigation and/or discovery controls
5. Sort and filter controls
6. A substantial product browsing area with realistic skincare products
7. At least one supporting commerce or editorial module
8. Newsletter or service-value strip where appropriate
9. Dark Lumenora footer

Product cards should show enough realistic information to judge hierarchy: brand, product name, price, rating or benefit, optional badge, wishlist control, and quick-add behavior where the direction calls for it.

## Direction 1 — Clean Luxury Catalog

This is the most restrained and purchase-efficient direction.

- Compact typographic intro rather than a large photographic hero
- “Shop All” title, short description, product and brand counts
- Sticky horizontal category tabs for All, Skin, Body, and Sun
- Minimal sort selector and filter-drawer trigger
- Regular four-column product grid
- Tall, consistent image ratios and generous whitespace
- Product cards prioritize brand, name, price, rating, and a subtle wishlist control
- Small “New” and “Best Seller” oxblood badges
- A quiet service strip and newsletter block before the footer

The overall impression is calm, premium, systematic, and easiest to shop.

## Direction 2 — Editorial Showcase

This direction makes the catalog feel like a curated beauty magazine.

- Split hero with oversized editorial title on ivory and a skincare lifestyle image
- Introductory copy and “Editor’s Selection” callout
- Compact controls immediately below the hero
- Mixed-scale product layout: one large featured product tile followed by smaller cards
- Editorial annotations such as “The Ritual,” “Why We Chose It,” or ingredient notes
- Alternating image-led and product-led sections without making the page difficult to scan
- Oxblood used for chapter labels, rules, and selected states
- Strong magazine-like typography and intentional asymmetry

The overall impression is expressive, high-fashion, and highly differentiated.

## Direction 3 — Curated Beauty Index

This direction is optimized for browsing a larger catalog with visible structure.

- Slim intro banner with title and concise positioning statement
- Persistent left sidebar containing categories, concerns, product types, brands, and price
- Product count, active filters, and sort controls above the grid
- Spacious three-column product grid to allow more product information
- Cards may include skin type, primary benefit, and key ingredient
- Sidebar section labels use compact uppercase sans serif; product titles use editorial serif
- A selected filter uses oxblood, while all unselected controls remain ink and neutral
- A curated recommendation panel can interrupt the grid without changing the browsing logic

The overall impression is expert, organized, informative, and suitable for discovery.

## Direction 4 — Modern Boutique

This direction emphasizes contemporary commerce features and quick product discovery.

- Strong but compact Shop All heading paired with a prominent search field
- Visual category cards for Skin, Body, Sun, and New Arrivals
- Quick-filter chips for concerns such as Hydration, Sensitive Skin, Brightening, and SPF
- Four-column product grid with polished interactive affordances
- Product cards include quick add, shade or size option where relevant, wishlist, badge, and review score
- A featured routine bundle or “Build Your Ritual” module appears mid-page
- Controls use clear borders and confident spacing while maintaining the editorial palette
- Oxblood provides active states and primary commerce emphasis without dominating the page

The overall impression is modern, approachable, conversion-focused, and feature-rich.

## Image Generation Requirements

- Generate one separate raster image per direction.
- Use a full-page desktop website screenshot presentation, front-on and without a browser or device frame.
- Keep text concise and legible; prioritize accurate major labels such as “LUMENORA” and “Shop All.”
- Use realistic skincare packaging and product photography without copying third-party brand logos.
- Keep the visual system consistent across all four images.
- Make layout differences immediately recognizable at thumbnail size.
- Do not include watermarks, concept-number overlays, annotations outside the page, or presentation-board backgrounds.

## Deliverables

Save the four final mockups under `docs/mockups/`:

- `lumenora-shop-all-concept-1-clean-luxury-catalog.png`
- `lumenora-shop-all-concept-2-editorial-showcase.png`
- `lumenora-shop-all-concept-3-curated-beauty-index.png`
- `lumenora-shop-all-concept-4-modern-boutique.png`

## Acceptance Criteria

- Exactly four full-page desktop mockup images are delivered.
- All four use the approved ivory, ink, oxblood, and sand palette.
- Each direction has a distinct information architecture and component set.
- The global brand treatment remains consistent across the set.
- The designs look polished, professional, and plausible to implement.
- The images are saved in the workspace and rendered inline for comparison.
