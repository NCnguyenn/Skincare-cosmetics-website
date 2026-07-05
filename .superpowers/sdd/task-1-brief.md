### Task 1: Generate Summer Skin Event Still-life Asset

**Files:**
- Create/Overwrite: `images/Editorial/objects-of-light.png`

**Interfaces:**
- Produces: A premium still-life image at `images/Editorial/objects-of-light.png` referenced by `index.php` and verified by `scripts/test_homepage_editorial.php`.

- [ ] **Step 1: Generate the new editorial image**
  Use the image generation tool to produce a beautiful summer still life.
  *   **Prompt**: "An artistic editorial photograph of skincare products, high-end design. A minimal luxury dropper bottle, a mist spray bottle, and a moisturizer jar, placed on a rough travertine stone block. Soft, warm golden hour sunlight casting beautiful long shadows of tropical palm leaves on a beige plaster wall behind them. In the foreground, subtle water ripples reflecting the light, creating a sparkling summer feel. Pure aesthetics, premium, clean look, professional skincare advertisement, Kinfolk style, warm muted tones, no text, no logos."
  *   **Image Name**: `objects_of_light`

- [ ] **Step 2: Save and overwrite the existing image**
  Ensure the generated image is saved exactly to `d:\laragon\www\Lumenora\images\Editorial\objects-of-light.png` (using overwrite = true).

- [ ] **Step 3: Run the contract tests**
  Run: `php scripts/test_homepage_editorial.php`
  Expected: PASS (checks that `images/Editorial/objects-of-light.png` exists and is referenced correctly).
