# Lumenora Homepage Redesign Specification

- **Date**: 2026-07-07
- **Project**: Lumenora Homepage Visual & UX Redesign
- **Status**: Proposed (Pending Review)

This document specifies the design changes to transform the Lumenora homepage into an artistic, magazine-inspired interface that remains a highly functional skincare store.

---

## 1. Objectives

- **Visual Unification**: Standardize all product card listings across the homepage into a single, compact, identical card size (`.qam-unified-card`).
- **Luxurious Wishlist Placement**: Reposition the wishlist heart icon to the top-right corner of the product images with a glassmorphism backdrop so it remains clear without blocking product visuals.
- **Minimalist Add to Cart**: Place a solid black, full-width "ADD TO CART" button at the bottom of the card.
- **Responsive Sticky Header**: Smoothly collapse the two-row header into a single, ultra-thin (64px) glassmorphism strip on scroll, dynamically sliding the logo to the left and fading navigation links into the center.
- **Best Seller Conveyor**: Redesign the Best Seller section to put editorial text on top and a touch-draggable, auto-scrolling conveyor belt of bestseller cards below.
- **Section Contrast & Color Blocking**: Establish alternating section background colors (ivory, paper, clay-sand, dark-charcoal) to create an editorial rhythm, and boost the contrast of text elements (Why Choose, Reviews, Footer).
- **Desktop & Mobile Spacing Harmony**: Eliminate empty gaps and ensure spacing is balanced across all viewport sizes.

---

## 2. Component Specifications

### 2.1 Unified Product Card (`.qam-unified-card`)

To maintain clean grid alignments, all homepage product displays ("Summer Edit", "Best Sellers", "Lumenora Products") will use a standardized card structure.

#### HTML Structure
```html
<article class="qam-unified-card">
  <div class="qam-card-media">
    <a href="product.php?id=[id]" class="qam-card-image-link">
      <img src="[image_url]" alt="[name]" loading="lazy" />
    </a>
    <!-- Optional Badge -->
    <span class="qam-card-badge">SALE</span>
    <!-- Wishlist Button -->
    <button
      data-action="toggle-wish"
      data-wishlist-id="[id]"
      data-id="[id]"
      data-name="[name]"
      data-price="[price]"
      data-image="[image_url]"
      class="qam-card-wish-btn"
      aria-label="Add to wishlist"
    >
      <i class="fa-regular fa-heart"></i>
    </button>
  </div>
  <div class="qam-card-info">
    <span class="qam-card-category">[type] / [skinType]</span>
    <h3 class="qam-card-title">
      <a href="product.php?id=[id]">[name]</a>
    </h3>
    <div class="qam-card-price">
      <strong>$[discounted_price]</strong>
      <del>$[original_price]</del> <!-- Rendered conditionally -->
    </div>
  </div>
  <button
    data-action="add-cart"
    data-id="[id]"
    data-name="[name]"
    data-price="[price]"
    data-image="[image_url]"
    class="qam-card-add-btn"
    type="button"
  >
    ADD TO CART
  </button>
</article>
```

#### Visual Styling (CSS)
- **Dimensions**: Card width restricted to a maximum of `280px` on desktop.
- **Image Frame**: Fixed aspect ratio of `4:5` (`aspect-ratio: 4 / 5`), with `overflow: hidden` and `object-fit: cover`. Hovering zooms the image by `scale(1.03)` over `700ms`.
- **Wishlist Button**:
  - Circle container: `width: 36px; height: 36px`, border-radius `50%`.
  - Position: `position: absolute; top: 12px; right: 12px; z-index: 5;`.
  - Backdrop: `background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(4px); border: 1px solid rgba(23, 20, 17, 0.08);`.
  - Active State: Red filled heart (`fa-solid fa-heart text-secondary-custom`) when in wishlist.
- **Add to Cart Button**:
  - Placement: Absolute bottom of the card, full-width.
  - Colors: Background `#171411` (black), text `#ffffff` (white).
  - Typography: `font-size: 11px`, `font-weight: 700`, `letter-spacing: 0.15em`, uppercase.
  - Hover: Background transitions smoothly to `--qam-clay` (`#9f6759`).

---

### 2.2 Collapsible Sticky Header

On scroll, the site header transitions into a single-row navigation bar to minimize vertical clutter while keeping utility triggers visible.

#### Behaviors & Layout States
1. **Unscrolled State (At Page Top)**:
   - Row 1: Left language selector, Center large logo (`font-size: 2.6rem`), Right utility icons (Search, Wishlist, Cart, Profile).
   - Row 2: Desktop navigation links centered.
   - Background: Transparent.
2. **Scrolled State (`.header-scrolled` active)**:
   - Row 1: Left logo (shrunk to `1.8rem`), Center desktop navigation links (Home, Shop All, Quiz, Blog), Right utility icons.
   - Row 2: Completely collapsed (`height: 0; opacity: 0; overflow: hidden; margin: 0;`).
   - Background: `background: rgba(253, 251, 247, 0.9) !important; backdrop-filter: blur(20px); box-shadow: 0 1px 0 rgba(28, 26, 23, 0.06);`.
   - Height: Header container padding shrinks, restricting overall height to `64px`.

---

### 2.3 Best Seller Conveyor Belt

Replaces the static two-column layout with a top-introduction / bottom-conveyor layout.

#### Mechanics & Structure
- **Headline & Paragraph (Top)**: Placed full-width at the top of the section.
- **Conveyor Belt (Bottom)**:
  - Wrapper `.qam-best-conveyor` with horizontal overflow hidden.
  - Inner track `.qam-best-track` displaying a duplicated list of best seller cards (using `array_merge` in PHP) to create a seamless infinite loop.
  - CSS Animation: `conveyor-scroll 45s linear infinite` translating the track from `0%` to `-50%`.
  - Hover/Touch Interactions: Pauses the scroll animation (`play-state: paused`) on hover or touch interactions. Leverages mouse-draggable and touch-swipeable scroll offsets via `js/main.js` (`initEditorialConveyor`).

---

## 3. Section Styling & Readability Fixes

### 3.1 Color Blocking (Alternating Backgrounds)
- **Hero**: `--qam-ivory` (`#fbf7ef`).
- **Why Choose**: `--qam-why-bg` (`linear-gradient(180deg, #f5f0e8, #ede7dd)`).
- **Summer Edit (Sale)**: `--qam-paper` (`#fffdf8`).
- **Best Seller**: `--qam-best-bg` (`#efe5d5`).
- **Lumenora Products**: `--qam-paper` (`#fffdf8`).
- **Ritual Edit**: `#201d19` (Dark).
- **Customer Reviews**: `#f9f2e7`.
- **Newsletter**: `#fbf7ef`.
- **Footer**: `#171411`.

### 3.2 Why Choose Lumenora
- **Copy Text**: Color updated to `rgba(23, 20, 17, 0.85)` for higher contrast.
- **01-04 Blocks**:
  - Base border: `1px solid rgba(23, 20, 17, 0.08)`.
  - Hover: Transitions background and top border using brand tones:
    - 01: Top border `--qam-sage` (`#7b856d`), background `rgba(123, 133, 109, 0.06)`.
    - 02: Top border `--qam-clay` (`#9f6759`), background `rgba(159, 103, 89, 0.06)`.
    - 03: Top border `--qam-gold` (`#b79a63`), background `rgba(183, 154, 99, 0.06)`.
    - 04: Top border `--qam-clay` (`#9f6759`), background `rgba(159, 103, 89, 0.06)`.
  - Numbers: Enlarged, using serif Cormorant Garamond, colored in solid `--qam-clay` or `--qam-gold`.

### 3.3 Customer Reviews
- **Pull-Quote Format**:
  - Quote font: `Cormorant Garamond` italic, size `1.45rem`, color `#171411`.
  - Decor: A giant decorative quotation mark background character `“` (`color: var(--qam-clay); opacity: 0.08;`).
  - Initials Avatars: Circle avatar badge `36px` with initials (e.g., `M`, `A`, `L`) aligned beside customer details.
  - Dividers: Subtle vertical dividing borders between columns, collapsing on mobile screens.

### 3.4 Footer
- **Link Contrast**: Increased link and text colors to `rgba(250, 247, 242, 0.85)` on dark background.
- **Brand Logo**: Styled in pure white, size increased slightly to `1.8rem`.
- **Hover States**: Links turn white (`#ffffff`) with a delicate underline. Social icons fade to `--qam-clay` and remove physical boundary circles.

---

## 4. Layout & Spacing Harmonization

- **Responsive Spacing**: Section paddings are standardized. Horizontal desktop alignment uses `max(1.5rem, calc((100% - 1320px) / 2))` to prevent off-center stretching on large screens.
- **Mobile Spacing**: Section vertical paddings reduced from `5.5rem` to `3rem` on screens smaller than `768px` to ensure the layout remains tight and readable.
- **Mobile Grids**: Grid columns set to collapse to 1 or 2 columns on small screens.

---

## 5. Verification Plan

### 5.1 Manual Inspections
- **Visual Checks**: Ensure all product cards on the homepage are perfectly aligned, identical in size, and display wishlist/add to cart properly.
- **Scroll Test**: Verify header transitions smoothly from two-row layout to compact one-row sticky bar at scroll offset > 80px.
- **Conveyor Test**: Drag/swipe best seller track and hover to see auto-scroll pauses. Verify seamless wrapping at boundary limits.
- **Contrast Check**: Audit legibility of Why Choose Lumenora, Reviews, and Footer blocks under light default conditions.
- **Mobile Audit**: Verify zero horizontal overflows, properly scaling grid structures, and condensed paddings.

### 5.2 Code Diagnostics
- Ensure there are no JavaScript console exceptions.
- Verify page markup validates successfully.
