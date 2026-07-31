# Product Card Redesign Design Specification

## 1. Overview
The current product cards on the Shop All page lack luxury aesthetics and have unoptimized typography and layout. This project redesigns the product card (`partials/product-card.php`) to align with a high-end editorial and luxury e-commerce experience. The new design improves visual hierarchy, refines typography, and adds smooth micro-interactions.

## 2. Goals & Constraints
- **Visual Aesthetic**: Luxury, clean, well-spaced, with deep rich colors derived from the Home page (`--home-ink`, `--home-oxblood`, `--home-gold`).
- **Interactive Elements**: Include smooth hover animations for images, revealing action buttons (Wishlist & Quick View).
- **Add to Cart**: Direct "Add to Cart" button at the bottom of the card, featuring a solid black background that transitions to an oxblood red on hover.
- **Content Hierarchy**: Brand > Name > Category/Benefit > Rating > Size > Price.
- **Tags/Badges**: Redesigned badges for "BEST SELLER" and "NEW".

## 3. Architecture & Structure

The structural HTML will be modified inside `partials/product-card.php`. The styling will be managed in `css/editorial-commerce.css` or `css/home-editorial.css`.

### Component Structure
```html
<article class="ec-product-card">
  <div class="ec-product-card__media">
    <a href="product.php?id=...">
      <img src="..." alt="..." />
    </a>
    
    <div class="ec-product-card__badges">
      <span class="ec-badge">BEST SELLER</span>
    </div>
    
    <div class="ec-product-card__actions">
      <button class="ec-icon-btn wishlist-btn">...</button>
      <button class="ec-icon-btn quick-view-btn">...</button>
    </div>
  </div>
  
  <div class="ec-product-card__copy">
    <p class="ec-product-card__brand">BRAND NAME</p>
    <h3 class="ec-product-card__name">Product Name</h3>
    <p class="ec-product-card__category">Category or Benefit</p>
    
    <div class="ec-product-card__rating">
      <!-- Stars & Count -->
    </div>
    
    <div class="ec-product-card__details">
      <span class="ec-product-card__size">150 ML</span>
      <span class="ec-product-card__divider"></span>
      <span class="ec-product-card__price">$85.00</span>
    </div>
  </div>
  
  <button class="ec-product-card__add-to-cart">ADD TO CART</button>
</article>
```

## 4. UI/UX Details
- **Image aspect ratio**: `4/5` or `1/1` (maintaining consistency with layout bounds).
- **Typography**: 
  - Brand & Size: `Montserrat` uppercase, spaced (`letter-spacing: 0.25em`).
  - Name: `Cormorant Garamond` for elegant serif reading.
  - Price: `Montserrat` semi-bold.
- **Interactions**:
  - Image scale up (`1.04`) on hover over `.ec-product-card`.
  - Icon buttons (Wishlist/Quick view) opacity transition from `0` to `1` on hover over image.
  - Add to Cart button: `#171717` to `#7e2731` transition on hover.
- **Rating**: Stars will use the `--home-gold` (`#d4af37`) color.

## 5. Testing & Validation
- Ensure layout breaks smoothly across mobile and desktop breakpoints.
- Ensure the hover state works securely without layout shifts.
- Ensure all data binds correctly via PHP variables.
