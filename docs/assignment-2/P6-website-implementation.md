# P6 Context Guide — Branded Multipage Website Implementation

## Exact criterion

Use the design document, appropriate principles, standards and guidelines to produce a branded multipage website with realistic content. The guidance requires HTML5, CSS3 and JavaScript and at least Home, Contact, Login with JavaScript validation, Register with JavaScript validation, Profile and Cart pages.

## What this criterion requires

ChatGPT Work must connect the P5 design baseline to the actual implementation. It should show the mandatory pages, explain the technology and shared architecture, identify the standards/principles applied, and use website screenshots as implementation evidence.

## Criterion boundary

P6 records what was implemented. Do not compare deviations in depth (M4), evaluate the design/development process (D2), or report testing/QA results (P7/M5/D3).

## Verified project facts

- The application is PHP 8.3/MySQL multipage commerce, not a static HTML-only prototype.
- HTML is server-rendered by page-level PHP files and shared header/footer/partials.
- CSS combines Bootstrap utility/layout classes with project CSS for Lumenora branding and responsive behaviour.
- JavaScript handles authentication feedback, Cart/Wishlist browser storage, Cart quoting, Checkout interaction, profile address selection and payment status polling.
- MySQL is authoritative for catalog and commerce data; browser Cart/Wishlist stores IDs/quantities only.
- PHP services perform server validation, authentication, quoting, order creation and profile/address operations.

## Technology and standards evidence

| Area | Source evidence | What it demonstrates |
|---|---|---|
| Semantic multipage structure | mandatory `.php` page files, `header.php`, `footer.php` | separate routable pages with shared chrome |
| HTML5 forms | `contact.php`, `login.php`, `register.php`, `profile.php` | labels, field types, server submission and validation messages |
| CSS3/responsive design | `css/global-chrome.css`, `css/custom.css`, `css/editorial-commerce.css`, `css/admin.css` | shared tokens, grids, responsive breakpoints, focus/interaction states |
| JavaScript validation | `js/auth-validation.js` | email/password/confirmation/terms validation and field feedback |
| Browser storage | `js/storage.js`, `cart.php`, `wishlist.php` | normalization of ID-only Cart/Wishlist state |
| Server rendering/data | `db.php`, page files | PDO-backed products/blog/content mapped into view data |
| Authoritative pricing | `cart-quote-api.php`, `lib/checkout_service.php` | server recalculates item, promotion, shipping, tax and total values |
| Authentication/security | `lib/auth.php`, `lib/auth_service.php`, CSRF fields | sessions, role/profile routing, password hashing/verification and request tokens |
| Output safety | page-specific escaping helpers and `htmlspecialchars` | prevents unescaped dynamic output in relevant templates |
| Realistic persistence | `database/migrations/`, `database/seeds/` | users, catalog, blog, commerce, site and Admin data structures |

## Shared implementation architecture

| File/component | Responsibility | Report claim it can support |
|---|---|---|
| `header.php` | global navigation, search/account/Cart controls, auth/profile routing, responsive menu | consistent branded navigation and shared User experience |
| `footer.php` | repeated discovery/support/account links and newsletter content | consistent closure and cross-page navigation |
| `db.php` | catalog/blog queries, contact/newsletter persistence, recommendation helpers | realistic database-backed content |
| `partials/product-card.php` | reusable product presentation | consistent catalog components |
| `config/database.php` | PDO connection/config loading | centralised data access and configuration isolation |
| `lib/` services | domain validation and persistence | separation of presentation and business rules |
| `css/global-chrome.css` | shared navigation/footer behaviour | visual consistency and responsive global chrome |
| `js/storage.js` | safe parsing/normalisation of browser collections | clear client/server data boundary |

## Mandatory page evidence

### Home

![Implemented Home page](../../images/mockups/Usser/01_index.png)

- **Primary code:** `index.php`, `lib/home_catalog.php`, `db.php`, `header.php`, `footer.php`.
- **Components to describe:** global header, editorial hero, curated product/content sections, Quiz/Shop calls to action, newsletter/footer.
- **Code evidence:** `index.php` loads `db.php`, `home_catalog.php`, shared header and footer; catalog helpers provide current products instead of trusting static browser data.
- **P6 relevance:** branded entry page with realistic catalog/editorial content and multipage navigation.

### Contact

![Implemented Contact page](../../images/mockups/Usser/12_contact.png)

- **Primary code:** `contact.php`, `db.php` (`saveContactMessage`).
- **Flow:** POST values are trimmed; required fields and email format are checked; a successful request is stored through PDO; feedback is displayed in the page.
- **Components:** contact channels, subject/message form, validation/feedback, supporting FAQ/content.
- **P6 relevance:** complete public communication page using HTML form semantics and server persistence.

### Login

![Implemented Login page](../../images/mockups/Usser/14_login.png)

- **Primary code:** `login.php`, `lib/auth.php`, `lib/auth_service.php`, `js/auth-validation.js`.
- **Server flow:** verify CSRF; authenticate email/password; establish session; route Admin to Admin workspace and Customer to Home/Profile Setup depending on profile completion.
- **Client flow:** `validateLogin()` checks email validity and required password; `attachAuthValidation()` renders field-level errors before submission.
- **Security evidence:** password verification occurs server-side; JavaScript improves feedback but is not the security boundary.

### Register

![Implemented Register page](../../images/mockups/Usser/register.png)

- **Primary code:** `register.php`, `lib/auth_service.php`, `js/auth-validation.js`.
- **Server flow:** verify CSRF; validate email, password length/confirmation and terms; reject duplicate email; store password hash; start session; redirect to Profile Setup.
- **Client flow:** `validateRegistration()` checks email, password, confirmation and terms consent.
- **P6 relevance:** JavaScript validation required by the rubric plus authoritative server validation.

### Profile

**Evidence reference (not rendered until privacy-reviewed):** `../../images/mockups/Usser/16_profile.png`

- **Primary code:** `profile.php`, `lib/profile_service.php`, `lib/address_service.php`, `lib/order_service.php`, `lib/avatar_service.php`, `js/profile-addresses.js`.
- **Access boundary:** anonymous users redirect to Login; incomplete profiles redirect to Profile Setup.
- **Tabs/components:** Overview, Personal Info, Addresses and Order History.
- **Flows:** update validated profile/avatar; create/edit/delete/default addresses with CSRF; load order summaries/details for the authenticated customer.
- **P6 relevance:** realistic protected account data and multiple related page states.

### Cart

![Implemented Cart page](../../images/mockups/Usser/04_cart.png)

- **Primary code:** `cart.php`, `js/storage.js`, `cart-quote-api.php`, `lib/checkout_service.php`.
- **Client flow:** normalize stored IDs/quantities, render rows, adjust/remove items and request a current server quote.
- **Server flow:** accept POST JSON, validate Cart items, query active products/stock, apply promotion/shipping/tax rules and return canonical totals.
- **States:** empty Cart, populated rows, promotion/quote feedback, disabled/enabled Checkout route.
- **P6 relevance:** JavaScript interaction backed by server-authoritative commerce data.

## Additional page breadth

The source also implements Shop, Product Detail, Quiz, Blog, Article, About, Wishlist, Checkout, Profile Setup, Order Success, Order Detail and 404 pages plus a full Admin workspace. Mention these briefly to establish multipage breadth; do not let them displace the six mandatory pages.

## Visual and documentary evidence

| Evidence | Use |
|---|---|
| `images/mockups/Usser/` | implemented User-page screenshots |
| `images/mockups/Admin/` | Admin implementation breadth when needed |
| `README.md` | current runtime, data boundaries and verification commands |
| `docs/user-ui-stability-report.md` | dated implementation/release evidence; testing belongs in P7/M5/D3 |
| `database/migrations/*.sql` | realistic persistent data model |

## What ChatGPT should explain

- How the design system becomes shared navigation, typography, colours, cards, forms and responsive layouts.
- Why JavaScript validation complements but does not replace PHP validation.
- How PHP/MySQL supports realistic content and protected workflows.
- Why the server quote service is authoritative despite browser-local Cart state.
- How each mandatory page fulfils the P6 wording.

## Suggested report structure

1. Implementation approach and technology stack.
2. Brand/design principles, standards and guidelines.
3. Shared multipage architecture and realistic content.
4. Home evidence.
5. Contact evidence.
6. Login and validation evidence.
7. Register and validation evidence.
8. Profile evidence.
9. Cart evidence.
10. Short implementation-completeness summary.

## Claims and mistakes to avoid

- Do not say the website uses only HTML/CSS/JavaScript; PHP/MySQL are material.
- Do not claim JavaScript alone secures authentication.
- Do not claim Cart/Wishlist synchronises across devices.
- Do not call mockup PNGs design mockups when using them as implemented screenshots; explain their evidence role.
- Do not include test-result evaluation in P6.
- Do not render populated Profile/order/payment screenshots without privacy review.

## Minimal reading instructions

1. Read this guide.
2. Open the six mandatory page files only when exact implementation detail is needed.
3. Open `js/auth-validation.js` for Login/Register validation.
4. Open `js/storage.js`, `cart-quote-api.php` and relevant quote functions for Cart data boundaries.
5. Open only the six screenshots selected for P6 figures.

## Completion checklist

- [ ] HTML5, CSS3 and JavaScript are evidenced.
- [ ] PHP/MySQL and realistic content are explained accurately.
- [ ] Principles, standards, branding, responsiveness and accessibility are addressed.
- [ ] Home, Contact, Login, Register, Profile and Cart each have code and visual evidence.
- [ ] Login/Register client and server validation roles are distinguished.
- [ ] Cart client/server data boundaries are correct.
- [ ] Sensitive screenshots are redacted or not rendered.
- [ ] M4/D2/P7/M5/D3 analysis is not substituted for P6 implementation evidence.
