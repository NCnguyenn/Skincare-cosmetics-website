# Homepage & Shared UI Redesign Specification (LUMENORA)

Date: 2026-07-30  
Status: Draft / Pending User Approval  
Target Page: `index.php` (Homepage) and shared UI components (`header.php`, `footer.php`, `partials/product-card.php`, CSS files)

---

## 1. Executive Summary & Goals

Redesign the homepage (`index.php`) and core shared UI components (`header.php`, `footer.php`, `partials/product-card.php`) to achieve a 1:1 visual match with the LUMENORA luxury editorial skincare mockup image.

### Key Quality Constraints
- **Zero Block Overlapping**: Every section block must maintain strict layout flow using clean CSS Grid / Flexbox without unwanted `position: absolute` overlap or z-index collisions.
- **Stable Dimensions**: Consistent vertical spacing (`padding: clamp(3rem, 5vw, 6rem) 0`, `gap: 2rem - 3rem`), fixed container max-widths (`max-width: 1400px`), and explicit image aspect-ratios with `object-fit: cover` to prevent Layout Shifts (CLS).
- **Preserve Functional Data Layer**: Maintain dynamic PHP database integration (`getProducts()`, `getBlogPosts()`, cart API, wishlist API).

---

## 2. Design System Tokens & Aesthetics

### Color Palette
- **Paper / Main Background**: `#F7F5F0` / `#FAF8F5` (Warm Cream / Alabaster)
- **Primary Ink / Text**: `#1A1A1A` / `#171717` (Deep Charcoal)
- **Accent Burgundy**: `#7A1F2E` / `#6B1D28` (Rich Editorial Red - used for badges, split promo banner, and newsletter section)
- **White / Contrast**: `#FFFFFF`
- **Muted Text & Borders**: `rgba(26, 26, 26, 0.6)` / `rgba(26, 26, 26, 0.12)`

### Typography
- **Headings & Serif Display**: `Cormorant Garamond` (Italics + Normal weight, sizes `1.8rem` to `3.5rem`)
- **Body & Subtitles & Kickers**: `Manrope` (Sans-serif, uppercase kickers with `letter-spacing: 0.15em` to `0.2em`, size `0.65rem` to `0.9rem`)

---

## 3. Section-by-Section Structural Specifications

### 3.1 Masthead / Header (`header.php`)
- **Top Bar / Logo**: Centered `LUMENORA` serif logo with wide letter spacing.
- **Right Action Icons**: Search icon, Wishlist with badge count `(0)`, Cart icon with badge count `(0)`, Profile icon.
- **Sub-navigation Bar**: Centered horizontal list: `SKIN`, `RITUALS`, `ABOUT`, `JOURNAL`.
- **Layout Control**: Sticky positioning with `#FAF8F5` background, zero overlap with hero banner.

### 3.2 Hero Banner Section (`index.php`)
- **Structure**: Full-width container with explicit aspect ratio (e.g. 16:8 or min-height 540px).
- **Image**: High-resolution skincare arrangement on stone background.
- **Text Overlay**: Left-aligned box containing kicker "THE CURATED EDIT", headline "Less routine.<br>More ritual.", subtitle text, and transparent light outline button "SHOP HOME".

### 3.3 Category Nav Ticker (`index.php`)
- **Structure**: Horizontal flex container below hero.
- **Links**: `ALL SKINCARE`, `SERUMS`, `MOISTURIZERS & NIGHT CREAMS`, `CLEANSERS`, `EYE & LIP CARE`, `SUNCARE`, `EXFOLIATORS`.
- **Right Link**: `EXPLORE ALL BEAUTY →`.

### 3.4 Four Shelves / Category Grid ("Four shelves. Many hours.")
- **Structure**: Section kicker "PHILOSOPHY & FORMULA", Title "Four shelves. Many hours.", Subtitle text.
- **Grid**: 4 equal columns (`grid-template-columns: repeat(4, 1fr)`).
- **Cards**: `AWAKEN`, `NURTURE`, `RESTORE`, `PROLONG`. Dark overlay on bottom with centered text label.

### 3.5 Morning Sequence Section
- **Structure**: 2-column split layout (`grid-template-columns: 1fr 1fr`, gap `3rem`).
- **Left Column**: High quality portrait photo of water reflections and glass skincare bottles.
- **Right Column**: Light beige box (`#FAF7F2`), kicker "A DAILY RITUAL", title "Morning Sequence", description text, 3 numbered product items with brand, title, type, and price, ending with `SHOP THE ROUTINE →` arrow link.

### 3.6 Compositions for the Skin
- **Structure**: Section header + split layout.
- **Left Side**: Large feature image of jar/bottle on stone (`aspect-ratio: 4/3`).
- **Right Side**: 2 product cards (`grid-template-columns: 1fr 1fr`) with burgundy "SPECIAL EDIT" badge, clean image box, product metadata, and full-width dark "ADD TO CART" button.

### 3.7 Burgundy Split Promo Banner ("Many houses. One considered edit.")
- **Structure**: 2-column split container (`grid-template-columns: 1fr 1fr`), full bleed.
- **Left Side**: Rich burgundy background (`#7A1F2E`), white text, kicker "STATEMENT FORMULAS", title "Many houses.<br>One considered edit.", description, button "DISCOVER →".
- **Right Side**: Macro photo of red/green botanical leaves (`object-fit: cover`, height 100%).

### 3.8 Take the Beauty Quiz Section
- **Structure**: 2-column split (`grid-template-columns: 1fr 1fr`, gap `4rem`).
- **Left**: Candle & dropper bottles image.
- **Right**: Kicker "PERSONALIZED RITUAL", title "Take the Beauty Quiz", subtitle paragraph, 3 bullet points, black button "START QUIZ".

### 3.9 CLEANSE. TREAT. PROTECT. Section
- **Structure**: Section header with right-aligned subtitle paragraph.
- **Grid**: 3 equal columns (`repeat(3, 1fr)`).
- **Items**: 1. Cleanse, 2. Treat, 3. Protect with images, kicker tags, titles, and arrow links.

### 3.10 Bestsellers Product Grid
- **Header**: Kicker "MOST LOVED", Title "BESTSELLERS", right link `VIEW ALL →`.
- **Grid**: 5 horizontal columns (`repeat(5, 1fr)`).
- **Product Card (`partials/product-card.php`)**: Burgundy "NEW" badge on top left, wishlist/quick-view icons top right, product image in soft grey/cream box, brand name, product title, price, and full-width dark button "ADD TO CART".

### 3.11 The Lumenora Journal
- **Header**: Kicker "EDITORIAL & ADVICE", Title "THE LUMENORA JOURNAL", subtitle, right link `VIEW ALL →`.
- **Grid**: 2/3 featured article on left + 1/3 stacked list (2 articles) on right.
- **Featured Article**: Large photo, category badge "BOTANICALS", bold serif title "The Power of Niacinamide: Fading Dark Spots and Beyond".

### 3.12 Burgundy Newsletter Banner
- **Structure**: Full-width container with `#7A1F2E` background.
- **Grid**: 3 columns (Left text "A quieter approach to beauty." + Center Email input form + Right portrait image of model).

### 3.13 Footer (`footer.php`)
- **Background**: `#1A1A1A` (Dark Charcoal).
- **Content**: LUMENORA logo, 4 navigation columns (`SHOP`, `ABOUT`, `HELP`, `LEGAL`), centered social media icons at bottom, copyright bar.

---

## 4. Layout Stability & Overlap Prevention

To satisfy the user requirement: *"Chỉnh cho các block không che nhau kích thước ổn định"*:
1. **Vertical Margin & Flow**: Every section will use standard block display (`display: block` or `display: grid`) with explicit vertical padding `padding: 4rem 0`.
2. **No Negative Margins**: Remove any negative margins or overlapping absolute containers between sections.
3. **Aspect Ratios & Images**: All image containers will have fixed `aspect-ratio` (e.g. `16 / 9`, `4 / 3`, `1 / 1`, `3 / 4`) and `img { width: 100%; height: 100%; object-fit: cover; }` to eliminate layout jumping.
4. **Grid Columns Breakdown**:
   - Desktop (`>= 1200px`): Exact column layouts as defined above (e.g. 5-col for product grid, 4-col for shelves).
   - Tablet (`768px - 1199px`): 2-col or 3-col adaptive layout with touch-friendly spacing.
   - Mobile (`< 768px`): 1-col or 2-col stacked layout with consistent gap spacing (`gap: 1.5rem`).

---

## 5. Verification Plan

### Manual Layout Inspection
- Check every section from top to bottom on Desktop, Tablet, and Mobile screen widths.
- Ensure no element overlaps another element vertically or horizontally.
- Verify text contrast, font serif rendering, button hover states, and badge positioning.

### Functional Verification
- Test "ADD TO CART" buttons on product cards.
- Test category ticker links.
- Test Newsletter form submission.
- Test Quiz button redirection (`quiz.php`).
