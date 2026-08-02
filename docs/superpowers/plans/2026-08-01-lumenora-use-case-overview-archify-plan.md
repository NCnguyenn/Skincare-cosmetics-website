# Lumenora Use-Case Overview Archify Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Create a validated standalone UML Use Case diagram for the current Lumenora e-commerce system.

**Architecture:** `scripts/lumenora-use-case-model.mjs` is the authoritative model containing actors, groups, use cases, notes, palette, and routed relationships. Its `writeModelJson()` function is the only JSON writer; the JSON, SVG, and HTML in `docs/` are generated outputs. A Node generator produces inline SVG and the interactive HTML wrapper; a separate validator checks semantic contracts and geometry; Puppeteer Core produces the PNG and runtime receipt.

**Tech Stack:** Node.js, inline SVG, standalone HTML/CSS/JavaScript, Puppeteer Core, Google Chrome, PowerShell.

## Global Constraints

- Exactly four actors: `Visitor / Guest`, `Authenticated Customer`, `Admin`, and `SePay`.
- Exactly one system boundary titled `Lumenora E-commerce System`.
- Exactly 74 use cases, matching the attached specification's six groups.
- Authenticated Customer generalizes Visitor / Guest; Admin is independent; SePay has one association only.
- `<<include>>` arrows point from the required parent use case to the included child; `<<extend>>` arrows point from extension to base.
- No `Delete Product` use case.
- Never overwrite existing files in `docs/`; create only the named Archify artifacts and the new support spec/plan/validation report.
- Run validation after every candidate edit and perform visual PNG QA before claiming completion.

---

### Task 1: Build the authoritative model and contract validator

**Files:**
- Source of truth: `scripts/lumenora-use-case-model.mjs`
- Generate: `docs/lumenora-use-case-overview-archify.json`
- Create: `scripts/validate_lumenora_use_case_archify.mjs`

**Interfaces:**
- JSON top-level keys: `meta`, `canvas`, `boundary`, `groups`, `actors`, `useCases`, `notes`, `relationships`, `palette`.
- Each actor has `id`, `label`, `x`, `y`, `side`.
- Each group has `id`, `label`, `x`, `y`, `width`, `height`, `color`.
- Each use case has `id`, `label`, `group`, `x`, `y`, `width`, `height`, `kind`.
- Each relationship has `id`, `type`, `from`, `to`, `label`, and `route` containing model-owned waypoints.
- Validator exits non-zero for semantic or geometry violations and writes `docs/lumenora-use-case-overview-validation.json`.

- [ ] **Step 1: Add the semantic contract**

Require the four exact actors, one exact boundary, all 74 labels from the attached request, the six group labels, the 42 exact include pairs, the 7 exact extend pairs, and the Customer-to-Visitor generalization.

- [ ] **Step 2: Add geometry checks**

Check that actors are outside the boundary, use cases and group rectangles are within it, every ellipse has positive dimensions, every route stays in the viewBox, relationship endpoints terminate on the correct ellipse boundary, and no route segment intersects an unrelated ellipse.

- [ ] **Step 3: Add label and forbidden-content checks**

Check that include/extend labels have distinct bounding boxes with at least 24 px clearance, no label overlaps an unrelated ellipse, no label is clipped, and neither `Delete Product` nor a fifth actor is present.

- [ ] **Step 4: Run the model validator**

Run `node scripts/validate_lumenora_use_case_archify.mjs --model-only` and require `actors: 4`, `useCases: 74`, `include: 42`, `extend: 7`, `generalization: 1`, and `warnings: 0`.

### Task 2: Generate the SVG and standalone HTML

**Files:**
- Create: `scripts/build_lumenora_use_case_archify.mjs`
- Create: `docs/lumenora-use-case-overview-archify.svg`
- Create: `docs/lumenora-use-case-overview-archify.html`

**Interfaces:**
- `loadModel(path): object`
- `renderSvg(model): string`
- `renderHtml(svg, model): string`
- Every actor group has `data-actor-id`; every ellipse has `data-use-case-id`; every relation has `data-relationship-id` and `data-type`; the boundary has `data-system-boundary`.

- [ ] **Step 1: Implement SVG primitives**

Implement XML escaping, multiline label wrapping, ellipse rendering, stick-figure rendering with head/body/two arms/two legs and label below, dashed group rectangles, notes, relation markers, relation labels with white masks, title, subtitle, and legend.

- [ ] **Step 2: Implement the interactive HTML wrapper**

Embed the SVG inline, add light/dark theme toggle, pan/zoom controls, reset view, and search/focus that highlights matching use cases without changing the model or introducing console errors.

- [ ] **Step 3: Generate the first candidate**

Run `node scripts/build_lumenora_use_case_archify.mjs`, then run both the Archify doctor receipt and the custom validator. Keep geometry controls limited to the model routes.

### Task 3: Render PNG and runtime QA

**Files:**
- Create: `scripts/render_lumenora_use_case_archify.mjs`
- Create: `docs/lumenora-use-case-overview-archify.png`
- Modify only if a diagnosed issue is found: `docs/lumenora-use-case-overview-archify.json`

**Interfaces:**
- Renderer imports direct `puppeteer-core`, resolves Chrome from `LUMENORA_CHROME_PATH` before supported Windows/Linux/macOS defaults, and always removes its temporary OS-profile directory.
- Renderer writes a JSON runtime section into `docs/lumenora-use-case-overview-validation.json` with page errors, console errors, element counts, clipping, PNG dimensions, and the final visual-review status. The receipt can pass only when a reviewer has inspected the PNG and explicitly supplies `LUMENORA_VISUAL_REVIEW=pass`; otherwise it records `visualReview: "pending"` and fails.

- [ ] **Step 1: Capture runtime checks**

Load the local HTML, capture `pageerror` and console errors, assert one boundary, four actors, 74 use cases, and no SVG text or ellipse bounds outside the viewBox.

- [ ] **Step 2: Export high-resolution PNG**

Set viewport to the model canvas dimensions and device scale factor 1, take a lossless PNG screenshot of the SVG frame, and report actual width and height.

- [ ] **Step 3: Inspect the PNG**

Use `view_image` to verify actor placement, readable labels, arrow direction, separate include/extend corridors, no unrelated ellipse crossing, no clipping, and the four required notes.

- [ ] **Step 4: Apply focused repairs if necessary**

Change one diagnosed coordinate or route per round, rebuild, rerun validator and renderer, and inspect again. Stop after at most two correction rounds or report the remaining concrete defect.

### Task 4: Freeze and hand off

**Files:**
- Verify: `docs/lumenora-use-case-overview-archify.html`
- Verify: `docs/lumenora-use-case-overview-archify.svg`
- Verify: `docs/lumenora-use-case-overview-archify.png`
- Verify: `docs/lumenora-use-case-overview-archify.json`
- Verify: `docs/lumenora-use-case-overview-validation.json`

- [ ] **Step 1: Run final validator and renderer without edits afterward**

Require zero errors, zero warnings, no page or console errors, no clipped nodes, and the exact actor/use-case/relation counts.

- [ ] **Step 2: Report artifact paths and QA results**

Return clickable absolute paths, counts, validator result, visual QA result, and any remaining follow-up item.
