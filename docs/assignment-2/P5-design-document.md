# P5 — Branded Multipage Website Design Document

## Criterion statement

This document presents the design for a branded multipage website that meets a defined client brief. It establishes the traceable design baseline for Lumenora by connecting the business scenario to stakeholders, requirements, a four-actor use-case model, navigation, shared components, and medium-fidelity wireframes. Later P6 implementation evidence, M4 design-to-implementation justification, and D2 evaluation should use this baseline rather than reconstructing the intended design retrospectively.

## Scope

The design covers two connected experiences within the Lumenora e-commerce system:

- a public and authenticated User storefront for beauty and skincare discovery, guided recommendations, editorial content, Cart, Wishlist, Checkout, orders, and profile/address management; and
- a role-protected Admin workspace for catalog, taxonomy, orders, customers, editorial content, contact/newsletter operations, shipping, promotions, and SePay configuration.

The evidence boundary is the current repository design set: one overview use-case diagram, the authoritative JavaScript use-case model, 17 User wireframes, and 13 Admin wireframes. The document specifies intended structure and behaviour; it does not by itself prove that every design element was implemented or tested.

## Project scenario and brand

Lumenora is an editorial beauty-commerce brand focused on botanical skincare and considered daily rituals. It is not a fashion store. The visual direction combines restrained monochrome layouts, generous whitespace, serif editorial headings, clear sans-serif interface copy, structured product cards, and consistent image placeholders. This supports a premium but calm identity while leaving commerce controls—price, stock, Cart, Wishlist, filters, and Checkout—easy to locate.

The core customer journey is: discover a product or routine, assess suitability through product information or the skin Quiz, retain an item in the browser-local Cart or Wishlist, authenticate and complete a profile when required, submit a server-quoted order, and follow its order/payment status. The Admin journey protects the quality of this storefront by managing canonical product data and media, operational records, content, and store configuration.

## Stakeholders and target users

| Stakeholder / audience | Interest in the system | Design response |
|---|---|---|
| Client / Lumenora owner | A recognisable, credible beauty brand that can sell products and publish editorial content | A consistent Lumenora identity, multipage storefront, merchandising surfaces, content journey, and Admin control plane |
| Visitor / Guest | Low-friction product discovery before creating an account | Public Home, Shop All, product, Quiz, blog, article, About, Contact, Cart, Wishlist, registration, and sign-in paths |
| Authenticated Customer | Secure purchase completion and access to personal records | Profile completion, addresses, Checkout, confirmation, order history/detail, payment status, and sign-out |
| Admin | Accurate catalog and operational control without exposing customer credentials | Dashboard, catalog/taxonomy editing, status-led product retention, fulfilment workflow, customer status controls, content and store settings |
| SePay service | A narrow machine-to-machine route for bank-transfer reconciliation | Authenticated webhook processing that extracts an order number, verifies the amount, and updates payment/order state |
| Assessor / developer / tester | A traceable design baseline for later implementation and evaluation | Stable requirement IDs, grouped use cases, annotated wireframes, rubric mapping, and explicit evidence limits |

The primary target audience is skincare customers who value informed product selection and a premium editorial experience. The secondary audience is operational staff who need dense, task-oriented screens rather than storefront merchandising.

## Client requirements

| ID | Client requirement | Rationale and evidence anchor |
|---|---|---|
| CR-01 | Present Lumenora as a coherent premium beauty and skincare brand across multiple pages. | The full User wireframe set repeats the wordmark, monochrome palette, editorial typography, global navigation, and footer. |
| CR-02 | Support discovery through catalog browsing, product detail, search/filter/sort, categories, brands, and editorial content. | The use-case model's Discovery & Content group and the Home, Shop All, product, blog, and article wireframes define these routes. |
| CR-03 | Provide a guided skin Quiz that generates recommendations. | The use-case model makes recommendation generation an included part of the Quiz; the Quiz wireframe establishes the entry point. |
| CR-04 | Support an end-to-end commerce journey from Cart to order confirmation. | The Shopping & Checkout use cases and Cart, Checkout, and order-success wireframes define the transaction sequence. |
| CR-05 | Require an authenticated, profile-complete customer and a non-empty Cart before Checkout. | These preconditions are recorded in the authoritative use-case design and summarised in the diagram's business-rule note. |
| CR-06 | Give customers control of profile data, addresses, and their own order records. | Profile setup, My Profile, and User order-detail wireframes support the Customer Account & Orders use cases. |
| CR-07 | Provide a role-protected Admin workspace for catalog, fulfilment, customers, content, and store settings. | Thirteen Admin wireframes cover the dashboard and each operational area. |
| CR-08 | Preserve historical commerce records; represent removal through deactivation rather than hard deletion. | The model expressly substitutes Deactivate Product for Delete Product, while product-edit and order-detail designs preserve historical context. |
| CR-09 | Integrate bank-transfer payment reconciliation through SePay without exposing secrets in documentation. | The Payment Integration use cases define the webhook sequence; this document describes the contract but reproduces no credentials or tokens. |

## User requirements

| ID | User requirement | Success condition at design level |
|---|---|---|
| UR-01 | A visitor can understand the brand and reach the main discovery routes immediately. | Home presents a clear value proposition, Shop, Quiz, editorial, product and trust routes within a consistent shell. |
| UR-02 | A shopper can compare and refine products efficiently. | Shop All exposes category controls, filters, sort, result context, repeatable product cards, Wishlist and Add to Cart actions. |
| UR-03 | A shopper can judge whether a product suits their needs. | Product detail combines gallery, availability, price, quantity, product copy, ingredients/how-to-use, Wishlist, Cart and related products. |
| UR-04 | A shopper can receive guided recommendations. | Quiz supplies a prominent start action and a designed progression toward a personalised routine. |
| UR-05 | A shopper can retain Cart and Wishlist selections within the current browser/profile. | Cart and Wishlist are visible in the global header and explicitly bounded as browser-local in the use-case evidence. |
| UR-06 | A new customer can create an account, sign in, and complete the profile required for Checkout. | The identity wireframes separate credentials from profile attributes and communicate a two-step onboarding path. |
| UR-07 | An authenticated customer can select address, shipping, payment and promotion options and review an authoritative total before placing an order. | Checkout groups the decision areas and keeps the order summary visible beside them. |
| UR-08 | A customer can confirm, revisit, and track an order and its payment state. | Confirmation, My Profile, and order-detail designs expose order identity, snapshot, totals and status timeline. |
| UR-09 | A visitor can read skincare editorial content and contact or subscribe to Lumenora. | Blog, article, Contact and the shared newsletter footer provide content and enquiry routes. |
| UR-10 | An Admin can find operational work quickly and change only authorised state. | Sidebar navigation, filters, read-only snapshots and explicit status actions separate lookup from mutation. |

## Functional requirements

| ID | Functional requirement | Primary actors / design evidence |
|---|---|---|
| FR-01 | Render public Home, About and Contact pages with shared Lumenora navigation and footer. | Visitor; Home, About, Contact wireframes |
| FR-02 | Browse, search, filter and sort the active product catalog. | Visitor / Customer; Shop All wireframe |
| FR-03 | Display product gallery, price, stock, descriptive content and recommendations. | Visitor / Customer; product wireframe |
| FR-04 | Add products and quantities to a browser-local Cart and update or remove them. | Visitor / Customer; product and Cart wireframes |
| FR-05 | Add and remove product IDs in a browser-local Wishlist. | Visitor / Customer; Shop All, product and Wishlist wireframes |
| FR-06 | Run the skin Quiz and generate/view personalised product recommendations. | Visitor / Customer; Quiz and use-case model |
| FR-07 | List and display editorial blog articles, including related products and references. | Visitor / Customer; blog and article wireframes |
| FR-08 | Accept Contact enquiries and newsletter subscriptions. | Visitor; Contact and shared footer designs |
| FR-09 | Register an account, authenticate, sign out, and complete the customer profile. | Visitor / Customer / Admin; create-account, login and profile-setup wireframes |
| FR-10 | Let a customer view and update personal information and manage an address book. | Customer; My Profile wireframe and model |
| FR-11 | Produce a canonical Cart quote from product IDs and quantities, including promotion, shipping, tax, and total. | Visitor / Customer; Checkout order summary and repository commerce boundary |
| FR-12 | Restrict Checkout to an authenticated, active, profile-complete customer with a non-empty Cart. | Customer; model constraint note |
| FR-13 | Allow Checkout to choose/add an address, select shipping and payment, apply a promotion, and place an order. | Customer; Checkout wireframe |
| FR-14 | Persist an order snapshot and a pending payment record, then show confirmation. | Customer; order-success wireframe and model |
| FR-15 | Show only the current customer's order history, order detail, fulfilment state, and payment state. | Customer; My Profile and order-detail wireframes |
| FR-16 | Route an authenticated Admin to a dashboard summarising operational work. | Admin; dashboard wireframe |
| FR-17 | Create and edit products, price, stock, display tag, taxonomy assignments, and media. | Admin; products and product-edit wireframes |
| FR-18 | Activate a product only when required canonical data and a valid primary image exist; otherwise keep it inactive. | Admin; product-edit wireframe and model constraint |
| FR-19 | Create/edit reusable brands, categories, and product types used by User catalog filters. | Admin; Brands, Categories and Product Types wireframes |
| FR-20 | Search orders, inspect immutable customer/item/price/address snapshots, and update only valid fulfilment status. | Admin; orders and Admin order-detail wireframes |
| FR-21 | Search customers, inspect operational profile/order context, and suspend or reactivate accounts without displaying credentials. | Admin; customers and customer-detail wireframes |
| FR-22 | Create, edit and publish blog posts and relate them to products. | Admin; Content and blog-edit wireframes |
| FR-23 | Review Contact messages and manage Contact/newsletter statuses. | Admin; Content workspace tabs and use-case model |
| FR-24 | Configure shipping methods, promotions, and SePay settings through role-protected controls. | Admin; Settings wireframe |
| FR-25 | Authenticate a SePay webhook, extract the order number, match the order and amount, then update payment and order state. | SePay; Payment Integration use cases |

## Non-functional requirements

| ID | Non-functional requirement | Design implication / acceptance intent |
|---|---|---|
| NFR-01 | Brand consistency | Reuse the same wordmark, typographic hierarchy, monochrome palette, spacing rhythm and control language across User pages; use a related but task-dense Admin system. |
| NFR-02 | Responsive usability | Reflow long pages, card grids, two-column forms, data tables and Admin navigation without horizontal overflow or loss of primary actions. |
| NFR-03 | Accessibility | Provide semantic headings and landmarks, labelled controls, keyboard-operable navigation and forms, visible focus, descriptive image alternatives, sufficient contrast, and error text not dependent on colour alone. |
| NFR-04 | Security and privacy | Enforce authentication, role checks, ownership checks, CSRF protection and server-side validation; never expose passwords, webhook tokens or secret configuration in the interface or documentation. |
| NFR-05 | Commerce integrity | Treat MySQL/server quote data as authoritative for product availability, price, promotion, shipping, tax and totals; treat browser storage as IDs and quantities only. |
| NFR-06 | Data retention and auditability | Preserve order and address/item snapshots and deactivate records where history must remain; make destructive outcomes explicit. |
| NFR-07 | Performance | Optimise product/editorial images, avoid unnecessary blocking assets, and keep catalog filtering and key navigation responsive on ordinary mobile connections. |
| NFR-08 | Compatibility | Support current standards-based desktop and mobile browsers and progressively enhance interactive controls without making core content inaccessible. |
| NFR-09 | Maintainability | Build shared User chrome, Admin layout, product cards, taxonomy forms and status patterns as reusable components with a single canonical data source. |
| NFR-10 | Error resilience | Design empty, invalid, unavailable and pending states clearly, retain entered form context where safe, and provide a recovery action. |

## Actors and use cases

The authoritative model contains exactly four external actors and 74 atomic use cases. `Authenticated Customer` generalises `Visitor / Guest`: a signed-in customer retains public discovery capabilities while gaining protected profile, Checkout, and order functions. `Admin` operates the management workspace. `SePay` is an external payment actor and is not treated as a human User.

| Actor | Responsibility | Key boundary |
|---|---|---|
| Visitor / Guest | Discover content/products, use Cart/Wishlist, take the Quiz, contact/subscribe, register and sign in | Cannot complete Checkout until authenticated and profile-complete |
| Authenticated Customer | Use inherited discovery features, Checkout, manage profile/addresses, and view own order/payment records | May access only their own records; Cart/Wishlist remain browser-local |
| Admin | Manage catalog, taxonomy, orders, customers, content and store configuration | Role-protected; customer credentials and immutable order snapshots are not editable |
| SePay | Notify Lumenora of an incoming bank transfer | Narrow authenticated webhook route; updates only after order and amount verification |

The 74 modeled use cases are grouped for readability rather than presented as one flat diagram inventory:

| Functional group | Count | Modeled use cases and analysis |
|---|---:|---|
| Discovery & Content | 18 | View Home Page; Browse Product Catalog; View Product Details; Take Skin Quiz; Add Product to Cart; Search / Filter / Sort Products; Add Product to Wishlist; Generate Product Recommendations; View Product Recommendations; Manage Cart; Manage Wishlist; Read Blog & Articles; Contact Store; Subscribe to Newsletter; Register Account; Complete Profile; Sign In; Sign Out. These cases establish the public acquisition journey and optional actions around core discovery. |
| Shopping & Checkout | 15 | Checkout; View Cart; Add Cart Item; Update Cart Quantity; Remove Cart Item; Apply Promotion Code; Request Canonical Cart Quote; Choose Delivery Address; Add Delivery Address; Select Shipping Method; Select Payment Method; Place Order; Persist Order Snapshot; Create Payment Record; View Order Confirmation. The included cases make Checkout a controlled orchestration rather than a single unqualified action. |
| Customer Account & Orders | 6 | Manage Personal Information; Manage Address Book; View Own Order History; View Own Order Details; View Own Order Status; View Own Payment Status. Ownership is explicit: these are the authenticated customer's own records. |
| Admin Catalog | 13 | View Admin Dashboard; Manage Products; Create Product; Edit Product; Manage Price & Stock; Assign Brand, Category, Type & Display Tag; Upload Product Images; Activate Product; Deactivate Product; Manage Product Taxonomy; Manage Brands; Manage Categories; Manage Product Types. Activation is controlled and deactivation preserves history. |
| Admin Operations | 16 | Manage Orders; View Admin Order Details; Update Fulfilment Status; Manage Customers; View Customer Details; Suspend Customer; Reactivate Customer; Manage Content; Create / Edit / Publish Blog Posts; Review Contact Messages; Update Contact Message Status; Manage Newsletter Subscriber Status; Configure Store Operations; Configure Shipping Methods; Manage Promotions; Configure SePay Settings. The grouping separates operational oversight from storefront use. |
| Payment Integration | 6 | Receive Bank Transfer Webhook; Authenticate Webhook Token; Extract Order Number; Match Order & Verify Amount; Update Payment Status; Update Order Status. Each validation/update step is modeled so a notification alone cannot be mistaken for a verified payment. |

The model records 30 actor associations, 42 `<<include>>` relations, seven `<<extend>>` relations, and one Customer-to-Visitor generalisation. `<<include>>` marks required subflows such as Checkout requesting a canonical quote and Place Order persisting snapshots. `<<extend>>` marks conditional choices such as applying a promotion or adding an address. This distinction supports later testing because mandatory and optional paths require different expected outcomes.

## Use-case diagram

![Figure P5-01 — Lumenora use-case overview](../../images/use-case/use-case.png)

*Figure P5-01 — Lumenora use-case overview. Component analysis: the system boundary separates Guest, Authenticated Customer, Admin and SePay from five presentation-level capability areas, while associations, include/extend arrows, generalisation, and business-rule notes show responsibility and prerequisites. Rubric support: the figure demonstrates actor identification, system scope, functional interaction and the relationship between public discovery, protected commerce, operations and payment. The PNG intentionally summarises the detailed 74-case model above rather than rendering every atomic case label at report scale.*

## Medium-fidelity wireframe structure

The wireframes are medium fidelity because they define layout, hierarchy, component placement, page states, labels and principal interactions without committing to final imagery or production styling. Crossed boxes reserve image/media space; real product and editorial assets remain an implementation decision.

The User architecture follows four layers:

1. **Global discovery:** wordmark, Home, Shop All, Quiz, Blog, search, Wishlist, Cart and account entry.
2. **Page context:** breadcrumbs, page heading, editorial lead or task instruction.
3. **Task content:** product grids, detail modules, forms, account panels, order summaries or article content.
4. **Global reassurance:** Shop/Discover/Support links, newsletter capture, social links and policy links.

The Admin architecture uses a persistent Operations sidebar, contextual top bar and breadcrumb, followed by task-specific filters, tables, detail panels and clearly named state-changing controls. This separation gives customers a calm editorial experience while allowing staff to work with denser operational information.

## User wireframes

> **Privacy handling:** Some source wireframes contain visible fixture-like personal, financial, or configuration data. Those originals are preserved but are not embedded in this rendered document. Their exact paths remain as non-rendering evidence references so the design can still be audited. A redacted derivative must replace each withheld original before it can be included in any distributable report.

### Discovery and product selection

![Figure P5-02 — User Home](../../images/wireframe/Usser/Home.png)

*Figure P5-02 — User Home. Component analysis: the design layers a value proposition and Shop call to action with brand rail, category cards, service benefits, ritual merchandising, Quiz promotion, product rows and Journal content. Rubric support: it translates the Lumenora brand and client requirement for a multipage beauty-commerce entry point into a structured landing page.*

![Figure P5-03 — Shop All catalog](../../images/wireframe/Usser/ShopAll.png)

*Figure P5-03 — Shop All catalog. Component analysis: a category rail, Filters, result count, sort control and repeatable product cards create a comparison workflow; Wishlist and Add to Cart are available without obscuring product information. Rubric support: it specifies browse/search/filter/sort and catalog-to-commerce navigation.*

![Figure P5-04 — Product detail](../../images/wireframe/Usser/product.png)

*Figure P5-04 — Product detail. Component analysis: breadcrumb, media gallery, stock/price, quantity, Cart/Wishlist actions, descriptive tabs, specifications and related products answer suitability and conversion questions on one page. Rubric support: it designs the information and controls required by FR-03, FR-04 and FR-05.*

![Figure P5-05 — Skin Quiz entry](../../images/wireframe/Usser/quiz.png)

*Figure P5-05 — Skin Quiz entry. Component analysis: a focused headline, concise value statement and single Begin Analysis action reduce cognitive load before a multi-step recommendation task. Rubric support: it establishes the designed entry to the Quiz/recommendation use-case chain.*

![Figure P5-06 — Wishlist empty state](../../images/wireframe/Usser/whishlist.png)

*Figure P5-06 — Wishlist empty state. Component analysis: the state explains what the list is for and offers a direct Discover Products recovery action while preserving global navigation. Rubric support: it proves that the design considers a valid zero-data state rather than only an ideal populated path.*

### Editorial, trust and contact

![Figure P5-07 — Blog listing](../../images/wireframe/Usser/blog.png)

*Figure P5-07 — Blog listing. Component analysis: a dominant featured story, tiered editorial grid, category labels, bylines and dates establish a readable content hierarchy. Rubric support: it supports the client's editorial brand requirement and the Read Blog & Articles use case.*

![Figure P5-08 — Article detail](../../images/wireframe/Usser/artide.png)

*Figure P5-08 — Article detail. Component analysis: breadcrumb, metadata, hero media, narrow reading measure, referenced sources and a related-product module connect expertise to commerce without turning the article into a product grid. Rubric support: it defines a second distinct editorial page and a contextual route back to shopping.*

![Figure P5-09 — About Lumenora](../../images/wireframe/Usser/about.png)

*Figure P5-09 — About Lumenora. Component analysis: story, core pillars, formulation narrative and Quiz call to action communicate purpose and trust through modular editorial blocks. Rubric support: it explains how the visual identity serves the beauty/skincare scenario and supports informed discovery.*

![Figure P5-10 — Contact](../../images/wireframe/Usser/contact.png)

*Figure P5-10 — Contact. Component analysis: contact channels sit beside a labelled enquiry form, with FAQs beneath for self-service resolution. Rubric support: it defines the Contact Store flow and gives the Admin content/inquiry design a clear User-side origin.*

### Cart, Checkout and confirmation

![Figure P5-11 — Cart empty state](../../images/wireframe/Usser/cart.png)

*Figure P5-11 — Cart empty state. Component analysis: the page communicates that no items are present and offers Return to Shop, while the header count reinforces state. Rubric support: it covers error-resistant empty-state design and the View/Manage Cart boundary.*

**Evidence reference (not rendered):** `../../images/wireframe/Usser/checkout.png`

*Figure P5-12 — Checkout. Component analysis: delivery address, shipping and payment are grouped in the main column; promotion, quote breakdown and Place Order sit in a persistent summary. Rubric support: it maps the included Checkout use cases and makes the authoritative total visible before commitment. The shown empty-Cart response also documents a blocked precondition rather than a successful order path.*

**Evidence reference (not rendered):** `../../images/wireframe/Usser/order-success.png`

*Figure P5-13 — Order confirmation and pending transfer. Component analysis: order identity, total, fulfilment/payment states, delivery snapshot and bank-transfer guidance are grouped before View Order Details and Continue Shopping actions. Rubric support: it defines confirmation and pending-payment feedback. Any populated values in the evidence are test/fixture presentation and are not repeated in this document.*

### Identity, profile and orders

![Figure P5-14 — Sign in](../../images/wireframe/Usser/loginlogout.png)

*Figure P5-14 — Sign in. Component analysis: a split composition combines brand reassurance with a short email/password form and registration route. Rubric support: it creates a clear transition from public discovery to authenticated customer/Admin routing without displaying credentials.*

![Figure P5-15 — Create account](../../images/wireframe/Usser/createAccount.png)

*Figure P5-15 — Create account. Component analysis: credential fields, confirmation, terms consent and an existing-account route form a focused first onboarding step. Rubric support: it specifies Register Account separately from profile completion.*

![Figure P5-16 — Profile setup](../../images/wireframe/Usser/Profile-setup.png)

*Figure P5-16 — Profile setup. Component analysis: the explicit second-step card collects the attributes required to personalise the experience and satisfy the Checkout profile precondition. Rubric support: it shows the included Complete Profile flow and its place after registration.*

**Evidence reference (not rendered):** `../../images/wireframe/Usser/Myprofile.png`

*Figure P5-17 — Customer profile overview. Component analysis: side navigation separates overview, personal information, addresses and order history; cards summarise identity, default address and recent orders. Rubric support: it consolidates the protected account requirements while keeping each detailed task reachable.*

**Evidence reference (not rendered):** `../../images/wireframe/Usser/order-detail.png`

*Figure P5-18 — Customer order detail. Component analysis: item snapshot, financial summary, delivery snapshot, payment panel and status timeline preserve the state of a placed order. Rubric support: it specifies View Own Order Details, Status and Payment Status and visibly separates historical facts from future updates.*

## Admin wireframes

### Operational overview

![Figure P5-19 — Admin dashboard](../../images/wireframe/Admin/dashborad.png)

*Figure P5-19 — Admin dashboard. Component analysis: persistent Operations navigation frames key indicators, recent work, catalog health and a prominent Add Product action. Rubric support: it converts the Admin actor's broad responsibilities into an intelligible landing page.*

### Catalog and taxonomy

![Figure P5-20 — Admin products](../../images/wireframe/Admin/Product.png)

*Figure P5-20 — Admin products. Component analysis: search/status/brand filters precede a catalog table containing identity, taxonomy, price, stock, display tag and active state, with routes to taxonomy and editing. Rubric support: it specifies the information architecture for Manage Products and Admin catalog oversight.*

![Figure P5-21 — Admin product editor](../../images/wireframe/Admin/product-edit.png)

*Figure P5-21 — Admin product editor. Component analysis: identity/taxonomy, commerce, editorial copy and media are separated into bounded panels; activation readiness and Deactivate Product communicate the retention rule. Rubric support: it covers create/edit, price/stock, tag, taxonomy, upload, activation and deactivation requirements.*

![Figure P5-22 — Admin brands](../../images/wireframe/Admin/brand.png)

*Figure P5-22 — Admin brands. Component analysis: reusable values and status appear in a table beside an add/edit form, with a route back to products. Rubric support: it demonstrates that brand data is centrally managed and reusable by User filters.*

![Figure P5-23 — Admin categories](../../images/wireframe/Admin/categories.png)

*Figure P5-23 — Admin categories. Component analysis: name, slug, description, order and active state support controlled classification rather than free-text duplication. Rubric support: it defines the Manage Categories part of product taxonomy.*

![Figure P5-24 — Admin product types](../../images/wireframe/Admin/types.png)

*Figure P5-24 — Admin product types. Component analysis: an indexed type list and compact creation panel mirror the category pattern, improving learnability across taxonomy tools. Rubric support: it completes the brand/category/type structure required by product assignment and storefront filtering.*

### Fulfilment and customer operations

**Evidence reference (not rendered):** `../../images/wireframe/Admin/orders.png`

*Figure P5-25 — Admin orders. Component analysis: search and status filters lead to concise order, customer, total, payment and fulfilment columns with a View route. Rubric support: it supports operational triage without placing status mutation in the list itself.*

**Evidence reference (not rendered):** `../../images/wireframe/Admin/order-detail.png`

*Figure P5-26 — Admin order detail. Component analysis: customer/shipping and item/total snapshots are read-only, while next status and an internal note are isolated in the fulfilment panel. Rubric support: it demonstrates historical integrity and controlled Update Fulfilment Status behaviour.*

**Evidence reference (not rendered):** `../../images/wireframe/Admin/customer.png`

*Figure P5-27 — Admin customers. Component analysis: search/status filters and operational summary columns help staff locate an account without exposing passwords. Rubric support: it defines Manage Customers as an oversight workflow. Populated rows are treated as fixtures and their values are not transcribed here.*

**Evidence reference (not rendered):** `../../images/wireframe/Admin/customer-detail.png`

*Figure P5-28 — Admin customer detail. Component analysis: contact, address and recent-order context support customer service; account state is changed by an explicit suspend/reactivate action. Rubric support: it distinguishes View Customer Details from the constrained status transition.*

### Content and store controls

![Figure P5-29 — Admin content workspace](../../images/wireframe/Admin/contents.png)

*Figure P5-29 — Admin content workspace. Component analysis: Blog, Contact and Newsletter tabs share one editorial desk, while the active Blog tab presents status-led rows and Add Post/Edit actions. Rubric support: it joins the User-facing editorial and enquiry journeys to the Admin management requirement.*

![Figure P5-30 — Admin blog editor](../../images/wireframe/Admin/blog-edit.png)

*Figure P5-30 — Admin blog editor. Component analysis: metadata, publication state, related products, trusted body content and references are separated so editorial and commerce links can be maintained deliberately. Rubric support: it specifies Create / Edit / Publish Blog Posts and the article-to-product relationship.*

**Evidence reference (not rendered):** `../../images/wireframe/Admin/setting.png`

*Figure P5-31 — Admin store settings. Component analysis: payment integration, shipping methods and promotion rules are grouped as distinct operational controls with explicit save actions. Rubric support: it covers Configure Store Operations. Because the original visibly presents sensitive financial or configuration data, it is referenced without rendering and must be redacted before distributable use.*

## Shared components and navigation model

| Component / pattern | User experience | Admin experience | Design value |
|---|---|---|---|
| Brand anchor | Lumenora wordmark returns to Home | Lumenora/Admin identity and storefront return | Reinforces system context and prevents dead ends |
| Primary navigation | Home, Shop All, Quiz, Blog plus search/Wishlist/Cart/account utilities | Dashboard, Products, Orders, Customers, Content, Settings | Routes reflect each actor's mental model rather than exposing implementation directories |
| Breadcrumb | Shows hierarchy on catalog, editorial, Cart/Checkout and account pages | Shows dashboard-to-module-to-record hierarchy | Supports orientation and a predictable return path |
| Cards and panels | Product cards, brand benefits, profile summaries and Checkout sections | Metrics, filters, editors and detail snapshots | Creates scan-friendly groups and consistent boundaries |
| Status language | Stock, empty Cart/Wishlist, pending order/payment and timeline states | Active/inactive, published, payment and fulfilment states | Makes system state explicit and supports testable outcomes |
| Primary action | Shop, Begin Analysis, Add to Cart, Place Order or Save/Submit | Add, Save, Update Status, Suspend/Reactivate, Activate/Deactivate | Gives each page one dominant next step and names its consequence |
| Recovery route | Return to Shop, Discover Products, sign in/create account, back to history | Back to list, filters, View record, storefront link | Supports empty, blocked and detail states without browser-back dependence |

The principal User navigation model is `Home → Shop All → Product → Cart → Checkout → Confirmation → Order detail`, with alternative discovery entrances through `Quiz → Recommendations`, `Blog → Article → Related product`, and `About/Contact`. Identity gates insert `Sign in / Create account → Profile setup` before protected Checkout and account functions. The Admin model is hub-and-spoke: `Dashboard → module list → record/editor → module list`, with taxonomy reached from Products and shipping/promotion/payment configuration reached from Settings.

## Rubric coverage

| P5 design expectation | Evidence in this document | Traceability |
|---|---|---|
| Defined branded multipage scenario | Project scenario, scope and 30 wireframes across User/Admin experiences | CR-01; NFR-01; Figures P5-02–P5-31 |
| Client and User requirements | Stable requirement tables with rationale and success conditions | CR-01–CR-09; UR-01–UR-10 |
| Functional requirements | Actor-aware requirements covering discovery, identity, commerce, account, Admin and SePay | FR-01–FR-25 |
| Non-functional requirements | Brand, responsive, accessible, secure, correct, maintainable and resilient design intent | NFR-01–NFR-10 |
| Actors and use cases | Four actors; six grouped inventories totalling 74; relation semantics and constraints | Figure P5-01 and Actors and use cases section |
| Design of page hierarchy and content | Annotated medium-fidelity User and Admin wireframes organised by journey | Figures P5-02–P5-31 |
| Navigation and shared components | Global shells, breadcrumb, cards/panels, statuses, actions and recovery routes | Shared components and navigation model |
| Traceable baseline for later criteria | Explicit separation of intended design from later implementation/test evidence | Scope, Criterion statement and Evidence limits |

## Minimal reading context

A reviewer can validate this P5 package with the following smallest useful evidence set:

1. This document for the requirements, grouped use cases and annotated design rationale.
2. [`../../README.md`](../../README.md) for the current Lumenora scenario, role boundary and commerce data boundaries.
3. [`../superpowers/specs/2026-08-01-lumenora-use-case-overview-archify-design.md`](../superpowers/specs/2026-08-01-lumenora-use-case-overview-archify-design.md) for the four-actor scope, counts, relationships and constraints.
4. [`../../scripts/lumenora-use-case-model.mjs`](../../scripts/lumenora-use-case-model.mjs) when atomic case names or include/extend relations require audit.
5. Figure P5-01 for a presentation-scale use-case overview, then only the relevant User/Admin figure group for the page journey being assessed.

P6 should read the functional/non-functional tables and relevant figures; M4 should pair each implemented page with its P5 figure and requirement IDs; D2 should use the same baseline when evaluating design decisions and development change.

## Evidence limits

- Wireframes are static design evidence. They show planned hierarchy, content, controls and representative states, but not working validation, responsive behaviour, accessibility conformance, security or database persistence.
- The presentation PNG is intentionally condensed. The JavaScript model and grouped inventory are authoritative for the 74 atomic use cases and relationship counts.
- Crossed media boxes are placeholders, not broken images. Final image choice, crop, optimisation, attribution and alternative text require implementation evidence.
- Populated wireframes may contain synthetic or local fixture records. Any source showing visible personal, financial, or configuration data is retained only as a non-rendering path reference so its component structure can still be analysed. It must be redacted before inclusion in a distributable report. This document does not treat fixture content as real User feedback, production data or proof of successful transactions and does not reproduce the values in prose.
- No repository artifact in the specified P5 evidence set records real User feedback, so no usability conclusion is attributed to users.
- Counts, labels and claims in this document come from the current README, use-case specification/model and current image inventory. Later files must not relabel planned, blocked, failed or unexecuted tests as passed.
- Legacy source filenames such as `Usser`, `artide`, `whishlist` and `dashborad` remain unchanged only to preserve valid relative evidence paths; the report prose uses correct English terms.
