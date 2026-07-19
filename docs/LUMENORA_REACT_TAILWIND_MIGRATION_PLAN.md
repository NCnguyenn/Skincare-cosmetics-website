# Lumenora React + Tailwind Migration Master Plan

> **For AI coding agents:** Read this document completely before modifying the repository. Execute the migration phase by phase. Every phase has a verification gate; do not start the next phase until the current gate passes.

**Goal:** Convert the copied Lumenora PHP application into a designer-quality, frontend-only React application that runs with Node.js and does not require PHP or Laragon.

**Architecture:** The new application is a Vite-powered React single-page application with strict TypeScript, React Router, Tailwind CSS, feature-scoped modules, typed service contracts, and mock browser adapters. The existing PHP application remains a read-only behavioral and content reference until route and workflow parity has been verified. Backend-dependent operations are represented through replaceable service interfaces and honest frontend simulations, never presented as secure production behavior.

**Tech Stack:** React, TypeScript, Vite, Tailwind CSS, React Router, Lucide React, Vitest, React Testing Library, Playwright, axe accessibility testing, ESLint, and Prettier.

---

## 1. Product vision

Lumenora is a premium multi-brand cosmetics and skincare retailer and curator. It is not the manufacturer of every product it sells. The new experience must combine editorial art direction with clear e-commerce usability.

The finished frontend should feel designed by an experienced beauty-commerce product team:

- Editorial, refined, warm, and modern.
- Strong typography and deliberate composition.
- Brand-first product presentation.
- Generous but controlled whitespace.
- Flat surfaces, hairline rules, and restrained accents.
- High-quality, consistent product and campaign imagery.
- Clear shopping actions and predictable navigation.
- Subtle motion that supports orientation and feedback.
- Responsive layouts designed individually for mobile, tablet, laptop, and desktop.
- Accessible interactions that work with mouse, keyboard, touch, and assistive technology.

The migration is not a line-by-line PHP-to-JSX conversion. PHP templates describe existing behavior and content; React components should be rebuilt around reusable UI, typed data, explicit state, and stable feature boundaries.

## 2. Success criteria

The migration succeeds when:

1. The frontend installs and runs through Node.js commands only.
2. PHP and Laragon are not required to develop, test, preview, or build the React frontend.
3. Every public PHP route has an intentional React equivalent or a documented reason for being represented as a service action.
4. Home, catalog discovery, product detail, cart, wishlist, mock authentication, profile, addresses, checkout, orders, blog, quiz, about, contact, and error recovery are represented.
5. All product, brand, price, rating, review, promotion, and editorial claims are truthful to repository data.
6. The UI is visually cohesive and avoids generic AI-generated design patterns.
7. Shared state behaves consistently across routes and browser refreshes.
8. Backend-only security responsibilities are clearly separated from frontend simulation.
9. Type checking, linting, unit tests, integration tests, production build, accessibility checks, and end-to-end tests pass.
10. The application has no important console errors, broken routes, broken images, or horizontal page overflow.

## 3. Scope boundaries

### 3.1 Included

- Rebuilding the application shell and every public page in React.
- Converting PHP navigation into React Router navigation.
- Reusing suitable local images, copy, product data, and editorial content.
- Building a reusable UI system with Tailwind CSS.
- Adding typed catalog, cart, wishlist, profile, address, checkout, order, blog, newsletter, and quiz models.
- Simulating frontend-only user flows through typed mock service adapters.
- Persisting non-sensitive demo state in versioned `localStorage` entries.
- Preparing service contracts for a future real backend API.
- Adding automated and visual verification.
- Updating project documentation and Node.js usage instructions.

### 3.2 Excluded

- A production authentication server.
- Secure session management.
- Direct browser access to MySQL.
- Production inventory reservation.
- Secure price authority.
- Real payment processing.
- Production order transactions.
- Email delivery.
- Server-side newsletter storage.
- Admin tools.
- Shipping-provider integrations.

These excluded capabilities must have frontend interfaces and documented integration contracts where the UI depends on them. They must not be presented as secure merely because a browser simulation works.

## 4. Non-negotiable engineering rules

1. Inspect before editing.
2. Preserve the PHP implementation until React route and behavior parity is verified.
3. Do not import or execute PHP from the React application.
4. Do not leave `.php` URLs in final React navigation.
5. Do not use `alert()`, `confirm()`, direct DOM manipulation, or full-page `window.location` navigation for normal application flows.
6. Do not expose API keys, credentials, connection strings, or secrets in client code.
7. Do not store passwords, payment credentials, or production-style auth tokens in `localStorage`.
8. Use integer cents for money calculations. Do not use floating-point arithmetic for persisted commercial totals.
9. Centralize commercial data. Do not duplicate product records inside page components.
10. Do not invent unavailable brands, product claims, reviews, discounts, awards, testimonials, or clinical claims.
11. Use semantic HTML first and ARIA only where native semantics are insufficient.
12. Every major async or simulated operation must have idle, working, success, validation-error, and recoverable-error states.
13. Primary touch targets must be at least 44 by 44 CSS pixels.
14. Respect `prefers-reduced-motion`.
15. Do not add a new library when the platform or current stack already solves the problem clearly.
16. Do not permanently delete the legacy PHP implementation without explicit owner approval after the final parity report.
17. Do not advance to a new phase while the current phase gate is failing.
18. Record the exact verification commands and their results after each phase.

## 5. Technology decisions

### 5.1 Application platform

- Vite provides development, bundling, environment-variable handling, and production preview.
- React provides declarative UI and component composition.
- Strict TypeScript defines stable data and service boundaries.
- React Router provides SPA routing, nested layouts, route errors, and protected-route redirects for the mock experience.
- Tailwind CSS provides utility styling and centralized theme tokens.

### 5.2 UI and interaction

- Lucide React is the only general icon set.
- Use CSS transitions for standard hover, focus, drawer, and reveal behavior.
- An animation library may remain only if the existing React implementation uses it purposefully and reduced-motion behavior is verified.
- Use an accessible toast system for non-blocking feedback.
- Use accessible dialog and drawer primitives implemented locally or through one justified headless UI dependency.

### 5.3 Forms

Use React Hook Form with Zod for authentication, profile, address, contact, newsletter, and checkout forms. Schemas must be shared with their feature and error messages must be associated with their controls.

### 5.4 State

Use focused Context providers and reducers for:

- Cart.
- Wishlist.
- Mock authentication session.
- Profile and addresses.
- Mock order history.
- Toast notifications.

Server-shaped data access belongs behind service contracts rather than global state. Redux is not required for the planned scope.

### 5.5 Testing

- Vitest for unit tests.
- React Testing Library for component and integration tests.
- `@testing-library/user-event` for realistic interaction tests.
- Playwright for browser journeys and viewport verification.
- `@axe-core/playwright` or an equivalent axe integration for automated accessibility checks.
- Lighthouse for representative performance, accessibility, best-practices, and SEO audits.

## 6. Designer-quality visual system

### 6.1 Brand direction

The approved direction is editorial luxury commerce. Lumenora should resemble a carefully art-directed beauty publication that remains easy to shop.

Recommended foundation:

| Token | Value | Purpose |
|---|---:|---|
| Warm paper | `#F7F5F0` | Main editorial background |
| White | `#FFFFFF` | Product media and high-contrast surfaces |
| Ink | `#171717` | Primary text and controls |
| Muted ink | `rgba(23, 23, 23, 0.64)` | Secondary text |
| Rule | `rgba(23, 23, 23, 0.18)` | Hairline dividers |
| Oxblood | `#7D1428` | Selected states and restrained editorial accents |
| Black | `#050505` | High-contrast editorial or newsletter blocks |

Typography:

- Cormorant Garamond, or the existing editorial serif, for mastheads and display headings.
- Manrope, or the existing modern sans-serif, for navigation, labels, descriptions, filters, prices, buttons, and forms.
- Use a fluid type scale with controlled line lengths and deliberate mobile wrapping.

### 6.2 Patterns to avoid

- Decorative gradients.
- Glassmorphism.
- Neon glows.
- Random abstract blobs.
- Excessive rounded cards.
- Heavy shadows on every surface.
- Autoplay carousels.
- Parallax that harms readability.
- Generic dashboard composition.
- Repeated badges and pills without information value.
- Unrelated animations competing for attention.
- Hotlinked temporary image URLs in the production result.

### 6.3 Interaction rules

- Standard motion should remain around 160–220ms.
- Hover states must have corresponding focus states.
- Important feedback must not depend on color alone.
- Drawers and dialogs must support Escape, focus trapping, backdrop dismissal where safe, and focus restoration.
- Mobile product rows may use user-controlled scroll snap, never automatic motion.
- Loading skeletons must reserve final layout space.

## 7. Target route map

The agent must confirm this map against the repository audit.

| Legacy responsibility | React destination | Notes |
|---|---|---|
| `index.php` | `/` | Editorial-commerce Home |
| `shop.php` | `/shop` | Search, filter, sort, and catalog grid |
| `product.php` | `/product/:productId` | Product detail |
| `cart.php` | `/cart` | Persistent frontend cart |
| `wishlist.php` | `/wishlist` | Persistent frontend wishlist |
| `checkout.php` | `/checkout` | Simulated checkout |
| `order-success.php` | `/order/success/:orderId` | Confirmation for mock order |
| `order-detail.php` | `/orders/:orderId` | Owned mock order detail |
| `login.php` | `/login` | Mock authentication UI |
| `register.php` | `/register` | Mock registration UI |
| `profile-setup.php` | `/profile/setup` | Mock profile onboarding |
| `profile.php` | `/profile` | Profile, addresses, and orders |
| `blog.php` | `/blog` | Editorial index |
| `article.php` | `/blog/:articleId` | Editorial article |
| `quiz.php` | `/quiz` | Guided product discovery |
| `about.php` | `/about` | Retailer and curator story |
| `contact.php` | `/contact` | Validated mock contact flow |
| `404.php` | `*` | React catch-all route |
| `subscribe.php` | `NewsletterService.subscribe()` | Service action, not a route |
| `checkout-api.php` | `CheckoutService.quote()` | Future API contract plus mock adapter |
| `logout.php` | `AuthService.logout()` | Service action, not a route |
| `db.php` | No client equivalent | Backend reference only |

## 8. Target source structure

The final structure should follow these boundaries unless the repository audit identifies a clearly stronger existing convention:

```text
src/
  app/
    App.tsx
    providers.tsx
    router.tsx
  assets/
  components/
    layout/
    ui/
  features/
    auth/
    blog/
    cart/
    catalog/
    checkout/
    newsletter/
    orders/
    profile/
    quiz/
    wishlist/
  hooks/
  lib/
  pages/
  services/
    contracts/
    mock/
  styles/
    globals.css
  test/
  types/
  main.tsx
public/
  assets/
docs/
```

Boundary rules:

- `pages/` composes features and controls page-level metadata and layout.
- `features/` owns domain components, hooks, schemas, reducers, and feature tests.
- `components/ui/` contains domain-neutral primitives.
- `components/layout/` contains the shared shell.
- `services/contracts/` contains interfaces and request/response types.
- `services/mock/` contains replaceable browser simulations.
- `types/` contains genuinely shared domain types only.
- No page component should become a repository-wide state container.
- No general utility file should become a collection of unrelated helpers.

## 9. Data and service contracts

Define strict models for:

- `Product`, `Brand`, `Category`, `ProductFilterState`, and `CatalogResult`.
- `Article` and `ArticleCategory`.
- `CartLine` and `CartSummary`.
- `WishlistEntry`.
- `MockSession`, `UserProfile`, and `Address`.
- `ShippingMethod`, `PaymentMethod`, `CheckoutQuote`, and `CheckoutSubmission`.
- `Order`, `OrderLine`, `OrderAddressSnapshot`, and `OrderStatusEntry`.
- `QuizQuestion`, `QuizAnswer`, and `QuizResult`.

Define replaceable service interfaces:

```ts
interface CatalogService {
  listProducts(filters: ProductFilterState): Promise<CatalogResult>;
  getProduct(productId: string): Promise<Product | null>;
  listBrands(): Promise<Brand[]>;
  listCategories(): Promise<Category[]>;
}

interface AuthService {
  getSession(): Promise<MockSession | null>;
  login(input: LoginInput): Promise<MockSession>;
  register(input: RegistrationInput): Promise<MockSession>;
  logout(): Promise<void>;
}

interface CheckoutService {
  quote(input: CheckoutQuoteInput): Promise<CheckoutQuote>;
  placeOrder(input: CheckoutSubmission): Promise<Order>;
}

interface OrderService {
  listOrders(userId: string): Promise<Order[]>;
  getOrder(userId: string, orderId: string): Promise<Order | null>;
}

interface NewsletterService {
  subscribe(email: string): Promise<{ subscribed: true }>;
}
```

The final names may change during the audit, but every UI dependency must remain behind a stable interface. Mock services must simulate latency and recoverable failures in a deterministic, testable manner.

## 10. Persistence and security model

Version browser storage entries, for example:

- `lumenora:cart:v1`
- `lumenora:wishlist:v1`
- `lumenora:mock-session:v1`
- `lumenora:profile:v1`
- `lumenora:orders:v1`

Every stored value must be parsed and validated. Corrupt or incompatible values must fall back safely without crashing the application.

The browser may store non-sensitive demo state only. It must not store:

- Passwords.
- Card numbers.
- Bank credentials.
- Real access or refresh tokens.
- Database credentials.
- Secret API keys.

Mock route guards improve the demo journey but are not security boundaries. This limitation must appear in the README and API integration document.

## 11. Phase execution protocol

For every phase, the implementing agent must:

1. Review the relevant legacy files and current React files.
2. List exact files it will create, modify, and test.
3. Write or update tests before implementing business behavior.
4. Run the focused test and confirm it fails for the expected reason.
5. Implement the smallest complete change.
6. Run focused tests until they pass.
7. Run the full phase gate.
8. Review the result visually at relevant viewports.
9. Report changed files, decisions, commands, results, screenshots, and remaining parity gaps.
10. Create one focused Git commit when Git is available.

If a gate fails, the agent must diagnose and fix it before advancing. Test output must be reported precisely; passing status must never be inferred from visual inspection alone.

## 12. Phase 0 — Audit and migration inventory

### Objective

Understand the copied repository and establish a measurable parity contract before changing runtime architecture.

### Deliverables

- `docs/migration-audit.md`.
- `docs/route-parity.md`.
- `docs/frontend-architecture.md`.
- `docs/api-integration-contract.md`.
- Inventory of PHP pages, partials, CSS, JavaScript, data, assets, tests, and database-dependent behavior.
- Classification of each `react-backup` area as reusable, refactor, reference-only, or discard.
- Route and user-journey matrix.
- Asset reuse and replacement list.
- Backend-dependency list.

### Required investigation

- Public navigation and route behavior.
- Header, footer, search, cart badge, wishlist badge, and profile states.
- Product source, brands, categories, filters, sorting, pricing, promotions, and stock presentation.
- Cart persistence and quantity rules.
- Authentication and profile onboarding.
- Address management.
- Checkout quote, tax, shipping, payment, order creation, and order history.
- Blog, quiz, about, contact, newsletter, and error states.
- Existing design specifications under `docs/`.
- Local assets and temporary remote assets.

### Phase 0 gate

- Every legacy public page appears in the parity matrix.
- Every major user journey has an owner and future React destination.
- Secure backend behavior is distinguished from browser simulation.
- No existing source file is deleted.
- Contradictions between PHP, React backup, and documentation are recorded with an explicit chosen source of truth.

Suggested commit:

```text
docs(migration): audit legacy application and define React parity
```

## 13. Phase 1 — Runtime, tooling, and test foundation

### Objective

Create a strict, reproducible Node.js application and verification environment.

### Deliverables

- Vite React application entry.
- Strict TypeScript configuration.
- Tailwind configuration and global theme entry.
- React Router with Home and catch-all routes.
- Application providers and error boundary.
- ESLint and formatting configuration.
- Vitest and React Testing Library setup.
- Playwright and axe setup.
- Reusable test render helper with router and providers.
- Node-only README quick start.

### Required scripts

```text
npm run dev
npm run build
npm run lint
npm run typecheck
npm run test
npm run test:coverage
npm run test:e2e
npm run preview
```

### Tests

- Application smoke render.
- Home route render.
- Catch-all 404 route.
- Error-boundary fallback.
- Tailwind inclusion in the production build.
- No PHP runtime required by any npm command.

### Phase 1 gate

```powershell
npm run typecheck
npm run lint
npm run test -- --run
npm run build
```

All commands must exit with code 0.

Suggested commit:

```text
chore(frontend): establish React Tailwind and test foundation
```

## 14. Phase 2 — Design system and application shell

### Objective

Build the visual and interaction foundation before full pages.

### Deliverables

- Tailwind theme tokens.
- Typography, spacing, width, grid, rule, focus, and motion conventions.
- Reusable Button, IconButton, TextField, Textarea, Select, Checkbox, RadioGroup, FormField, Badge, Price, ProductCard, ArticleCard, EmptyState, ErrorState, Skeleton, Toast, Dialog, Drawer, Breadcrumbs, Pagination, and QuantitySelector components.
- Responsive announcement bar when supported by existing content.
- Header, desktop navigation, mobile navigation, search entry, profile, wishlist, and cart actions.
- Main content shell and editorial footer.

### Tests

- Component variants and disabled states.
- Accessible names for icon-only controls.
- Drawer and dialog keyboard behavior.
- Escape close, focus trap, and focus restoration.
- Mobile navigation behavior.
- Product card behavior with missing optional metadata.
- Shell axe scan with no serious or critical violations.
- Visual review at 360, 390, 768, 1024, 1280, and 1440 pixels.

### Phase 2 gate

```powershell
npm run typecheck
npm run lint
npm run test -- --run
npm run build
npm run test:e2e -- --grep "shell|navigation|accessibility"
```

Suggested commit:

```text
feat(ui): add Lumenora design system and responsive shell
```

## 15. Phase 3 — Typed data, services, and persistent state

### Objective

Separate page presentation from domain behavior and future backend integration.

### Deliverables

- Shared domain types.
- Catalog, auth, profile, checkout, order, and newsletter contracts.
- Mock service adapters backed by repository data.
- Cart reducer and provider.
- Wishlist reducer and provider.
- Mock session provider.
- Profile, address, and mock order persistence.
- Versioned storage parser and safe recovery.
- Integer-cent money helpers.

### Tests

- Product normalization.
- Search and filtering by category, brand, type, skin compatibility, and price.
- Sorting and stable results.
- Cart add, merge, quantity update, remove, clear, and totals.
- Quantity boundaries.
- Wishlist toggle and persistence.
- Storage hydration and corrupt-data recovery.
- Mock login and logout state.
- Profile and address persistence.
- Mock order ownership filtering.

### Phase 3 gate

```powershell
npm run typecheck
npm run lint
npm run test -- --run
npm run test:coverage
npm run build
```

Coverage must be meaningful for reducers, schemas, money helpers, and service adapters. Trivial presentational markup does not need artificial coverage.

Suggested commit:

```text
feat(core): add typed services and persistent commerce state
```

## 16. Phase 4 — Home, Shop, and Product Detail

### Objective

Deliver the primary discovery and product-evaluation experience.

### Home composition

1. Editorial hero.
2. Discover the Brands.
3. New In spotlight.
4. Best Sellers.
5. Shop by Category.
6. Seasonal edit.
7. More to Discover.
8. Marketplace benefits.
9. Newsletter.
10. Shared footer.

Home must use real catalog data, omit unavailable optional fields cleanly, avoid duplicate filler products, avoid autoplay, and use intentional responsive image crops.

### Shop capabilities

- Search.
- Brand, category, product type, skin compatibility, and price filters where supported by data.
- Sorting.
- Result count.
- Active-filter summary.
- Clear-all action.
- Desktop filtering surface and accessible mobile drawer.
- URL query synchronization so a filtered URL survives refresh and direct entry.
- Designed no-results state with a clear recovery action.

### Product Detail capabilities

- Image gallery.
- Brand-first commercial hierarchy.
- Truthful price, rating, reviews, description, stock, and product facts.
- Quantity selection.
- Add to cart.
- Wishlist.
- Breadcrumbs.
- Related products without duplicate IDs.
- Unknown-product recovery state.

### Tests

- Home selects products from shared catalog data.
- Search, each filter, sorting, and clear-all behavior.
- Query state survives refresh.
- Empty result recovery.
- Product detail for valid and invalid IDs.
- Add to cart from Home, Shop, and Product Detail.
- Wishlist consistency between routes.
- One `h1` per page.
- Accurate image alt text.
- No horizontal overflow.

### Phase 4 browser journeys

1. Home to category-filtered Shop.
2. Search to Product Detail.
3. Brand filter, price sort, refresh, and clear-all.
4. Add to cart from Shop.
5. Add and remove wishlist entry.
6. Open an invalid product ID and recover.

### Phase 4 gate

```powershell
npm run typecheck
npm run lint
npm run test -- --run
npm run build
npm run test:e2e -- --grep "home|shop|product"
```

Suggested commit:

```text
feat(catalog): build editorial discovery and product journeys
```

## 17. Phase 5 — Cart and wishlist

### Objective

Complete reliable browser-persistent shopping intent flows.

### Deliverables

- Cart page with item summary, quantity controls, removal, clear confirmation, subtotal, truthful estimates, empty state, Continue Shopping, and Checkout actions.
- Wishlist page with product grid, removal, add-to-cart, empty state, and badge synchronization.
- Toast feedback rather than blocking browser alerts.
- Recovery for products removed from the current catalog.

### Tests

- Quantity increment, decrement, minimum, and maximum.
- Remove and clear actions.
- Integer-cent total recalculation.
- State after browser refresh.
- Wishlist-to-cart flow.
- Empty states.
- Unavailable product recovery.
- Keyboard operation and mobile layout.

### Phase 5 browser journey

Home to Product Detail, add to cart, open Cart, update quantity, refresh, verify persistence, and continue to Checkout.

### Phase 5 gate

```powershell
npm run typecheck
npm run lint
npm run test -- --run
npm run build
npm run test:e2e -- --grep "cart|wishlist"
```

Suggested commit:

```text
feat(commerce): complete cart and wishlist experiences
```

## 18. Phase 6 — Mock authentication, profile, and addresses

### Objective

Recreate the user experience without misrepresenting browser state as secure authentication.

### Deliverables

- Login and registration forms.
- Mock session and logout.
- Profile onboarding.
- Profile overview and editing.
- Address list, creation, editing, removal, and default selection.
- Mock protected-route behavior.
- Form validation, loading, success, and recoverable error states.
- README warning that production security requires a backend.

### Tests

- Login and registration validation.
- Mock session persistence and logout.
- Protected-route redirect and return destination.
- Profile update.
- Address creation, editing, default selection, and removal.
- Empty-address experience.
- Keyboard and screen-reader form behavior.

### Phase 6 gate

```powershell
npm run typecheck
npm run lint
npm run test -- --run
npm run build
npm run test:e2e -- --grep "auth|profile|address"
```

Suggested commit:

```text
feat(account): add mock auth profile and address flows
```

## 19. Phase 7 — Checkout and orders

### Objective

Deliver a polished simulated checkout that is ready to connect to a secure future API.

### Deliverables

- Authenticated mock checkout entry.
- Completed-profile and address requirements matching documented legacy behavior.
- Address selection and inline address creation.
- Standard and express shipping options.
- COD and bank-transfer simulation only.
- Promotion behavior only when truthful rules exist.
- Order summary with subtotal, discount, shipping, tax, and total in integer cents.
- Duplicate-submit prevention.
- Failure recovery that preserves the cart.
- Success handling that clears the cart only after mock order creation succeeds.
- Order success, history, and owned order-detail routes.
- Explicit message that checkout is simulated until a backend is connected.

Retain USD and the existing 8% tax rule only if the Phase 0 audit confirms they remain authoritative.

### Tests

- Empty-cart and guest checkout guards.
- Profile and address requirements.
- Shipping recalculation.
- Promotion success and failure.
- Tax and total calculation.
- Duplicate submission prevention.
- Failed order retains cart.
- Successful order clears cart.
- Success route resolves the created order.
- Order appears in profile history.
- Detail uses immutable item and address snapshots.
- Unknown or non-owned order returns a safe not-found state.

### Phase 7 browser journey

Register or log in, complete profile, add address, add products, open checkout, select shipping, place a mock order, open success, navigate to profile orders, and inspect the order detail.

### Phase 7 gate

```powershell
npm run typecheck
npm run lint
npm run test -- --run
npm run build
npm run test:e2e -- --grep "checkout|order"
```

Suggested commit:

```text
feat(checkout): add simulated checkout and order history
```

## 20. Phase 8 — Editorial and supporting routes

### Objective

Complete blog, article, quiz, about, contact, newsletter, and not-found experiences.

### Deliverables

- Editorial blog index and article detail.
- Article recovery for invalid IDs.
- Guided quiz with progress, previous, next, result, catalog-backed recommendations, and restart.
- About page positioning Lumenora as a retailer and curator.
- Contact form with validation and mock submission.
- Newsletter subscription states.
- Shared-layout 404 page with Home and Shop recovery links.

### Tests

- Blog and article routing.
- Invalid article handling.
- Quiz navigation, calculation, recommendations, and restart.
- Quiz keyboard interaction.
- Contact validation, success, and recoverable failure.
- Newsletter validation and feedback.
- Catch-all route.
- Axe scan for every new page type.

### Phase 8 gate

```powershell
npm run typecheck
npm run lint
npm run test -- --run
npm run build
npm run test:e2e -- --grep "blog|article|quiz|contact|newsletter|404"
```

Suggested commit:

```text
feat(content): complete editorial and support experiences
```

## 21. Phase 9 — Responsive, accessibility, visual, and performance QA

### Objective

Review the entire product at the standard expected from a designer and production frontend engineer.

### Viewport matrix

- 360px mobile.
- 390px mobile.
- 768px tablet.
- 1024px laptop or tablet landscape.
- 1280px desktop.
- 1440px desktop.
- One wide desktop viewport.

### Visual QA

- No horizontal overflow.
- No clipped headings or controls.
- No overlapping sticky elements.
- No accidental empty gaps.
- Consistent typography, gutters, spacing rhythm, dividers, image ratios, and CTA hierarchy.
- Intentional mobile layout rather than compressed desktop layout.
- Designed loading, empty, success, and error states.
- Stable image focal points.
- No generic template appearance.
- No regression in header, footer, cart, wishlist, or navigation between routes.

### Accessibility QA

- WCAG 2.2 AA contrast.
- One `h1` and logical headings.
- Visible keyboard focus.
- Correct form labels and error associations.
- Accessible async status messages.
- Correct dialog and drawer focus behavior.
- Reduced-motion support.
- Accurate image alternatives.
- No serious or critical axe violations.

### Performance QA

- Lazy-load below-the-fold imagery.
- Eagerly load only critical hero media.
- Reserve media dimensions to reduce layout shift.
- Remove unnecessary rerenders and unused dependencies.
- Use route-level code splitting where it measurably helps.
- Remove unused legacy CSS and JavaScript from the React build.
- Eliminate broken assets, console errors, and React warnings.

### Representative Lighthouse targets

- Accessibility: at least 90.
- Best Practices: at least 90.
- SEO: at least 90.
- Mobile Performance: aim for at least 85 without sacrificing essential image quality or usability.

### Deliverable

Create `docs/qa-report.md` with routes, viewports, commands, results, screenshots, limitations, and required future backend integrations.

### Phase 9 gate

```powershell
npm run typecheck
npm run lint
npm run test -- --run
npm run test:coverage
npm run build
npm run test:e2e
```

Suggested commit:

```text
test(qa): verify responsive accessible production frontend
```

## 22. Phase 10 — React cutover and legacy isolation

### Objective

Make React the only required runtime while preserving the legacy reference until deletion is explicitly approved.

### Deliverables

- Completed route-parity report.
- No `.php` navigation URLs in React.
- No unintended legacy CSS or JavaScript imports.
- All required production assets stored locally.
- Dead React experiments and duplicate components removed.
- Legacy PHP moved into a clearly labeled `legacy-php/` archive only after parity is verified.
- README covering installation, development, tests, build, preview, structure, mocked limitations, and future API integration.
- Final QA report with known limitations.

### Final automated gate

```powershell
npm run typecheck
npm run lint
npm run test -- --run
npm run test:coverage
npm run build
npm run test:e2e
```

### Final repository audit

Search for and resolve:

- React links ending in `.php`.
- `alert(` and `confirm(` usage.
- Unsafe `window.location` usage.
- Direct DOM manipulation used instead of React state.
- Exposed credentials or secrets.
- Unjustified TypeScript `any` types.
- Broken asset paths.
- Temporary remote image URLs.
- Development-only copy visible to users.
- Browser console errors and warnings.
- Missing route metadata and document titles.

Do not permanently delete `legacy-php/` without explicit owner approval.

Suggested commit:

```text
chore(migration): complete React cutover and isolate legacy PHP
```

## 23. Cross-phase test strategy

| Test layer | Tool | Main responsibility | Run frequency |
|---|---|---|---|
| Type validation | TypeScript | Contract and integration correctness | Every phase |
| Static analysis | ESLint | Unsafe and inconsistent code patterns | Every phase |
| Unit | Vitest | Reducers, schemas, services, money, filtering | Every relevant change |
| Component | React Testing Library | Semantics, states, and interaction | Every component phase |
| Integration | React Testing Library | Provider, router, form, and feature cooperation | Every feature phase |
| Browser E2E | Playwright | Critical user journeys | Every route phase |
| Accessibility | axe and manual keyboard review | Automated violations and real interaction | Every UI phase |
| Responsive visual | Playwright screenshots and manual review | Layout at defined viewports | Every page phase |
| Production build | Vite | Bundling and production compatibility | Every phase |
| Performance | Lighthouse | Loading, layout stability, accessibility, SEO | Phase 9 and final |

Tests should assert user-visible behavior and domain outcomes, not private implementation details. Network or mock failure cases must be deterministic so failures can be reproduced.

## 24. Critical browser journeys

The final Playwright suite must cover at least:

1. Home to filtered Shop to Product Detail.
2. Search, filter, sort, refresh, and clear filters.
3. Add to cart, update quantity, refresh, and remove.
4. Add to wishlist, move to cart, and verify badge state.
5. Register or log in, complete profile, and manage addresses.
6. Complete the full simulated checkout and view order history.
7. Submit newsletter and contact forms through success and failure states.
8. Complete the quiz and open a recommended real product.
9. Recover from invalid product, article, order, and unknown routes.
10. Navigate primary flows with keyboard at a mobile and desktop viewport.

## 25. Definition of done

The project is complete only when all of the following are true:

- `npm install` completes successfully from a clean checkout.
- `npm run dev` starts the frontend without PHP or Laragon.
- `npm run build` produces a working production bundle.
- Type checking and linting pass.
- Unit, integration, and E2E tests pass.
- Required routes and user journeys meet the parity contract.
- The application is responsive across the viewport matrix.
- No serious or critical axe violation remains.
- No important console error or warning remains.
- No broken internal link or image remains.
- Commercial data is truthful and centralized.
- Frontend simulations are clearly labeled and documented.
- The new design is cohesive, editorial, refined, and recognizably Lumenora.
- The README explains development, tests, production preview, limitations, and future backend integration.
- The legacy application remains recoverable until the owner explicitly approves deletion.

## 26. Required agent report after every phase

Use this format:

```text
Phase: [number and name]
Status: PASS or BLOCKED

Implemented:
- [concrete result]

Files created:
- [path]

Files modified:
- [path]

Verification:
- [exact command] -> [result]

Visual review:
- [route and viewport] -> [result or screenshot path]

Parity remaining:
- [specific remaining gap, or "None for this phase"]

Commit:
- [hash and subject, or reason no commit was created]
```

An agent must never report `PASS` if any required command failed, was skipped without explanation, or produced an unreviewed browser error.
