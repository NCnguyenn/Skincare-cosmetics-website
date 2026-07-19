### Task 2: Clean Up CSS Overrides for Header and Footer

**Files:**
- Modify: `css/home-editorial.css`
- Modify: `css/editorial-commerce.css`

**Interfaces:**
- Consumes: Unified header layout from Task 1.
- Produces: Identical background, typography, and hover states for header and footer on index.php and other pages.

- [ ] **Step 1: Clean up home-editorial.css header and footer overrides**
  Remove or comment out the header overrides in `css/home-editorial.css` (lines 12-56 and lines 1816-1830) and the footer overrides (lines 2564-2617).

- [ ] **Step 2: Clean up editorial-commerce.css header overrides**
  Remove or comment out the `.editorial-commerce-page .site-header` override in `css/editorial-commerce.css` (lines 13-18).

- [ ] **Step 3: Verify style compilation and application**
  Open the Home and Shop pages and confirm that the header styles now use the transparent-to-scrolled background and the footer uses the default luxury dark theme from `css/custom.css`.

- [ ] **Step 4: Commit changes**
  Run: `git commit -am "style: clean up page-specific header and footer overrides in CSS"`
