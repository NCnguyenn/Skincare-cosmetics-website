# Home Newsletter Removal and Footer Density Design

## Goal

Remove the duplicated newsletter campaign block from the Home page and make the shared Footer roughly one-third shorter on desktop, while retaining Footer newsletter signup.

## Scope

- Remove the complete `.ec-home-newsletter` section from `index.php`, including its Home-only copy, form, status, and image.
- Do not change the shared Footer newsletter form or `subscribe.php` behavior.
- Reduce the shared Footer's desktop vertical density to approximately two-thirds of its current height by reducing vertical padding, row spacing, and bottom spacing.
- Keep readable mobile spacing instead of applying a strict one-third reduction to small screens.

## Implementation

Update only `index.php` and `css/global-chrome.css`, plus a focused PHP source-contract test. The Footer will use `clamp(36px, 4.7vw, 64px)` top padding and `20px` bottom padding, replacing its current `clamp(54px, 7vw, 96px)` and `28px`; associated grid and lower-row spacing will be reduced proportionally.

## Validation

The test will verify that Home no longer has `.ec-home-newsletter`, the Footer remains present, and the compact Footer values are present. PHP syntax checks will cover `index.php` and `footer.php`; existing user UI smoke coverage will be run as an additional regression check.
