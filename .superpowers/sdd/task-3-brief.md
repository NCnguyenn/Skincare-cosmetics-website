### Task 3: Redesign CSS Styles for Summer Skin Event

**Files:**
- Modify: `css/custom.css` (around lines 2748-2826 and 2896-2915)

**Interfaces:**
- Consumes: Revised classes in `index.php`.
- Produces: Highly aesthetic layout styling for overlays, refined badges, and responsive adjustments.

- [ ] **Step 1: Style the image overlay**
  Define styles for `.qam-still-life-wrapper`, `.qam-still-life-overlay`, `.qam-overlay-kicker`, `.qam-overlay-title`, and `.qam-overlay-sub`.
  ```css
  .qam-still-life-wrapper {
    position: relative;
    overflow: hidden;
    border-radius: 4px;
  }
  
  .qam-still-life-overlay {
    position: absolute;
    bottom: 2rem;
    left: 2rem;
    right: 2rem;
    z-index: 10;
    padding: 2rem;
    background: rgba(251, 247, 239, 0.9);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(23, 20, 17, 0.08);
    border-radius: 2px;
    opacity: 0.95;
    transform: translateY(0);
    transition: opacity var(--dur-slow) var(--ease-spring), transform var(--dur-slow) var(--ease-spring);
  }
  
  .qam-still-life-wrapper:hover .qam-still-life-overlay {
    background: rgba(251, 247, 239, 0.96);
  }
  
  .qam-overlay-kicker {
    display: block;
    font-family: var(--font-body);
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--qam-muted);
    margin-bottom: 0.5rem;
  }
  
  .qam-overlay-title {
    margin: 0;
    font-family: var(--font-display);
    font-size: 2.2rem;
    font-weight: 400;
    line-height: 1.1;
    color: var(--qam-ink);
  }
  
  .qam-overlay-sub {
    margin: 0.5rem 0 0;
    font-family: var(--font-display);
    font-size: 1.25rem;
    font-style: italic;
    color: var(--qam-clay);
  }
  ```

- [ ] **Step 2: Style the refined sale badges**
  Replace or clean up old `.qam-sale-image span` style and add:
  ```css
  .qam-sale-badge {
    color: var(--qam-clay) !important;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    margin-left: 0.5rem;
  }
  ```

- [ ] **Step 3: Enhance the sale prices**
  Highlight the sale price using the brand terracotta color.
  ```css
  .qam-sale-price strong {
    color: var(--qam-clay);
    font-size: 1.15rem;
    font-weight: 700;
  }
  
  .qam-sale-price del {
    color: var(--qam-muted);
    font-size: 0.85rem;
    margin-left: 0.2rem;
  }
  ```

- [ ] **Step 4: Verify test passes**
  Run: `php scripts/test_homepage_editorial.php`
  Expected: PASS

- [ ] **Step 5: Visual Check and refinement**
  Confirm formatting remains pristine and fully responsive.
