# Home Editorial Block Scale Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Make the Home page's brand-story, beauty-quiz, and ritual blocks feel spacious and visually balanced on desktop.

**Architecture:** Add one final desktop-only CSS authority block to the existing Home stylesheet. It will override the legacy compact density lock with fluid, capped block heights and a taller ritual image ratio; mobile rules remain untouched.

**Tech Stack:** PHP templates, CSS Grid, CSS `clamp()` and media queries.

## Global Constraints

- Modify only `css/home-editorial.css`; no markup or JavaScript changes.
- Apply the larger dimensions only at viewport widths of 992px and above.
- Preserve the existing single-column mobile layout and all image sources.

---

### Task 1: Scale desktop editorial blocks

**Files:**
- Modify: `css/home-editorial.css` (append after the final desktop density authority)
- Test: PowerShell inspection of the final selector declarations

**Interfaces:**
- Consumes: Existing `.editorial-commerce-home .ec-home-*` markup in `index.php`.
- Produces: Final desktop CSS values that override the earlier compact height and aspect-ratio rules.

- [ ] **Step 1: Write the failing validation command**

Run:

```powershell
$css = Get-Content -Raw 'css/home-editorial.css'
if ($css -match 'height: clamp\(420px, 31vw, 480px\)' -and $css -match 'aspect-ratio: 3 / 2') { exit 0 }; exit 1
```

Expected: exits with code `1` before the CSS authority block exists.

- [ ] **Step 2: Run the validation and verify it fails**

Run the command from Step 1.

Expected: exits with code `1`.

- [ ] **Step 3: Add the final desktop CSS authority block**

Append this block to `css/home-editorial.css`:

```css
@media (min-width: 992px) {
  .editorial-commerce-home .ec-home .ec-home-brand-story,
  .editorial-commerce-home .ec-home .ec-home-brand-story__media,
  .editorial-commerce-home .ec-home .ec-home-quiz-panel,
  .editorial-commerce-home .ec-home .ec-home-quiz-panel__media,
  .editorial-commerce-home .ec-home .ec-home-quiz-panel__copy {
    height: clamp(420px, 31vw, 480px) !important;
    min-height: clamp(420px, 31vw, 480px) !important;
  }

  .editorial-commerce-home .ec-home .ec-home-ritual {
    padding-block: clamp(36px, 4vw, 58px) !important;
  }

  .editorial-commerce-home .ec-home .ec-home-ritual__grid {
    gap: clamp(16px, 1.5vw, 26px) !important;
    margin-top: clamp(16px, 1.6vw, 26px) !important;
  }

  .editorial-commerce-home .ec-home .ec-home-ritual__tile img {
    aspect-ratio: 3 / 2 !important;
  }
}
```

- [ ] **Step 4: Run the validation and verify it passes**

Run:

```powershell
$css = Get-Content -Raw 'css/home-editorial.css'
if ($css -match 'height: clamp\(420px, 31vw, 480px\)' -and $css -match 'aspect-ratio: 3 / 2') { exit 0 }; exit 1
```

Expected: exits with code `0`.

- [ ] **Step 5: Verify page syntax and final cascade**

Run:

```powershell
php -l index.php
Select-String -Path 'css/home-editorial.css' -Pattern 'Editorial block scale authority|height: clamp\(420px, 31vw, 480px\)|aspect-ratio: 3 / 2'
```

Expected: PHP reports `No syntax errors detected`; the three final declarations are found after the older `250px`, `286px`, and `2 / 1` compact rules.

- [ ] **Step 6: Commit**

```powershell
git add css/home-editorial.css docs/superpowers/plans/2026-07-30-home-editorial-block-scale.md
git commit -m "style(home): enlarge editorial feature blocks"
```
