# Design Spec — Lumenora Premium Header, Bottom Sections Redesign & Theme Removal

**Topic:** Header & Footer Redesign, Customer Reviews & Newsletter Polish, and Light/Dark Mode Removal
**Date:** 2026-07-07
**Aesthetic:** Quiet Luxury Editorial Skincare Magazine (Kinfolk/Vogue style)

---

## 1. Objectives

1. **Editorial Masthead**: Elevate the branding by enlarging the brand mark, applying generous letter-spacing, and centering it as a focal point.
2. **Simplified Navigation**: Retain the consolidated menu links centered directly below the brand mark.
3. **Theme Removal**: Completely strip out the light/dark mode switcher UI, state management, and all dark-theme CSS overrides.
4. **Artistic Bottom Blocks**:
   - **Customer Reviews**: Redesign into a classic paper-print layout using serif italic pull-quotes, enormous translucent quote marks, and clean vertical hairline dividers.
   - **Lumenora Letter (Newsletter)**: Re-layout as an asymmetric two-column grid. Replace the boxy subscribe button with a minimalist, high-end "SUBSCRIBE →" text link/button.
   - **Footer**: Elevate text contrast on the dark background for high readability, enlarge the logo font-size, and simplify the social media links into clean, borderless icons.

---

## 2. Proposed Changes

### Component 1: [header.php](file:///d:/laragon/www/Lumenora/header.php)
- **UI Modifications**:
  - Remove the `<button id="themeToggle">` element completely from the header actions column.
  - Confirm the layout grid places the logo center-stage, flanked by the language selector on the left and utility actions on the right.

### Component 2: [index.php](file:///d:/laragon/www/Lumenora/index.php)
- **Customer Reviews (around lines 614-638)**:
  - Add a decorative `.qam-quote-mark` wrapper for the quotes.
  - Update initials avatar markup to use a styled wrapper.
- **The Lumenora Letter (around lines 640-656)**:
  - Ensure the form button uses a text arrow format (`Subscribe →`) and update classes.

### Component 3: [main.js](file:///d:/laragon/www/Lumenora/js/main.js)
- **State Management Cleanups**:
  - Delete theme initialization from `initApp()`.
  - Remove theme toggle click event listener.
  - Delete `updateThemeIcon()` helper function.

### Component 4: [custom.css](file:///d:/laragon/www/Lumenora/css/custom.css)
- **Logo Typography**:
  - Set `.brand-mark` font-family to `var(--font-display)` (`Cormorant Garamond`).
  - Increase font-size to `2.6rem` (desktop) and `2rem` (mobile/tablet).
  - Increase `letter-spacing` to `0.3em` with uppercase transformation.
- **Theme Overrides Cleanups**:
  - Delete all selector blocks prefixed with `[data-theme="dark"]`.
- **Customer Reviews**:
  - Change quotes to `font-style: italic`.
  - Position an enormous, absolute-positioned quote mark `“` in a soft clay color (`rgba(159, 103, 89, 0.08)`) behind the text.
  - Replace card borders with a simple right-border hairline (`1px solid var(--qam-rule)`) acting as a vertical column divider. Remove border on the last card.
- **Lumenora Letter (Newsletter)**:
  - Use a grid for the layout (`grid-template-columns: 1.2fr 0.8fr` on desktop).
  - style input fields with a simple thin bottom border, and make the button a borderless link style with letter spacing.
- **Footer**:
  - Increase link and text colors to `rgba(250, 247, 242, 0.82)`.
  - On hover, make links illuminate to `#ffffff`.
  - Enlarge the footer `LUMENORA` logo and adjust spacing.
  - Style social icons without borders; apply smooth transition color changes on hover.

---

## 3. Verification Plan

### Manual Verification
- Verify the logo is centered, larger, and matches the typography style on desktop/mobile viewports.
- Confirm the theme toggle moon/sun icon is gone.
- Verify search, wishlist count, cart count, and profile links still function exactly as before.
- Inspect the console to ensure no errors are thrown.
- Confirm that the Customer Reviews, Newsletter, and Footer look premium, highly readable, and have an editorial layout.
