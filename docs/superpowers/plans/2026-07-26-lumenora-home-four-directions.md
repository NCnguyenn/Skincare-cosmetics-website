# Lumenora Home Four-Direction Mockups Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Produce four distinct desktop full-page Lumenora Home mockups for side-by-side evaluation of layout, art direction, and product-merchandising strategy.

**Architecture:** Use the current Lumenora desktop screenshot only as the shared header and brand-identity reference. Reuse the accepted Quiet Luxury v2 as Direction 1, generate Directions 2–4 independently with separate ImageGen calls, save all outputs non-destructively, and verify each against the shared commerce checklist plus its direction-specific layout.

**Tech Stack:** OpenAI built-in ImageGen, Codex image inspection, PNG output.

## Global Constraints

- Preserve the current Lumenora header structure and utilities in every direction.
- Produce flat, front-facing full-page desktop website mockups without device frames or browser chrome.
- Show at least twelve cosmetic products per direction.
- Include skincare, bodycare, and suncare variety.
- Product cards must communicate image, name, price, rating, wishlist, selective badge, and add-to-bag action.
- Include category or concern discovery plus one personalized quiz or routine CTA.
- Make section order, grid composition, typography, photography, and component treatment genuinely different across directions.
- Save all four files under `docs/mockups/` without overwriting earlier mockups.

---

### Task 1: Prepare Direction 1 — Quiet Luxury Commerce

**Files:**
- Read: `docs/mockups/lumenora-home-quiet-luxury-commerce-desktop-v2.png`
- Create: `docs/mockups/lumenora-home-direction-1-quiet-luxury.png`

**Interfaces:**
- Consumes: the accepted Quiet Luxury v2 mockup.
- Produces: the first comparison asset using the approved balanced luxury-commerce direction.

- [ ] **Step 1: Copy the accepted mockup non-destructively**

Copy `docs/mockups/lumenora-home-quiet-luxury-commerce-desktop-v2.png` to
`docs/mockups/lumenora-home-direction-1-quiet-luxury.png`.

- [ ] **Step 2: Verify the direction**

Confirm the image contains the preserved header, split hero, Shop by Concern,
Best Sellers carousel, eight-card New & Curated grid, quiz banner, trust row,
testimonial, newsletter, and footer.

### Task 2: Generate Direction 2 — Editorial Beauty Magazine

**Files:**
- Read: `C:\tmp\home-review-desktop-current.png`
- Create: built-in ImageGen output
- Create: `docs/mockups/lumenora-home-direction-2-editorial-magazine.png`

**Interfaces:**
- Consumes: the current screenshot as a header-only reference and Direction 2 from the approved spec.
- Produces: a fashion-magazine-led shoppable Home mockup.

- [ ] **Step 1: Generate with this direction-specific prompt**

```text
Use case: ui-mockup
Asset type: desktop full-page premium beauty ecommerce concept
Input image: reference only for the existing Lumenora header, wordmark, navigation and utilities; generate a completely new layout below the header
Primary request: create an Editorial Beauty Magazine direction for Lumenora, combining bold fashion publishing with professional shoppable cosmetics UI
Required layout: preserved header; cinematic full-width hero with oversized vertical “SKIN, EDITED WITH LIGHT.” headline; asymmetric three-story concern collage; six-product horizontal “EDITOR'S PICKS” rail; split editorial story with two embedded shoppable product cards; twelve-product “THE BEAUTY DESK” mixed-size editorial grid; full-width numbered quiz story; large pull-quote testimonial; compact newsletter; black editorial footer
Product requirement: at least twelve clearly purchasable skincare, bodycare and suncare items with image, name, price, rating, heart, selective badge and add-to-bag action
Style: cream, black, warm stone and burgundy; oversized fashion serif; condensed sans-serif metadata; cinematic crops; magazine rules; issue numbers; controlled overlap
Constraints: keep the existing header structure; flat front-facing long desktop page; keep commerce actions readable despite the editorial composition
Avoid: copying the Quiet Luxury section order, standard repetitive four-column layout throughout, device frame, browser chrome, watermark, mobile UI
```

- [ ] **Step 2: Save the generated output**

Copy the accepted built-in output to
`docs/mockups/lumenora-home-direction-2-editorial-magazine.png`.

### Task 3: Generate Direction 3 — Botanical Clinical Minimal

**Files:**
- Read: `C:\tmp\home-review-desktop-current.png`
- Create: built-in ImageGen output
- Create: `docs/mockups/lumenora-home-direction-3-botanical-clinical.png`

**Interfaces:**
- Consumes: the current screenshot as a header-only reference and Direction 3 from the approved spec.
- Produces: a clinical-evidence-led botanical Home mockup.

- [ ] **Step 1: Generate with this direction-specific prompt**

```text
Use case: ui-mockup
Asset type: desktop full-page premium botanical clinical skincare ecommerce concept
Input image: reference only for the existing Lumenora header, wordmark, navigation and utilities; generate a completely new layout below the header
Primary request: create a Botanical Clinical Minimal direction for Lumenora, balancing clean botanical credibility, clinical evidence and clear product shopping
Required layout: preserved header; two-column evidence-led hero with product family and result metrics; four Shop by Skin Goal cards with concern, ingredient and benefit labels; eight-product “RECOMMENDED FORMULAS” grid; horizontal ingredient spotlight comparing hydration, brightening, barrier and sun protection; eight-product “NEW CLINICAL EDIT” carousel; three-step routine-builder quiz; proof-and-standards row; clinical testimonial; newsletter; deep-green footer
Product requirement: at least sixteen products represented across grid and carousel, with visible packaging variety and professional cards containing name, price, rating, wishlist, selective badge and add-to-bag action
Style: clean white, pale sage, deep botanical green, charcoal and small oxblood accents; frosted glass packaging; ingredient macro photography; metric chips; clinical diagrams; structured grids; refined serif headings and highly readable modern sans-serif
Constraints: preserve the current header structure; flat front-facing long desktop page; evidence and ingredients must support commerce rather than replace product visibility
Avoid: fashion-magazine overlap, warm luxury-only palette, generic medical dashboard, device frame, browser chrome, watermark, mobile UI
```

- [ ] **Step 2: Save the generated output**

Copy the accepted built-in output to
`docs/mockups/lumenora-home-direction-3-botanical-clinical.png`.

### Task 4: Generate Direction 4 — Premium Beauty Marketplace

**Files:**
- Read: `C:\tmp\home-review-desktop-current.png`
- Create: built-in ImageGen output
- Create: `docs/mockups/lumenora-home-direction-4-premium-marketplace.png`

**Interfaces:**
- Consumes: the current screenshot as a header-only reference and Direction 4 from the approved spec.
- Produces: a premium department-store-style Home mockup.

- [ ] **Step 1: Generate with this direction-specific prompt**

```text
Use case: ui-mockup
Asset type: desktop full-page premium beauty marketplace ecommerce concept
Input image: reference only for the existing Lumenora header, wordmark, navigation and utilities; generate a completely new layout below the header
Primary request: create a Premium Beauty Marketplace direction for Lumenora with strong catalog depth, professional merchandising components and restrained quiet-luxury polish
Required layout: preserved header; commerce hero with campaign image, promotion message and two shopping CTAs; six visual category tiles for skincare, bodycare, suncare, cleansers, treatments and sets; eight-product “TRENDING NOW” carousel showing four cards at once; twelve-product “NEW ARRIVALS” grid in four columns by three rows; two promotional cards for routine bundles and skin quiz; restrained brand-discovery rail; recently loved social-proof row; newsletter; structured dark marketplace footer
Product requirement: at least sixteen products represented, with realistic varied premium packaging and cards showing name, price, rating, wishlist, selective NEW/BEST SELLER/LIMITED badge and add-to-bag action
Style: warm neutral base, charcoal, oxblood promotional panels, soft gold details, editorial serif headings, compact commerce sans-serif, premium product cutouts, clear category chips and carousel controls
Constraints: preserve the current header structure; flat front-facing long desktop page; high product density must remain organized, premium and readable
Avoid: clinical dashboard styling, magazine-style overlap, cluttered discount marketplace, neon sale colors, device frame, browser chrome, watermark, mobile UI
```

- [ ] **Step 2: Save the generated output**

Copy the accepted built-in output to
`docs/mockups/lumenora-home-direction-4-premium-marketplace.png`.

### Task 5: Compare and Verify All Four Directions

**Files:**
- Inspect: `docs/mockups/lumenora-home-direction-1-quiet-luxury.png`
- Inspect: `docs/mockups/lumenora-home-direction-2-editorial-magazine.png`
- Inspect: `docs/mockups/lumenora-home-direction-3-botanical-clinical.png`
- Inspect: `docs/mockups/lumenora-home-direction-4-premium-marketplace.png`

**Interfaces:**
- Consumes: all four direction assets.
- Produces: four verified comparison deliverables and a concise evaluation summary.

- [ ] **Step 1: Verify shared requirements**

For every image, confirm:

```text
preserved Lumenora header structure
full desktop page
at least twelve products
product-card commerce controls
category or concern discovery
quiz or routine CTA
newsletter and footer
no device frame, browser chrome or watermark
```

- [ ] **Step 2: Verify genuine differentiation**

Confirm:

```text
Direction 1 = balanced ivory Quiet Luxury grid and carousel
Direction 2 = asymmetrical magazine composition and embedded shopping
Direction 3 = white/sage clinical evidence and ingredient system
Direction 4 = dense premium marketplace categories, promotions and catalog
```

- [ ] **Step 3: Verify file integrity**

For all four PNG files, record width, height, byte size, and SHA-256 hash.

- [ ] **Step 4: Deliver**

Render or link all four mockups with short labels, state that they were produced
with built-in ImageGen, and summarize the strongest use case of each direction.
