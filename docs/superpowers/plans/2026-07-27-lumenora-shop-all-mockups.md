# Lumenora Shop All Mockups Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Generate and deliver four distinct, polished, full-page desktop Shop All mockup images for Lumenora.

**Architecture:** Use the built-in image generation tool once per direction so each composition receives a dedicated prompt. Inspect every output, iterate only when a direction misses a critical requirement, then copy the accepted files into `docs/mockups/` with stable descriptive names.

**Tech Stack:** Built-in OpenAI image generation, Codex image inspection, PNG raster assets

## Global Constraints

- Canvas is a front-on full-page desktop website composition at approximately 1440px viewport width, without a browser or device frame.
- Use the shared palette `#F3EEE5`, `#FFF8EF`, `#171312`, `#7D1428`, and `#DED4C8`.
- Use elegant high-contrast editorial serif display typography and clean geometric sans serif interface typography.
- Preserve the same LUMENORA wordmark, global navigation, utility actions, and dark footer treatment across all four directions.
- Use realistic original skincare packaging and photography without third-party logos or trademarks.
- Avoid glossy gradients, generic dashboard styling, excessive pills, loud colors, glassmorphism, dense decoration, watermarks, and presentation-board backgrounds.
- Keep major text such as “LUMENORA” and “Shop All” accurate and legible.
- Save final images under `docs/mockups/`.

---

### Task 1: Clean Luxury Catalog Mockup

**Files:**
- Create: `docs/mockups/lumenora-shop-all-concept-1-clean-luxury-catalog.png`

**Interfaces:**
- Consumes: approved palette, shared Lumenora header/footer system, product-catalog content
- Produces: the restrained and purchase-efficient baseline direction

- [ ] **Step 1: Generate the dedicated image**

Use this prompt with the built-in image generation tool:

```text
Use case: ui-mockup
Asset type: full-page desktop ecommerce website mockup
Primary request: Create a shippable high-fidelity redesign of the Lumenora “Shop All” page called Clean Luxury Catalog. Show a complete front-on desktop webpage from header through footer.
Scene/backdrop: flat website canvas, no browser chrome, no device frame, no presentation board
Style/medium: realistic premium ecommerce UI, editorial skincare art direction, calm and systematic
Composition/framing: approximately 1440px desktop viewport; compact global header; restrained typographic Shop All intro; sticky category and filter toolbar; regular four-column catalog; service strip; newsletter; dark footer
Subject: LUMENORA wordmark; navigation “NEW IN”, “SKIN”, “BODY”, “SUN”, “BRANDS”; utilities “SEARCH”, “ACCOUNT”, “BAG 0”; heading “Shop All”; category tabs “ALL”, “SKIN”, “BODY”, “SUN”; sort and filter controls; realistic original skincare products
Color palette: ivory paper #F3EEE5, light paper #FFF8EF, ink #171312, oxblood #7D1428, sand #DED4C8
Typography: elegant high-contrast editorial serif for display headings; clean geometric sans serif for navigation and controls
Product cards: consistent tall image ratio, generous whitespace, brand, product name, price, rating, subtle wishlist circle, occasional small oxblood “NEW” or “BEST SELLER” badge
Lighting/mood: warm natural premium skincare photography, quiet luxury
Text (verbatim): “LUMENORA”, “Shop All”, “THE COMPLETE SELECTION”, “ALL”, “SKIN”, “BODY”, “SUN”, “SORT”, “FILTER”
Constraints: practical implementable layout; accurate major labels; same brand language throughout; thin ink rules; restrained shadows; no unrelated logos; no watermark
Avoid: huge empty hero, glossy gradients, excessive rounded cards, generic dashboard styling, glassmorphism, loud colors, clutter
```

- [ ] **Step 2: Inspect the generated image**

Open the image at original detail and verify:

- The full desktop page includes header, catalog, supporting strip, and footer.
- The catalog uses a clear four-column rhythm.
- The title is compact enough that products remain prominent.
- The ivory/ink/oxblood system is dominant.
- No device frame, watermark, or unrelated brand logo appears.

- [ ] **Step 3: Iterate only if a critical requirement failed**

If necessary, edit with one targeted instruction:

```text
Keep the existing Clean Luxury Catalog design unchanged. Correct only the failed requirement: make the product catalog a regular four-column grid with a compact Shop All intro, while preserving the palette, header, typography, product imagery, and full-page framing.
```

- [ ] **Step 4: Save the accepted PNG**

Copy the accepted generated output to:

```text
docs/mockups/lumenora-shop-all-concept-1-clean-luxury-catalog.png
```

Expected: one readable, polished, full-page desktop PNG.

### Task 2: Editorial Showcase Mockup

**Files:**
- Create: `docs/mockups/lumenora-shop-all-concept-2-editorial-showcase.png`

**Interfaces:**
- Consumes: approved palette and shared Lumenora brand shell
- Produces: the expressive, magazine-led direction

- [ ] **Step 1: Generate the dedicated image**

Use this prompt with the built-in image generation tool:

```text
Use case: ui-mockup
Asset type: full-page desktop ecommerce website mockup
Primary request: Create a shippable high-fidelity redesign of the Lumenora “Shop All” page called Editorial Showcase. Show a complete front-on desktop webpage from header through footer, clearly different from a standard catalog.
Scene/backdrop: flat website canvas, no browser chrome, no device frame, no presentation board
Style/medium: luxury independent beauty magazine translated into practical ecommerce UI; expressive, high-fashion, intentionally asymmetric
Composition/framing: approximately 1440px desktop viewport; consistent Lumenora global header; split hero with oversized editorial title and warm skincare lifestyle photography; compact controls; mixed-scale catalog with one large featured product tile and smaller cards; editorial ingredient story; newsletter; dark footer
Subject: LUMENORA wordmark; navigation “NEW IN”, “SKIN”, “BODY”, “SUN”, “BRANDS”; utilities “SEARCH”, “ACCOUNT”, “BAG 0”; heading “Shop All”; editorial labels “EDITOR’S SELECTION”, “THE RITUAL”, “WHY WE CHOSE IT”; realistic original skincare products
Color palette: ivory paper #F3EEE5, light paper #FFF8EF, ink #171312, oxblood #7D1428, sand #DED4C8
Typography: elegant high-contrast editorial serif with dramatic size changes; clean geometric sans serif for commerce controls
Product cards: mixed sizes but still easy to scan, brand, product name, price, rating, wishlist, restrained oxblood badges
Lighting/mood: warm directional daylight, refined editorial skincare photography, tactile paper and stone textures
Text (verbatim): “LUMENORA”, “Shop All”, “EDITOR’S SELECTION”, “THE RITUAL”, “WHY WE CHOSE IT”, “SORT”, “FILTER”
Constraints: practical ecommerce controls remain obvious; accurate major labels; thin ink rules; no unrelated logos; no watermark
Avoid: ordinary uniform grid as the dominant first impression, collage chaos, glossy gradients, excessive pills, glassmorphism, loud colors
```

- [ ] **Step 2: Inspect the generated image**

Open the image at original detail and verify:

- Split hero and mixed-scale catalog are immediately apparent.
- The page remains shoppable despite the editorial composition.
- Product hierarchy differs materially from Direction 1.
- The shared palette, header, and dark footer remain recognizable.
- No device frame, watermark, or third-party logo appears.

- [ ] **Step 3: Iterate only if a critical requirement failed**

If necessary, edit with one targeted instruction:

```text
Keep the existing Editorial Showcase design unchanged. Correct only the failed requirement: strengthen the split editorial hero and mixed-scale featured-product composition while keeping commerce controls clear and preserving the palette, brand shell, and full-page framing.
```

- [ ] **Step 4: Save the accepted PNG**

Copy the accepted generated output to:

```text
docs/mockups/lumenora-shop-all-concept-2-editorial-showcase.png
```

Expected: one readable, polished, full-page desktop PNG.

### Task 3: Curated Beauty Index Mockup

**Files:**
- Create: `docs/mockups/lumenora-shop-all-concept-3-curated-beauty-index.png`

**Interfaces:**
- Consumes: approved palette and shared Lumenora brand shell
- Produces: the expert, structured discovery direction

- [ ] **Step 1: Generate the dedicated image**

Use this prompt with the built-in image generation tool:

```text
Use case: ui-mockup
Asset type: full-page desktop ecommerce website mockup
Primary request: Create a shippable high-fidelity redesign of the Lumenora “Shop All” page called Curated Beauty Index. Show a complete front-on desktop webpage from header through footer, optimized for browsing and filtering a substantial skincare catalog.
Scene/backdrop: flat website canvas, no browser chrome, no device frame, no presentation board
Style/medium: premium expert beauty retailer, editorial but structured, informative without resembling a dashboard
Composition/framing: approximately 1440px desktop viewport; consistent Lumenora global header; slim typographic intro banner; persistent left filter sidebar; product count and sort row; spacious three-column product grid; curated recommendation panel within the catalog; newsletter; dark footer
Subject: LUMENORA wordmark; navigation “NEW IN”, “SKIN”, “BODY”, “SUN”, “BRANDS”; utilities “SEARCH”, “ACCOUNT”, “BAG 0”; heading “Shop All”; sidebar sections “CATEGORY”, “CONCERN”, “PRODUCT TYPE”, “BRAND”, “PRICE”; realistic original skincare products
Color palette: ivory paper #F3EEE5, light paper #FFF8EF, ink #171312, oxblood #7D1428, sand #DED4C8
Typography: elegant high-contrast editorial serif for title and products; compact geometric sans serif for filters and metadata
Product cards: spacious three-column layout with brand, name, price, rating, skin type, primary benefit, key ingredient, wishlist; selected filters use oxblood
Lighting/mood: soft neutral studio product photography with natural texture, expert and calm
Text (verbatim): “LUMENORA”, “Shop All”, “CATEGORY”, “CONCERN”, “PRODUCT TYPE”, “BRAND”, “PRICE”, “SORT BY”, “CURATED FOR YOU”
Constraints: sidebar is clearly visible and usable; layout is premium rather than dashboard-like; accurate major labels; thin ink rules; no unrelated logos; no watermark
Avoid: four-column standard catalog as the dominant structure, dark dashboard panels, glossy gradients, excessive pills, glassmorphism, clutter
```

- [ ] **Step 2: Inspect the generated image**

Open the image at original detail and verify:

- The left filter sidebar and three-column grid dominate the architecture.
- Product cards visibly include richer discovery metadata.
- The page feels premium and editorial, not like admin software.
- Oxblood is reserved for selections and emphasis.
- No device frame, watermark, or third-party logo appears.

- [ ] **Step 3: Iterate only if a critical requirement failed**

If necessary, edit with one targeted instruction:

```text
Keep the existing Curated Beauty Index design unchanged. Correct only the failed requirement: make the persistent left filter sidebar and spacious three-column product grid unmistakable, while preserving the premium editorial styling, palette, header, footer, and full-page framing.
```

- [ ] **Step 4: Save the accepted PNG**

Copy the accepted generated output to:

```text
docs/mockups/lumenora-shop-all-concept-3-curated-beauty-index.png
```

Expected: one readable, polished, full-page desktop PNG.

### Task 4: Modern Boutique Mockup

**Files:**
- Create: `docs/mockups/lumenora-shop-all-concept-4-modern-boutique.png`

**Interfaces:**
- Consumes: approved palette and shared Lumenora brand shell
- Produces: the contemporary conversion-focused direction

- [ ] **Step 1: Generate the dedicated image**

Use this prompt with the built-in image generation tool:

```text
Use case: ui-mockup
Asset type: full-page desktop ecommerce website mockup
Primary request: Create a shippable high-fidelity redesign of the Lumenora “Shop All” page called Modern Boutique. Show a complete front-on desktop webpage from header through footer with contemporary product discovery and quick commerce features.
Scene/backdrop: flat website canvas, no browser chrome, no device frame, no presentation board
Style/medium: modern premium skincare boutique, approachable and conversion-focused while retaining editorial sophistication
Composition/framing: approximately 1440px desktop viewport; consistent Lumenora global header; compact Shop All heading paired with a prominent search field; visual category cards; quick-filter chips; polished four-column product grid; mid-page “Build Your Ritual” bundle module; service strip; newsletter; dark footer
Subject: LUMENORA wordmark; navigation “NEW IN”, “SKIN”, “BODY”, “SUN”, “BRANDS”; utilities “SEARCH”, “ACCOUNT”, “BAG 0”; heading “Shop All”; category cards “SKIN”, “BODY”, “SUN”, “NEW ARRIVALS”; filters “HYDRATION”, “SENSITIVE SKIN”, “BRIGHTENING”, “SPF”; realistic original skincare products
Color palette: ivory paper #F3EEE5, light paper #FFF8EF, ink #171312, oxblood #7D1428, sand #DED4C8
Typography: elegant high-contrast editorial serif for headings; clean geometric sans serif for search, filters, product controls, and buttons
Product cards: brand, product name, price, rating, wishlist, subtle size option, strong but tasteful quick-add control, occasional badge
Lighting/mood: fresh warm studio skincare imagery, contemporary and inviting
Text (verbatim): “LUMENORA”, “Shop All”, “SEARCH THE EDIT”, “SKIN”, “BODY”, “SUN”, “NEW ARRIVALS”, “HYDRATION”, “SENSITIVE SKIN”, “BRIGHTENING”, “SPF”, “QUICK ADD”, “BUILD YOUR RITUAL”
Constraints: search, category cards, quick filters, and quick add are clearly visible; accurate major labels; restrained borders and spacing; no unrelated logos; no watermark
Avoid: generic marketplace blue, glossy gradients, overuse of rounded pills, glassmorphism, app-dashboard appearance, clutter
```

- [ ] **Step 2: Inspect the generated image**

Open the image at original detail and verify:

- Search, category cards, quick filters, and quick add are immediately visible.
- The Build Your Ritual module creates a clear mid-page commerce moment.
- The direction feels more contemporary and feature-rich than the other three.
- The shared Lumenora palette and brand shell remain intact.
- No device frame, watermark, or third-party logo appears.

- [ ] **Step 3: Iterate only if a critical requirement failed**

If necessary, edit with one targeted instruction:

```text
Keep the existing Modern Boutique design unchanged. Correct only the failed requirement: make the large product search, visual category cards, quick-filter controls, and tasteful Quick Add actions unmistakable while preserving the palette, brand shell, and full-page framing.
```

- [ ] **Step 4: Save the accepted PNG**

Copy the accepted generated output to:

```text
docs/mockups/lumenora-shop-all-concept-4-modern-boutique.png
```

Expected: one readable, polished, full-page desktop PNG.

### Task 5: Cross-Concept Validation and Delivery

**Files:**
- Verify: `docs/mockups/lumenora-shop-all-concept-1-clean-luxury-catalog.png`
- Verify: `docs/mockups/lumenora-shop-all-concept-2-editorial-showcase.png`
- Verify: `docs/mockups/lumenora-shop-all-concept-3-curated-beauty-index.png`
- Verify: `docs/mockups/lumenora-shop-all-concept-4-modern-boutique.png`

**Interfaces:**
- Consumes: the four accepted mockups
- Produces: a consistent comparison set ready for user selection

- [ ] **Step 1: Verify file presence and image readability**

Run:

```powershell
Get-Item docs\mockups\lumenora-shop-all-concept-*.png | Select-Object Name,Length
```

Expected: exactly four named PNG files, each with non-zero length.

- [ ] **Step 2: Compare the four images visually**

Open all four at original detail and confirm:

- Concept 1 is a regular clean four-column catalog.
- Concept 2 has a split hero and mixed-scale editorial composition.
- Concept 3 has a persistent sidebar and three-column discovery grid.
- Concept 4 has search, category cards, quick filters, quick add, and a ritual bundle.
- Palette, wordmark, global navigation, and footer feel like one brand system.

- [ ] **Step 3: Report deliverables**

Render all four images inline and provide their absolute workspace paths. Summarize each direction in one sentence and invite the user to choose a preferred concept or request a hybrid.
