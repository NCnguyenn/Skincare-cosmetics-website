# Summer Skin Event Redesign Spec

Date: 2026-07-05
Status: Proposed (Option 1 selected)

## Goal

Redesign the "Summer Skin Event" block on the Lumenora homepage to transition from a generic, basic discount display to a professional, high-end skincare magazine spread (Quiet Art Magazine style). The design will emphasize clean aesthetics, high-end editorial photography, and refined typographic hierarchy instead of heavy visual sales tags.

## Proposed Design Changes

### 1. Main Editorial Imagery
*   **Asset:** Replace `images/Editorial/objects-of-light.png` with a newly generated, high-aesthetic summer still life.
*   **Visual Direction:** An artistic arrangement of luxury cosmetic bottles (a serum dropper, a mist spray, and a moisturizing cream jar) on a travertine stone block, under soft warm summer sunbeams casting delicate tropical palm leaf shadows on a neutral beige plaster background. Clean water ripples in the foreground. No text or third-party brands.
*   **Artistic Overlay (HTML/CSS):**
    *   Introduce an elegant overlay block on the left image container.
    *   Add an absolute-positioned label with a thin border or minimal text layout:
        ```html
        <div class="qam-still-life-overlay">
          <span>The Summer Edit</span>
          <strong>Selected Essentials Up to 20% Off</strong>
        </div>
        ```
    *   Style this overlay using the display serif font (`Cormorant Garamond`) with generous letter spacing, transparent or semi-transparent background, and fine margins.

### 2. Product Sale Badges (Editorial Tags)
*   **Current State:** A rectangular "SAVE 18%" badge is overlaid directly on top of the product images.
*   **New State:** Clean the product photos by removing the overlay. Place a delicate typographic label next to the category label (e.g., `01 / Summer SPF • 18% OFF`).
*   **Styling:**
    *   Color: Muted terracotta clay (`--qam-clay`).
    *   Typography: Small, bold, letter-spaced, uppercase sans-serif.
    *   Separation: Divided by a elegant bullet point (`•`) or dash (`—`).

### 3. Price and Typography Hierarchy
*   **Current State:** Standard price presentation (`$3.94 $4.80`) with simple bold/strike styling.
*   **New State:**
    *   Highlight the sale price using the brand terracotta color (`--qam-clay`).
    *   Make the discounted price slightly larger/bolder to emphasize the event value without looking loud.
    *   Display the original crossed-out price (`<del>`) in a smaller, lighter font size.

### 4. Interactive Refinements
*   **Transitions:** Add a smooth transform and opacity shift to the editorial overlay on hover.
*   **Hover States:** When a user hovers over a product card, the image scales up slightly (reusing/refining existing transition), and the sale tag has a soft color shift to draw interaction.

## Verification Plan

### Automated Tests
*   Run the editorial PHP test script:
    `php scripts/test_homepage_editorial.php`
    *(Verify it continues to pass and doesn't fail due to missing files or broken selectors)*

### Manual Verification
*   Confirm visual layout, alignment, and responsiveness on desktop and mobile screens.
*   Verify that the "Add to Cart" and "Add to Wishlist" interactions still function correctly.
