# Global Header and Footer Design

## Goal

Unify the public storefront header and footer across every page except `login.php` and `register.php`, using the approved editorial mockup as the visual direction.

## Scope

- Keep `header.php` and `footer.php` as the shared source of markup.
- Add a page-level opt-out so login and registration do not render the global header or footer.
- Replace the desktop language selector with a centered primary navigation: Home, Shop All, Quiz, Blog.
- Keep search, wishlist, cart, and account actions at the right of the desktop header.
- Update the mobile menu to use the same primary navigation labels and destinations.
- Give the header clear active and hover states, including a burgundy underline and subtle icon motion.
- Restyle the shared footer as an oxblood editorial panel with Shop, Discover, Support, and Newsletter sections.
- Preserve existing authentication-aware profile behavior, counters, search modal, newsletter form behavior, and links where applicable.

## Design Details

The desktop header is a warm-ivory, single-row masthead: the Lumenora wordmark sits left, the four primary links are centered, and compact outline action icons sit right. It stays sticky and gains a slightly stronger border/backdrop after scrolling. The current route receives a fine burgundy underline; hover links animate the underline from the center and action icons rise slightly.

The footer uses deep oxblood with ivory text, generous editorial spacing, a concise brand message, four aligned columns, newsletter email capture, social links, and a lower legal/copyright row. It shares the header's typography, rule weight, palette, and hover behavior.

## Responsive Behavior

At desktop width, the centered navigation is visible. On smaller screens, the hamburger opens the same four primary routes plus the existing search/account controls; no language selector is shown at any breakpoint. Footer columns collapse cleanly without changing its content.

## Validation

- PHP syntax checks for modified shared partials and login/register pages.
- Contract checks confirm login/register omit the global chrome while representative storefront pages retain it.
- Browser smoke checks cover desktop and mobile navigation, search, wishlist, cart, profile, and footer newsletter interactions.
