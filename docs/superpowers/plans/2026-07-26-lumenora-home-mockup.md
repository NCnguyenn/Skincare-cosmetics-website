# Lumenora Home Mockup Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Generate and visually verify one professional desktop full-page Lumenora Home mockup that balances luxury storytelling with a sixteen-product cosmetic merchandising experience.

**Architecture:** Edit the accepted mockup rather than restarting its visual direction. Preserve its header, hero, concern cards, editorial treatment, trust content, newsletter, and footer; replace the merchandising area with an eight-product single-row Best Sellers carousel and an eight-product New & Curated grid, then visually inspect the revised bitmap against a fixed checklist.

**Tech Stack:** OpenAI built-in ImageGen, Codex image inspection, PNG output.

## Global Constraints

- Generate one flat, front-facing desktop full-page webpage mockup at a visual width of 1440 pixels.
- Preserve the current Lumenora header without redesigning its structure, spacing, navigation, logo placement, or utility icons.
- Use the approved Quiet Luxury Commerce direction: warm ivory, charcoal, restrained oxblood, muted sage, editorial serif headings, readable sans-serif UI.
- Include eight Best Sellers in one horizontal carousel that shows four complete cards at once and visually indicates more products continue horizontally.
- Include eight New & Curated products in a four-column by two-row grid with meaningful skincare, bodycare, and suncare variety.
- Every visible product card includes product imagery, name, price, rating, wishlist control, and add-to-bag action.
- Do not include a device frame, browser chrome, annotations, watermark, marquee, duplicated product grid, or dense ritual cards.

---

### Task 1: Generate the Desktop Full-Page Mockup

**Files:**
- Read: `docs/superpowers/specs/2026-07-26-lumenora-home-mockup-design.md`
- Read: `docs/mockups/lumenora-home-quiet-luxury-commerce-desktop.png`
- Create: built-in ImageGen preview output
- Create: `docs/mockups/lumenora-home-quiet-luxury-commerce-desktop-v2.png`

**Interfaces:**
- Consumes: the accepted first mockup plus the revised merchandising requirements from the design spec.
- Produces: one non-destructive portrait-oriented full-page desktop website mockup bitmap.

- [ ] **Step 1: Build the generation prompt**

Use this exact structured intent:

```text
Use case: ui-mockup
Asset type: polished desktop full-page ecommerce website mockup
Primary request: edit the accepted Lumenora Home mockup only to expand and improve its product merchandising while preserving the approved Quiet Luxury Commerce art direction
Visual invariants: keep the current two-row header, hero, Shop by Concern cards, oxblood editorial quiz banner, brand promise, community testimonial, newsletter and footer visually unchanged
Best Sellers requirement: provide eight products in one horizontal carousel; desktop visibly shows four complete cards at once, a partial next-card cue, previous/next arrow controls and restrained pagination; the carousel must read as a controlled one-card-at-a-time slider rather than a continuous marquee
New & Curated requirement: add a separate section below Best Sellers containing exactly eight product cards in a four-column by two-row grid and one centered “SHOP ALL PRODUCTS” action
Product variety: mix serum, toner, moisturizer, facial cream, cleanser, body lotion, suncare and one treatment product
Product card requirement: realistic premium cosmetic packaging, readable short product name, price, star rating, wishlist heart, compact “ADD TO BAG” action; use “NEW”, “BEST SELLER” and “LIMITED” badges selectively
Style/medium: high-fidelity front-facing web UI design, fashion editorial art direction, realistic skincare photography
Color palette: warm ivory, charcoal, restrained oxblood, muted botanical sage
Typography: elegant high-contrast serif display type paired with clean readable sans-serif UI text
Composition/framing: 1440-pixel desktop visual proportions, long full-page portrait canvas, consistent content grid, generous whitespace, strong hierarchy
Text (verbatim where prominent): "SKIN, EDITED WITH LIGHT.", "SHOP THE EDIT", "TAKE THE QUIZ", "SHOP BY CONCERN", "HYDRATION", "BRIGHTENING", "SENSITIVE SKIN", "BEST SELLERS", "NEW & CURATED", "SHOP ALL PRODUCTS"
Avoid: changing accepted non-product sections, device frame, browser chrome, presentation background, annotations, watermark, continuous marquee, unlabeled or duplicate product grids, tiny unreadable product cards, excessive uppercase microcopy, competing section styles
```

- [ ] **Step 2: Generate one image**

Run one built-in ImageGen edit call using the accepted mockup as the edit target. Preserve all non-merchandising areas and expand only the product sections.

- [ ] **Step 3: Render the output inline**

Return the generated bitmap directly in the conversation so the full composition can be reviewed before any implementation work.

### Task 2: Perform Visual Quality Assurance

**Files:**
- Inspect: generated ImageGen preview output

**Interfaces:**
- Consumes: the bitmap produced by Task 1.
- Produces: a pass decision or one narrowly targeted regeneration instruction.

- [ ] **Step 1: Check structure**

Confirm the image visibly includes, in order:

```text
unchanged current header
hero
Shop by Concern
eight-product single-row Best Sellers carousel showing four cards at once
eight-product New & Curated grid in two rows
single editorial quiz banner
brand promise
community or testimonial
newsletter
footer
```

- [ ] **Step 2: Check commerce clarity**

Confirm the composition communicates sixteen products in total:

```text
Best Sellers: eight products represented in one carousel, four complete cards visible at once
New & Curated: eight complete products visible in a four-column by two-row grid
Variety: serum, toner, moisturizer, cream, cleanser, bodycare, suncare and treatment
Cards: image, name, price, rating, wishlist and add-to-bag action
```

- [ ] **Step 3: Check visual direction**

Confirm the page uses one coherent ivory/charcoal/oxblood/sage system, consistent grids, restrained typography, and enough whitespace to feel premium.

- [ ] **Step 4: Check exclusions**

Reject the output if it contains a redesigned header, changed non-product section, device frame, duplicated or unlabeled product grid, continuous marquee, fewer than eight visible New & Curated cards, illegible product section, or unrelated UI.

- [ ] **Step 5: Apply at most one targeted iteration if needed**

If a required visual fails, regenerate once while changing only that defect. Preserve every part that already satisfies the checklist.

- [ ] **Step 6: Deliver**

Copy the accepted output non-destructively to `docs/mockups/lumenora-home-quiet-luxury-commerce-desktop-v2.png`, render it inline, and state that it is a visual concept rather than implemented HTML/CSS.
