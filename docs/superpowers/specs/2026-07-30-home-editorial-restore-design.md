# Home editorial restore design

## Goal

Restore the previously approved Home implementation from `stash@{0}`. The restored experience places the Brand rail directly after the Hero, uses a continuous accessible brand marquee, and restores the responsive Compositions layout that prevents overlapping product cards and text.

## Scope

Restore only these files from `stash@{0}`:

- `index.php`
- `css/home-editorial.css`
- `scripts/check_home_container_alignment.js`
- `scripts/check_home_responsive_parity.js`
- `scripts/check_user_ui.js`
- `scripts/test_home_editorial_commerce.php`
- `scripts/test_homepage_editorial.php`

Do not restore the stashed product image or modify Header, Shop All, product data, product images, or the current Profile work.

## Behaviour

- Section order is Hero, Brand rail, then collection/categories.
- The Brand rail duplicates its content for a seamless marquee, pauses for keyboard or pointer interaction, and uses a non-animated horizontal fallback for reduced-motion users.
- The Compositions heading occupies its own row. On desktop, its feature image and product grid share the next row; below 1200px they stack in normal document flow.
- The restored container gutters are 32px on desktop, 20px on tablet, and 16px on mobile.

## Verification

- Run the restored PHP Home and Shop All contracts.
- Run browser geometry checks for desktop, tablet, and mobile, including no overflow, Brand order, marquee structure, and Compositions bounds.
- Compare Home Header with the default Header and run the user-interface smoke suite.

