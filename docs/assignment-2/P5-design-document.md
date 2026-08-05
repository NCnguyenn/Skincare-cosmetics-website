# P5 Context Guide — Branded Multipage Website Design

## Exact criterion

Create a design document for a branded multipage website, supported by medium-fidelity wireframes and a full set of client and user requirements.

The guidance specifically expects: project scenario, functional and non-functional requirements, use-case diagram, and website wireframe structure/components.

## What this criterion requires

ChatGPT Work should produce a P5 section that:

1. adapts the generic sales scenario to Lumenora beauty/skincare commerce;
2. distinguishes client requirements from user requirements;
3. presents functional and non-functional requirements;
4. explains actors, use cases and system boundaries;
5. displays and analyses medium-fidelity wireframes;
6. shows how branding, navigation and reusable components form one multipage design system.

## Criterion boundary

P5 describes **planned design and requirements**. Do not evaluate the implemented website (M4/D2), describe testing results (P7/D3), or analyse the QA process (M5). Implementation files may be opened only to verify that a claimed design requirement belongs to the real project.

## Verified project facts

| Fact | Evidence | Use in the report |
|---|---|---|
| Brand | `README.md`, global header/footer and design specifications | Present Lumenora as curated editorial beauty/skincare commerce |
| External actors | Visitor/Guest, Authenticated Customer, Admin, SePay | Introduce the use-case model |
| System boundary | Lumenora E-commerce System | Explain what is inside/outside the website |
| Use-case count | 74 atomic use cases | Describe coverage by functional group; do not list all without structure |
| Relationships | 30 actor associations, 42 includes, 7 extends, 1 Customer-to-Visitor generalisation | Explain dependency/optional behaviour in the diagram |
| Cart/Wishlist boundary | Browser-local ID/quantity storage | Record as a planned constraint and non-functional limitation |
| Checkout constraints | Authenticated customer, completed profile, non-empty Cart | Explain required preconditions |
| Product retention | Deactivation instead of hard deletion | Explain historical-data integrity in Admin design |

## Requirements evidence map

Use these IDs to organise the final report. Rewrite them into natural academic prose rather than copying the table unchanged.

### Client requirements

| ID | Requirement | Supporting evidence |
|---|---|---|
| CR-01 | Apply a consistent premium Lumenora identity across User and Admin pages | `header.php`, `footer.php`, shared CSS, wireframes |
| CR-02 | Provide realistic catalog, editorial and commerce content | `db.php`, migrations/seeds, product/blog pages |
| CR-03 | Support discover-to-purchase journeys and post-purchase account journeys | use-case model and User wireframes |
| CR-04 | Provide Admin oversight for catalog, orders, customers, content and store controls | Admin use cases and wireframes |
| CR-05 | Protect historical orders/products and sensitive configuration | service contracts and Admin design notes |

### User requirements

| ID | Requirement | Primary actor |
|---|---|---|
| UR-01 | Browse, search and filter products without signing in | Visitor/Customer |
| UR-02 | View product detail and receive Quiz-based recommendations | Visitor/Customer |
| UR-03 | Maintain Cart and Wishlist in the current browser | Visitor/Customer |
| UR-04 | Register, sign in and complete a profile | Customer |
| UR-05 | Check out using a validated address, shipping method, promotion and payment method | Customer |
| UR-06 | Review profile, addresses, order history and order detail | Customer |
| UR-07 | Contact the store, subscribe and read editorial content | Visitor/Customer |
| UR-08 | Manage operational data through a role-protected workspace | Admin |

### Functional requirements

| ID | Function group | Key functions to cover |
|---|---|---|
| FR-01 | Discovery | Home, Shop, search/filter, Product Detail, Quiz, Blog/Article |
| FR-02 | Local collections | add/update/remove Cart items; add/remove Wishlist IDs |
| FR-03 | Identity | registration, login, logout, session handling, profile completion |
| FR-04 | Customer account | edit profile/avatar, manage addresses, view own orders |
| FR-05 | Checkout | authoritative quote, shipping, promotion, order/payment creation |
| FR-06 | Communication | Contact submission and newsletter subscription |
| FR-07 | Admin catalog | product/taxonomy/media/stock/tag/activation management |
| FR-08 | Admin operations | orders, customers, content, messages, newsletter, shipping/promotions |
| FR-09 | Payment integration | bank-transfer status update through authenticated SePay webhook |

### Non-functional requirements

| ID | Quality requirement | Evidence to inspect |
|---|---|---|
| NFR-01 | Responsive layouts at desktop/tablet/mobile widths | shared CSS, browser checks, wireframes |
| NFR-02 | Consistent branding and reusable navigation/components | header/footer, Admin layout, component patterns |
| NFR-03 | Accessible labels, focus, semantic controls and readable contrast | page markup, CSS, UI check scripts |
| NFR-04 | Server-side validation and output escaping | PHP forms/services and escaping helpers |
| NFR-05 | Authentication, authorization and CSRF protection | `lib/auth.php`, protected pages, Admin auth |
| NFR-06 | Data integrity and authoritative server calculations | MySQL constraints, quote/order services |
| NFR-07 | Maintainability through shared services, CSS and migrations | `lib/`, shared partials, migration sequence |
| NFR-08 | Privacy and credential isolation | `.env.example`, config loading, generic errors |
| NFR-09 | Graceful empty/error states | Cart/Wishlist empty state, 404 and validation messages |
| NFR-10 | Testability through service, contract and browser checks | `tests/` and `scripts/check_*` |

## Actors and use-case evidence

![Use-case overview for Lumenora](../../images/use-case/use-case.png)

**What the diagram demonstrates:** one system boundary; four external actors; Customer generalises Visitor capability; included use cases model required subflows; extended use cases model optional/conditional behaviour; constraints are shown for Checkout, browser-local storage, product activation and historical retention.

**Authoritative model:** `scripts/lumenora-use-case-model.mjs`  
**Design explanation:** `docs/superpowers/specs/2026-08-01-lumenora-use-case-overview-archify-design.md`

Group the final use-case discussion as follows:

| Group | Main behaviour | Important relationship/constraint |
|---|---|---|
| Discovery and content | browse/search/filter, product detail, Quiz, Blog/Article, Contact, newsletter | public Visitor access |
| Local Cart/Wishlist | add/update/remove items and IDs | stored only in current browser |
| Identity and Checkout | register/login/profile, quote, address, shipping, promotion, payment | authenticated + profile-complete + valid Cart |
| Profile and orders | personal data, addresses, history/detail/status | Customer sees own records only |
| Admin catalog | product, taxonomy, media, stock, activation | activation requires valid primary image |
| Admin operations | orders, customers, content, messages, shipping/promotions/settings | role-protected, audited actions |
| SePay | authenticate notification, match order/amount, update payment | external payment actor |

## Wireframe evidence catalogue

### Representative privacy-safe wireframes

![Home wireframe](../../images/wireframe/Usser/Home.png)

**Home:** global navigation, editorial hero, featured discovery modules and calls to Shop/Quiz establish brand and entry journeys.

![Shop All wireframe](../../images/wireframe/Usser/ShopAll.png)

**Shop:** filtering/sorting, product grid and pagination/search patterns support catalog discovery.

![Contact wireframe](../../images/wireframe/Usser/contact.png)

**Contact:** contact channels, labelled enquiry form and FAQ blocks combine assisted and self-service support.

![Login wireframe](../../images/wireframe/Usser/loginlogout.png)

**Login:** brand reassurance plus short credential form and registration route separates authentication from onboarding.

![Registration wireframe](../../images/wireframe/Usser/createAccount.png)

**Register:** email/password/confirmation/terms fields lead to the separate profile-completion step.

![Admin dashboard wireframe](../../images/wireframe/Admin/dashborad.png)

**Admin dashboard:** role-specific sidebar, summary indicators, recent activity and catalog-health actions provide an operational entry point.

### Full User catalogue

| Wireframe path | Page/components | What ChatGPT should mention |
|---|---|---|
| `../../images/wireframe/Usser/Home.png` | header, hero, collections/editorial modules, calls to action | brand entry point and shared navigation |
| `../../images/wireframe/Usser/ShopAll.png` | filters, sort, catalog grid | discovery and comparison |
| `../../images/wireframe/Usser/product.png` | gallery, product facts, quantity, Cart/Wishlist, related items | informed purchase decision |
| `../../images/wireframe/Usser/quiz.png` | step/progress, answers, recommendation result | guided personalisation |
| `../../images/wireframe/Usser/blog.png` | editorial index/cards | content discovery |
| `../../images/wireframe/Usser/artide.png` | article body, references/related products | editorial-to-commerce connection |
| `../../images/wireframe/Usser/about.png` | story, pillars, formulation narrative | trust and brand purpose |
| `../../images/wireframe/Usser/contact.png` | channels, enquiry form, FAQs | communication flow |
| `../../images/wireframe/Usser/cart.png` | empty state and return-to-shop action | error-resistant local Cart state |
| `../../images/wireframe/Usser/checkout.png` | address, shipping, payment, quote summary | **Do not render until redacted** |
| `../../images/wireframe/Usser/order-success.png` | confirmation, transfer instructions, order actions | **Do not render until redacted** |
| `../../images/wireframe/Usser/loginlogout.png` | login form and registration route | authentication boundary |
| `../../images/wireframe/Usser/createAccount.png` | account credential fields and consent | registration boundary |
| `../../images/wireframe/Usser/Profile-setup.png` | identity/profile fields | Checkout precondition |
| `../../images/wireframe/Usser/Myprofile.png` | overview, personal info, addresses, history | **Do not render until redacted** |
| `../../images/wireframe/Usser/order-detail.png` | item/address/financial snapshots, status | **Do not render until redacted** |
| `../../images/wireframe/Usser/whishlist.png` | saved-product grid/empty state | browser-local saved collection |

### Full Admin catalogue

| Wireframe path | Page/components | What ChatGPT should mention |
|---|---|---|
| `../../images/wireframe/Admin/dashborad.png` | metrics, recent work, catalog health | operational overview |
| `../../images/wireframe/Admin/Product.png` | product filters/table/status | catalog oversight |
| `../../images/wireframe/Admin/product-edit.png` | taxonomy, commerce, copy, media, activation | bounded editor and retention rule |
| `../../images/wireframe/Admin/brand.png` | list and add/edit form | reusable brand taxonomy |
| `../../images/wireframe/Admin/categories.png` | ordered classification fields | category governance |
| `../../images/wireframe/Admin/types.png` | type list and form | product-type governance |
| `../../images/wireframe/Admin/orders.png` | search/status and order rows | **Do not render until redacted** |
| `../../images/wireframe/Admin/order-detail.png` | immutable snapshots and status action | **Do not render until redacted** |
| `../../images/wireframe/Admin/customer.png` | account filters/summary | **Do not render until redacted** |
| `../../images/wireframe/Admin/customer-detail.png` | profile/address/order context | **Do not render until redacted** |
| `../../images/wireframe/Admin/contents.png` | Blog/Contact/Newsletter tabs | unified content operations |
| `../../images/wireframe/Admin/blog-edit.png` | metadata, body, references, related products | controlled publishing |
| `../../images/wireframe/Admin/setting.png` | payment, shipping and promotions | **Do not render until redacted** |

## Relevant source files

| Priority | File | Why ChatGPT may open it |
|---:|---|---|
| 1 | `scripts/lumenora-use-case-model.mjs` | exact actors, use cases, relationship counts and constraints |
| 1 | `images/use-case/use-case.png` | visual use-case evidence |
| 1 | `images/wireframe/Usser/` | User design evidence |
| 1 | `images/wireframe/Admin/` | Admin design evidence |
| 2 | `README.md` | current project scope and data boundaries |
| 2 | `docs/superpowers/specs/2026-08-01-lumenora-use-case-overview-archify-design.md` | explanation of diagram decisions |
| 3 | `header.php`, `footer.php`, `admin/partials/` | verify shared navigation/component intentions if needed |

## What ChatGPT should explain

- Why the requirements are separated by stakeholder and quality/function.
- How the four actors interact with one bounded system.
- How include/extend/generalisation relationships reduce ambiguity.
- How shared navigation, cards, panels, status language and responsive grouping make the design coherent.
- How selected wireframes translate requirements into page structure.
- How constraints such as local storage, Checkout preconditions and product retention affect the design.

## Suggested report structure

1. Lumenora scenario and brand objective.
2. Stakeholders, client requirements and user requirements.
3. Functional requirements.
4. Non-functional requirements.
5. Actors and use-case diagram analysis.
6. Shared information architecture/components.
7. Representative User wireframes.
8. Representative Admin wireframes.
9. Short P5 completeness summary.

## Claims and mistakes to avoid

- Do not call Lumenora a fashion store.
- Do not claim all 74 use cases need equal paragraph-length discussion; group them.
- Do not describe implementation screenshots in P5.
- Do not claim cross-device Cart/Wishlist synchronization.
- Do not embed the nine sensitive wireframes until they have privacy-safe copies.
- Do not invent client interviews, personas, survey results or user feedback.
- Do not expose values visible in populated wireframes.

## Minimal reading instructions

1. Read this guide.
2. Open `images/use-case/use-case.png` at full size.
3. Open only the wireframes selected for the final P5 figures.
4. Open `scripts/lumenora-use-case-model.mjs` only for exact use-case names/counts.
5. Do not scan PHP implementation files unless a requirement needs confirmation.

## Completion checklist

- [ ] Scenario is adapted to Lumenora beauty/skincare.
- [ ] Client, user, functional and non-functional requirements are distinct.
- [ ] Four actors and one system boundary are explained.
- [ ] Use-case relationships and constraints are interpreted.
- [ ] Medium-fidelity User and Admin wireframes are shown and analysed.
- [ ] Shared navigation/components and brand coherence are discussed.
- [ ] Sensitive figures are redacted or omitted.
- [ ] No P6/M4/D2/P7/M5/D3 content is substituted for P5 design evidence.
