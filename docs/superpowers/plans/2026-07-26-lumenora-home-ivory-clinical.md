# Lumenora Home Ivory Clinical Mockup Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Recreate the selected Direction 3 mockup with the current Lumenora ivory, charcoal, and oxblood color system while preserving its clinical UI component architecture.

**Architecture:** Use the Botanical Clinical Direction 3 PNG as the edit target. Perform one controlled ImageGen edit that treats layout, section order, component geometry, product density, and content hierarchy as invariants while changing the visual tokens, lighting, packaging palette, controls, newsletter, and footer.

**Tech Stack:** OpenAI built-in ImageGen, Codex image inspection, PNG output.

## Global Constraints

- Preserve Direction 3's header, hero, metric chips, Skin Goal cards, Recommended Formulas grid, ingredient spotlight, New Clinical Edit carousel, routine builder, trust row, testimonial, newsletter, and footer.
- Use warm ivory `#F7F4EE`, soft paper `#FFFDF8`, charcoal `#171717`, and oxblood `#8F2434`.
- Restrict sage to ingredient photography, botanical illustrations, and small supporting icons.
- Do not use deep green for large backgrounds, primary buttons, footer panels, or the dominant packaging system.
- Preserve at least twelve represented cosmetic products.
- Save the result non-destructively as `docs/mockups/lumenora-home-direction-3-ivory-clinical.png`.

---

### Task 1: Generate the Ivory Clinical Edit

**Files:**
- Read: `docs/mockups/lumenora-home-direction-3-botanical-clinical.png`
- Read: `docs/superpowers/specs/2026-07-26-lumenora-home-ivory-clinical-design.md`
- Create: built-in ImageGen output
- Create: `docs/mockups/lumenora-home-direction-3-ivory-clinical.png`

**Interfaces:**
- Consumes: the selected Direction 3 bitmap and approved Ivory Clinical visual tokens.
- Produces: one restyled Direction 3 full-page mockup without layout changes.

- [ ] **Step 1: Inspect the edit target**

Open `docs/mockups/lumenora-home-direction-3-botanical-clinical.png` and identify
the exact sections and geometry that must remain recognizable.

- [ ] **Step 2: Generate with this controlled edit prompt**

```text
Use case: precise-object-edit
Asset type: revised desktop full-page premium skincare ecommerce UI mockup
Input image: Image 1 is the edit target and exact source of truth for layout, section order, component geometry, product density and information hierarchy
Primary request: restyle Direction 3 from Botanical Clinical Minimal into Ivory Clinical using the current Lumenora website palette; change visual tokens and lighting only, not the approved UI architecture
Layout invariants: preserve the current Lumenora header; split evidence hero and four metrics; four Shop by Skin Goal cards; eight-card Recommended Formulas grid; four-column ingredient spotlight; New Clinical Edit carousel; three-step Build Your Routine module; trust row; testimonial; newsletter; footer
Palette: warm ivory #F7F4EE main canvas; soft paper #FFFDF8 cards; charcoal #171717 text, borders and primary buttons; oxblood #8F2434 badges, metric accents, pagination, selected controls and newsletter band; muted sage only in ingredient photography, botanical illustrations and very small icons
Hero treatment: warm natural-window light, cream stone, frosted glass, ivory packaging and small oxblood details; keep evidence-led metrics
Product cards: cream media backgrounds, thin charcoal rules, varied ivory/amber/frosted packaging, oxblood NEW/BEST SELLER/CLINICALLY TESTED badges, charcoal ADD TO BAG controls
Ingredient treatment: keep the four scientific comparison columns but use warm naturally lit macro photography and restrained oxblood fact labels; no dark-green background
Lower modules: oxblood step numbers, charcoal line icons, oxblood newsletter band and near-black footer with ivory type
Typography: preserve Lumenora editorial serif headings and readable sans-serif commerce UI
Constraints: preserve all text hierarchy, section order, number of cards and component proportions; maintain at least twelve represented products; make the result immediately feel like the current Lumenora website
Avoid: changing layout, removing components, merging sections, deep-green full-width surfaces, green primary buttons, green footer, generic hospital dashboard, device frame, browser chrome, watermark, mobile UI
```

- [ ] **Step 3: Save the accepted output**

Copy the selected built-in output to
`docs/mockups/lumenora-home-direction-3-ivory-clinical.png` without overwriting
the original Direction 3 file.

### Task 2: Verify the Revised Mockup

**Files:**
- Inspect: `docs/mockups/lumenora-home-direction-3-ivory-clinical.png`

**Interfaces:**
- Consumes: the generated Ivory Clinical PNG.
- Produces: one verified visual concept and a concise delivery summary.

- [ ] **Step 1: Verify layout preservation**

Confirm every original Direction 3 section remains present and recognizable in
the same order.

- [ ] **Step 2: Verify palette conversion**

Confirm:

```text
ivory dominates the canvas
charcoal dominates typography and primary controls
oxblood is the main UI accent
sage is limited to supporting botanical content
no deep-green footer or large green panel remains
```

- [ ] **Step 3: Verify commerce clarity**

Confirm at least twelve products remain represented and visible product cards
still communicate name, price, rating, wishlist, badge, and add-to-bag action.

- [ ] **Step 4: Verify file integrity**

Record the final PNG width, height, byte size, and SHA-256 hash.

- [ ] **Step 5: Deliver**

Render or link the final mockup, report the saved workspace path, state that it
was produced with built-in ImageGen, and note that it remains a visual concept
rather than implemented HTML/CSS.
