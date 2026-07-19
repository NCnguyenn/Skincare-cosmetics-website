### Task 1: Revert header.php to Uniform Layout

**Files:**
- Modify: `header.php`

**Interfaces:**
- Consumes: The original two-row header design from Git HEAD.
- Produces: A single uniform header structure included across all pages.

- [ ] **Step 1: Revert the left navigation column**
  Revert the conditional block in `header.php` (lines 97-111) to always render the Desktop Language Selector:
  ```html
  <div class="desktop-lang-selector d-none d-lg-flex align-items-center gap-2">
    <img src="https://flagcdn.com/w20/vn.png" alt="Vietnam Flag" width="20" height="15" class="rounded-1" style="object-fit: cover;">
    <span class="text-charcoal-70 fw-medium" style="font-size: 13px;">Vietnam | English</span>
  </div>
  ```

- [ ] **Step 2: Revert the center column scrolled navigation**
  Remove the `if ($current_page !== 'index.php')` condition surrounding the secondary scrolled nav (lines 119-126) so it always renders on scroll for all pages.

- [ ] **Step 3: Revert the right actions column**
  Remove page conditions for wishlist, cart icon, and profile:
  - Always render the wishlist icon link.
  - Always use `<i class="fa-solid fa-bag-shopping fs-4"></i>` for the shopping bag.
  - Always render the logged-in user avatar (`navAvatarUrl`), or fallback to the login icon (`fa-regular fa-user`).

- [ ] **Step 4: Revert bottom navigation links row**
  Restore the `.site-nav-row` container with Home, Shop All, Quiz, and Blog links to display unconditionally (lines 144-152).

- [ ] **Step 5: Revert mobile menu markup**
  Revert the mobile menu HTML markup to the original absolute dropdown layout (lines 154-184) instead of the sidebar panel.

- [ ] **Step 6: Commit changes**
  Run: `git commit -am "feat(header): revert header.php to original uniform design"`

---

