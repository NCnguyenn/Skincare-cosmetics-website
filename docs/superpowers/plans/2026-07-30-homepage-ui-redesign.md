# Homepage & Shared UI Redesign Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Redesign LUMENORA homepage (`index.php`), header (`header.php`), footer (`footer.php`), product card (`partials/product-card.php`), and custom CSS files to mirror the luxury editorial skincare mockup image 1:1 with zero block overlap and stable element dimensions.

**Architecture:** Refine HTML markup structure in core PHP files (`header.php`, `index.php`, `footer.php`, `partials/product-card.php`) and add dedicated CSS styling rules in `css/home-editorial.css` and `css/editorial-commerce.css`. Utilize CSS Grid/Flexbox layout flows, explicit image aspect-ratios, and standardized section padding to prevent block overlap and layout shifts.

**Tech Stack:** PHP, HTML5, Vanilla CSS, FontAwesome 6, Google Fonts (Cormorant Garamond & Manrope).

## Global Constraints
- Every section block must use standard block flow without negative margins or absolute position collisions.
- Preserve dynamic database integration (`getProducts()`, `getBlogPosts()`, cart API, wishlist API).
- Colors: Main Background `#F7F5F0`, Text `#1A1A1A`, Accent Burgundy `#7A1F2E`.

---

### Task 1: Header & Masthead UI Refinement

**Files:**
- Modify: `header.php:78-150`
- Modify: `css/editorial-commerce.css`

**Interfaces:**
- Consumes: PHP session variables, cart/wishlist counters
- Produces: Centered `LUMENORA` logo top header with right utility icons (Search, Wishlist, Cart, Profile) and bottom sub-nav (`SKIN`, `RITUALS`, `ABOUT`, `JOURNAL`)

- [ ] **Step 1: Inspect header layout structure in `header.php`**
- [ ] **Step 2: Update top masthead layout in `header.php` to match centered logo & 4 right-aligned icons**
- [ ] **Step 3: Update sub-nav category links in `header.php` to display centered `SKIN`, `RITUALS`, `ABOUT`, `JOURNAL`**
- [ ] **Step 4: Update CSS rules in `css/editorial-commerce.css` for sticky header with `#FAF8F5` background**
- [ ] **Step 5: Verify header layout responsiveness and commit**

```bash
git add header.php css/editorial-commerce.css
git commit -m "style(header): align masthead and sub-navigation with editorial mockup"
```

---

### Task 2: Hero Section & Category Nav Bar

**Files:**
- Modify: `index.php:73-132`
- Modify: `css/home-editorial.css`

**Interfaces:**
- Consumes: Category slug links from PHP
- Produces: Hero section overlay styling and horizontal category navigation ticker

- [ ] **Step 1: Update Hero section markup in `index.php` with kicker, headline "Less routine. More ritual.", subtitle, and button "SHOP HOME"**
- [ ] **Step 2: Add Category Navigation Bar markup in `index.php` (`ALL SKINCARE`, `SERUMS`, `MOISTURIZERS & NIGHT CREAMS`, `CLEANSERS`, `EYE & LIP CARE`, `SUNCARE`, `EXFOLIATORS` + `EXPLORE ALL BEAUTY →`)**
- [ ] **Step 3: Add CSS rules in `css/home-editorial.css` for `.ec-home-hero` and category ticker bar with exact aspect ratios**
- [ ] **Step 4: Verify zero overlap between Hero banner and Category Nav bar**
- [ ] **Step 5: Commit changes**

```bash
git add index.php css/home-editorial.css
git commit -m "style(hero): update hero overlay typography and add category ticker nav"
```

---

### Task 3: Four Shelves & Morning Sequence Sections

**Files:**
- Modify: `index.php:95-160`
- Modify: `css/home-editorial.css`

**Interfaces:**
- Consumes: `$skinGoals` and `$sequenceProducts` PHP arrays
- Produces: 4 horizontal category cards (`AWAKEN`, `NURTURE`, `RESTORE`, `PROLONG`) and 2-column Morning Sequence section

- [ ] **Step 1: Update `$skinGoals` data in `index.php` to match the 4 shelf titles (`AWAKEN`, `NURTURE`, `RESTORE`, `PROLONG`)**
- [ ] **Step 2: Update Morning Sequence section markup in `index.php` to display numbered product items with price and "SHOP THE ROUTINE →" arrow link**
- [ ] **Step 3: Style the 4 shelf cards in `css/home-editorial.css` with 4-column grid and dark bottom text overlays**
- [ ] **Step 4: Style Morning Sequence split section with fixed `aspect-ratio` on left photo and light beige background (`#FAF7F2`) on right copy block**
- [ ] **Step 5: Commit changes**

```bash
git add index.php css/home-editorial.css
git commit -m "feat(homepage): add Four Shelves cards and format Morning Sequence section"
```

---

### Task 4: Compositions, Burgundy Split Banner & Quiz Section

**Files:**
- Modify: `index.php:161-207`
- Modify: `css/home-editorial.css`

**Interfaces:**
- Consumes: `$compositionProducts` array and Quiz redirection link
- Produces: Compositions section with large feature image + 2 product cards, split Burgundy banner (`#7A1F2E`), and Beauty Quiz block

- [ ] **Step 1: Refine Compositions for the Skin grid markup in `index.php`**
- [ ] **Step 2: Refine Burgundy split promo banner in `index.php` ("Many houses. One considered edit." + macro foliage photo)**
- [ ] **Step 3: Refine Take the Beauty Quiz section markup in `index.php`**
- [ ] **Step 4: Update CSS rules in `css/home-editorial.css` for Burgundy background (`#7A1F2E`), button hover states, and 2-column split grids**
- [ ] **Step 5: Verify no layout overflow or overlap between sections**
- [ ] **Step 6: Commit changes**

```bash
git add index.php css/home-editorial.css
git commit -m "style(homepage): format Compositions grid, Burgundy split promo banner, and Quiz section"
```

---

### Task 5: Cleanse-Treat-Protect & 5-Column Bestsellers Grid

**Files:**
- Modify: `index.php:208-243`
- Modify: `partials/product-card.php`
- Modify: `css/home-editorial.css`

**Interfaces:**
- Consumes: `$newEditProducts` PHP array and product card partial
- Produces: 3-column Cleanse-Treat-Protect section and 5-column Bestsellers product grid with burgundy "NEW" badges and full-width "ADD TO CART" buttons

- [ ] **Step 1: Update Cleanse. Treat. Protect. grid markup in `index.php`**
- [ ] **Step 2: Update `partials/product-card.php` to render burgundy "NEW" badge, wishlist icon top-right, and full-width dark "ADD TO CART" button**
- [ ] **Step 3: Update `css/home-editorial.css` to enforce 5-column grid (`repeat(5, 1fr)`) for Bestsellers on desktop**
- [ ] **Step 4: Verify card hover interactions and button alignment**
- [ ] **Step 5: Commit changes**

```bash
git add index.php partials/product-card.php css/home-editorial.css
git commit -m "feat(bestsellers): build 5-column product grid and update product card badges"
```

---

### Task 6: Lumenora Journal, Burgundy Newsletter & Footer UI

**Files:**
- Modify: `index.php:244-297`
- Modify: `footer.php`
- Modify: `css/home-editorial.css`

**Interfaces:**
- Consumes: `$journalPosts` array, newsletter form action, footer menu links
- Produces: 2/3 + 1/3 Journal layout, 3-column Burgundy Newsletter container with model portrait, and dark footer (`#1A1A1A`)

- [ ] **Step 1: Refine The Lumenora Journal grid markup in `index.php` (left 2/3 featured article, right 1/3 stacked list)**
- [ ] **Step 2: Refine Burgundy Newsletter section markup in `index.php` to include model portrait image on right side**
- [ ] **Step 3: Refine Footer markup in `footer.php` to match dark theme (`#1A1A1A`), centered social icons, and column links**
- [ ] **Step 4: Update CSS rules in `css/home-editorial.css` for Newsletter model portrait alignment and footer typography**
- [ ] **Step 5: Perform full page inspection across Desktop, Tablet, Mobile breakpoints**
- [ ] **Step 6: Commit final changes**

```bash
git add index.php footer.php css/home-editorial.css
git commit -m "style(footer): finish Journal grid, Burgundy newsletter banner, and dark footer"
```
