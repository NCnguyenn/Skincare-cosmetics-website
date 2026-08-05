# Lumenora Use Case Presentation Image Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Generate a presentation-ready English UML use case overview image for Lumenora using the built-in image-generation capability.

**Architecture:** Use the supplied legacy diagram only as a composition and styling reference. Generate one clean 16:9 infographic directly with the built-in image-generation tool, then visually inspect it and make at most one targeted image-generation correction if labels or UML relationships are defective.

**Tech Stack:** Built-in image generation; local image inspection; no PlantUML, Mermaid, SVG, HTML, canvas, or diagram-generating code.

## Global Constraints

- All visible labels must be in English and match the approved specification.
- Preserve the approved actors, five functional domains, high-level use cases, and UML relationships.
- Match the supplied reference's organized colored-domain presentation while reducing density and crossed lines.
- Use a wide 16:9 presentation composition with high text contrast and a compact UML legend.
- Do not use code to draw, compose, or post-process the diagram.
- Do not add logos, watermarks, decorative illustrations, or 3D effects.

---

### Task 1: Generate the Presentation Overview

**Inputs:**
- Read: `docs/superpowers/specs/2026-08-02-lumenora-use-case-presentation-image-design.md`
- Reference image: `C:/Users/CHINGU~1/AppData/Local/Temp/codex-clipboard-2a007eb1-9f6a-4873-8da2-03ef271d336e.png`

**Produces:**
- One built-in generated 16:9 use case overview image rendered inline.

- [ ] **Step 1: Submit the approved structured prompt to built-in image generation**

Use the reference image for overall composition only. Explicitly enumerate every exact actor, domain title, use case label, relationship, business note, and avoid constraint from the approved specification.

- [ ] **Step 2: Wait for image generation to complete**

Expected: one wide, clean UML overview with readable English text and no watermark.

### Task 2: Validate and Correct the Result

**Inputs:**
- Generated image from Task 1.
- Approved design specification.

**Produces:**
- Accepted final image or one corrected final variant.

- [ ] **Step 1: Inspect visual and semantic accuracy**

Check the title, four actors, actor generalization, five domain headings, all exact use case labels, `include` and `extend` directions, SePay association, legend, business notes, line crossings, and overall legibility.

- [ ] **Step 2: Apply at most one targeted correction if needed**

If text or UML defects materially affect presentation, issue one follow-up image-generation request that changes only those defects and preserves the approved composition. Otherwise accept the first generation.

- [ ] **Step 3: Deliver the final image**

Render the selected image inline and report that built-in image-generation mode was used, including the final prompt summary.
