# Lumenora Shop All Balanced Luxury V2 Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Produce one more professional and luxurious full-page Shop All mockup while preserving the approved Clean Luxury Catalog’s commerce-first four-column structure.

**Architecture:** Use the approved V1 PNG as an image-editing target with one comprehensive built-in image-generation edit. Inspect the result against a fixed commerce and visual checklist, make at most one focused correction if a critical requirement is absent, then save the accepted output as a separate V2 PNG.

**Tech Stack:** Built-in OpenAI image generation, Codex image inspection, PNG raster assets

## Global Constraints

- Preserve the tall full-page desktop presentation, LUMENORA brand shell, four-column catalog, quiet-luxury skincare photography, and dark footer.
- Use paper `#F3EEE5`, light paper `#FFF8EF`, ink `#171312`, oxblood `#7D1428`, and sand `#DED4C8`.
- Keep commerce clarity ahead of editorial decoration.
- Keep all product branding original to Lumenora and avoid third-party trademarks.
- Keep “LUMENORA,” “Shop All,” “The Hydration Edit,” “Quick Add,” “Sort By,” and “Filter” accurate and legible.
- Do not add browser chrome, device frames, watermarks, or presentation-board backgrounds.
- Do not overwrite `docs/mockups/lumenora-shop-all-concept-1-clean-luxury-catalog.png`.

---

### Task 1: Edit and Deliver Balanced Luxury Commerce V2

**Files:**
- Read: `docs/mockups/lumenora-shop-all-concept-1-clean-luxury-catalog.png`
- Create: `docs/mockups/lumenora-shop-all-clean-luxury-balanced-commerce-v2.png`

**Interfaces:**
- Consumes: approved Clean Luxury Catalog V1 as the edit target
- Produces: one full-page Balanced Luxury Commerce V2 PNG

- [ ] **Step 1: Confirm the V1 edit target is readable**

Open `docs/mockups/lumenora-shop-all-concept-1-clean-luxury-catalog.png` at original detail.

Expected:

- Tall desktop page
- Four-column grid
- Ivory, ink, oxblood, and sand palette
- LUMENORA header and dark footer

- [ ] **Step 2: Generate the V2 edit**

Use the built-in image-generation tool in edit mode with the V1 image and this prompt:

```text
Use case: precise-object-edit
Asset type: tall full-page desktop ecommerce website mockup
Input images: Image 1 is the approved Lumenora Clean Luxury Catalog V1 and the edit target
Primary request: Upgrade the existing page into “Balanced Luxury Commerce V2.” Keep it unmistakably a commerce-first Shop All catalog, but make the complete UI feel more professional, intentional, and luxurious.

Preserve exactly: the tall front-on full-page desktop framing; centered LUMENORA brand identity; ivory, light-paper, ink, oxblood, and sand palette; elegant serif and geometric sans typography pairing; realistic warm Lumenora skincare product photography; regular four-column product grid; dark footer; no browser or device frame.

Revise the hero: replace the large centered empty title area with a compact asymmetric luxury intro. Place “Shop All” with a concise positioning statement and product/brand counts on the left. Add a refined small skincare still-life or material-study image on the right. Keep the hero shallow so the shopping controls and first product row remain near the top.

Revise the catalog toolbar: show category tabs “ALL”, “SKIN”, “BODY”, “SUN”; visible product count; compact catalog search; “SORT BY”; “FILTER +”; a precise oxblood active state; thin borders; disciplined spacing. Make the toolbar look plausibly sticky.

Upgrade the product cards while preserving the regular four-column grid: each card shows LUMENORA brand, product name, one short benefit or product-type line, size or volume, price, rating and review count, wishlist control, and selective “NEW” or “BEST SELLER” badges. Demonstrate only one or two hover states with a tasteful oxblood “QUICK ADD” control; do not place large permanent buttons on every card.

After approximately two product rows, insert one shallow full-width merchandising module titled “THE HYDRATION EDIT.” Combine a warm editorial skincare image, concise hydration copy, three related products or a small ritual bundle, and one “SHOP THE EDIT” CTA. Resume the same four-column product grid immediately below it.

Refine the lower page: elegant service-benefit strip for shipping, samples, returns, and secure payments; restrained newsletter; better aligned dark Lumenora footer.

Color palette: paper #F3EEE5, light paper #FFF8EF, ink #171312, oxblood #7D1428, sand #DED4C8.
Visual treatment: thin ink rules, subtle tonal surfaces, spacious alignment, no heavy shadows. Use oxblood only for active states, small badges, Quick Add, and the primary merchandising CTA.
Text (verbatim): “LUMENORA”, “Shop All”, “THE HYDRATION EDIT”, “QUICK ADD”, “SHOP THE EDIT”, “SORT BY”, “FILTER +”.
Constraints: all product labels use LUMENORA or original fictional generic names; no third-party trademarks; practical implementable ecommerce UI; full-page desktop page from header to footer; no watermark.
Avoid: turning the page into a magazine landing page; large empty hero; asymmetric product grid; button clutter; generic marketplace styling; glossy gradients; glassmorphism; excessive pills; loud colors.
```

- [ ] **Step 3: Inspect the generated V2**

Open the generated image at original detail and verify all nine items:

1. The full-page desktop framing is preserved.
2. The page remains a regular four-column shopping catalog.
3. The hero is compact, asymmetric, and more distinctive than V1.
4. The toolbar includes categories, product count, search, Sort By, and Filter.
5. Product cards include benefit, size, price, rating, review count, and wishlist.
6. Quick Add appears on only one or two representative cards.
7. “The Hydration Edit” appears after approximately two product rows.
8. The catalog resumes below the merchandising module.
9. The palette, Lumenora identity, newsletter, and dark footer remain consistent.

- [ ] **Step 4: Correct one critical omission if needed**

If one critical requirement is missing, edit the new image once with only the relevant sentence:

```text
Keep the entire Balanced Luxury Commerce V2 image unchanged. Correct only this omission: [state the single missing requirement]. Preserve the full-page framing, four-column grid, all existing product imagery, palette, typography, Lumenora branding, toolbar, Hydration Edit, newsletter, and footer.
```

Expected: no unrelated redesign or loss of catalog structure.

- [ ] **Step 5: Save the accepted output non-destructively**

Copy the accepted generated PNG to:

```text
docs/mockups/lumenora-shop-all-clean-luxury-balanced-commerce-v2.png
```

Expected: V2 exists and V1 remains unchanged.

- [ ] **Step 6: Verify final files**

Run:

```powershell
Add-Type -AssemblyName System.Drawing
$v1 = Get-Item 'docs\mockups\lumenora-shop-all-concept-1-clean-luxury-catalog.png'
$v2 = Get-Item 'docs\mockups\lumenora-shop-all-clean-luxury-balanced-commerce-v2.png'
$image = [System.Drawing.Image]::FromFile($v2.FullName)
[pscustomobject]@{V1Bytes=$v1.Length;V2Bytes=$v2.Length;V2Width=$image.Width;V2Height=$image.Height}
$image.Dispose()
```

Expected:

- Both V1 and V2 exist with non-zero file sizes.
- V2 is a readable PNG at least 800px wide and 1800px tall.
- V1 and V2 have different hashes.

- [ ] **Step 7: Deliver the V2**

Render the V2 inline, link the absolute workspace path, summarize the improvements, and state that the built-in image-generation edit workflow was used.
