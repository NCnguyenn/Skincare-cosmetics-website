# Lumenora Home Mockup Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Generate and visually verify one professional desktop full-page Lumenora Home mockup that balances luxury storytelling with clear cosmetic-product commerce.

**Architecture:** Use the approved design spec as the source of truth, shape it into one production-oriented ImageGen prompt, then visually inspect the generated bitmap against a fixed checklist. Preserve the current header as an explicit visual invariant and use a visible four-product Best Sellers row to make the commerce purpose unmistakable.

**Tech Stack:** OpenAI built-in ImageGen, Codex image inspection, PNG output.

## Global Constraints

- Generate one flat, front-facing desktop full-page webpage mockup at a visual width of 1440 pixels.
- Preserve the current Lumenora header without redesigning its structure, spacing, navigation, logo placement, or utility icons.
- Use the approved Quiet Luxury Commerce direction: warm ivory, charcoal, restrained oxblood, muted sage, editorial serif headings, readable sans-serif UI.
- Include a clearly visible Best Sellers row with four cosmetic products, product imagery, names, prices, ratings, wishlist controls, and add-to-bag actions.
- Do not include a device frame, browser chrome, annotations, watermark, marquee, duplicated product grid, or dense ritual cards.

---

### Task 1: Generate the Desktop Full-Page Mockup

**Files:**
- Read: `docs/superpowers/specs/2026-07-26-lumenora-home-mockup-design.md`
- Create: built-in ImageGen preview output

**Interfaces:**
- Consumes: approved layout, visual direction, copy, exclusions, and header invariant from the design spec.
- Produces: one portrait-oriented full-page desktop website mockup bitmap.

- [ ] **Step 1: Build the generation prompt**

Use this exact structured intent:

```text
Use case: ui-mockup
Asset type: polished desktop full-page ecommerce website mockup
Primary request: redesign only the Lumenora Home content below its existing header using the approved Quiet Luxury Commerce direction; make the result visibly a premium cosmetics ecommerce website
Header invariant: retain the current two-row Lumenora header unchanged, including centered LUMENORA wordmark, language selector, navigation, search, wishlist, bag, and account utilities
Required sections in order: luminous split hero; three-card Shop by Concern; four-card Best Sellers cosmetics row; oxblood editorial skin-quiz banner; three-point brand promise; restrained community testimonial; newsletter; minimal dark footer
Product requirement: show four distinct premium skincare products with realistic cosmetic packaging, product names, prices, ratings, wishlist icons, and add-to-bag actions
Style/medium: high-fidelity front-facing web UI design, fashion editorial art direction, realistic skincare photography
Color palette: warm ivory, charcoal, restrained oxblood, muted botanical sage
Typography: elegant high-contrast serif display type paired with clean readable sans-serif UI text
Composition/framing: 1440-pixel desktop visual proportions, long full-page portrait canvas, consistent content grid, generous whitespace, strong hierarchy
Text (verbatim where prominent): "SKIN, EDITED WITH LIGHT.", "SHOP THE EDIT", "TAKE THE QUIZ", "SHOP BY CONCERN", "HYDRATION", "BRIGHTENING", "SENSITIVE SKIN", "BEST SELLERS"
Avoid: device frame, browser chrome, presentation background, annotations, watermark, marquee, duplicate product grids, tiny unreadable product cards, excessive uppercase microcopy, competing section styles
```

- [ ] **Step 2: Generate one image**

Run one built-in ImageGen call with the structured prompt. Generate a new image rather than editing an existing local screenshot, while treating the current header description as an invariant.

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
four-product Best Sellers row
single editorial quiz banner
brand promise
community or testimonial
newsletter
footer
```

- [ ] **Step 2: Check commerce clarity**

Confirm that at least four cosmetics products are clearly visible and recognizable as skincare merchandise, with card-level shopping UI rather than decorative product photography alone.

- [ ] **Step 3: Check visual direction**

Confirm the page uses one coherent ivory/charcoal/oxblood/sage system, consistent grids, restrained typography, and enough whitespace to feel premium.

- [ ] **Step 4: Check exclusions**

Reject the output if it contains a redesigned header, device frame, duplicated product grid, marquee, illegible product section, or unrelated UI.

- [ ] **Step 5: Apply at most one targeted iteration if needed**

If a required visual fails, regenerate once while changing only that defect. Preserve every part that already satisfies the checklist.

- [ ] **Step 6: Deliver**

Render the final accepted mockup inline and state that it is a visual concept, not implemented HTML/CSS.
