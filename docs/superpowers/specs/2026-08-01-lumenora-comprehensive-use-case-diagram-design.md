# Lumenora Comprehensive Use-Case Diagram Design

## Goal

Create one complete, readable English UML use-case diagram that reflects the user-visible behavior and external payment integration implemented in the current Lumenora project.

The final deliverable is a high-resolution landscape image plus a scalable source artifact. It replaces the semantics of the earlier draft rather than preserving relationships that conflict with the code.

## Approved visual approach

- Use one landscape canvas sized for 4K export.
- Use exactly one system boundary titled `Lumenora E-commerce System`.
- Place `Visitor / Guest` and `Authenticated Customer` on the left.
- Place `Admin` and `SePay` on the right.
- Model `Authenticated Customer` as a specialization of `Visitor / Guest` so authenticated customers inherit public discovery, Cart, Wishlist, Blog, Contact, and Newsletter capabilities.
- Arrange use cases into visually separated lanes without drawing additional system boundaries:
  1. Public Discovery & Engagement
  2. Shopping, Account & Orders
  3. Administration
  4. Payment Integration
- Use a light neutral background, dark navy text, teal public/customer accents, warm amber Admin accents, and violet SePay accents.
- Use short English labels, consistent ellipse sizes, routed connectors, and a small UML legend.
- Keep actors and every label outside connector paths.

## Actors

### Visitor / Guest

An unauthenticated browser user. This actor can discover content and products, manage browser-local Cart and Wishlist data, request a server-calculated Cart quote, apply a promotion code, register, and sign in.

### Authenticated Customer

A registered Lumenora customer. This actor inherits all Visitor / Guest behavior and additionally completes and manages a profile, manages delivery addresses, checks out, places orders, and views order/payment information.

### Admin

An authenticated user with the `admin` role. This actor uses the back-office workspace to manage catalogue data, operations, customers, content, and configuration.

### SePay

An external payment-notification service. SePay interacts only with the bank-transfer webhook flow; it does not manage Lumenora shipping methods, promotions, customers, or Admin settings.

## Public Discovery & Engagement use cases

Associated with `Visitor / Guest`:

- View Home Page
- Browse Product Catalog
- Search / Filter / Sort Products
- View Product Details
- View Product Recommendations
- Take Skin Quiz
- View Blog & Articles
- Contact Store
- Subscribe to Newsletter
- Register Account
- Sign In
- Manage Cart
- Add Product to Cart
- Update / Remove Cart Items
- Apply Promotion Code
- Request Canonical Cart Quote
- Manage Wishlist

Relationships:

- `Take Skin Quiz` includes `View Product Recommendations` because completing the Quiz produces the recommended routine.
- `Manage Cart` includes `Update / Remove Cart Items` and `Request Canonical Cart Quote`.
- `Apply Promotion Code` extends both `Manage Cart` and `Checkout` because the code is optional in both implemented flows.
- `Add Product to Cart` remains a direct public goal because it can start from product, article, recommendation, and Quiz views.

## Shopping, Account & Orders use cases

Associated with `Authenticated Customer`:

- Complete Profile
- Sign Out
- Manage Personal Information
- Manage Address Book
- Checkout
- Choose / Add Delivery Address
- Select Shipping Method
- Select Payment Method
- Place Order
- View Order Confirmation
- View Own Order History
- View Own Order Details
- View Own Order & Payment Status

Relationships:

- `Register Account` includes `Complete Profile` because newly registered users are routed through mandatory profile setup.
- `Checkout` has the constraint `{authenticated, profile complete}`.
- `Checkout` includes `Choose / Add Delivery Address`, `Select Shipping Method`, `Select Payment Method`, `Request Canonical Cart Quote`, and `Place Order`.
- `Place Order` includes `View Order Confirmation` as the successful result shown by the application.
- `View Own Order Details` extends `View Own Order History` because opening a particular order is optional.
- `View Own Order Details` includes `View Own Order & Payment Status`.
- The payment-method label or note states that Lumenora supports `COD` and `Bank Transfer (SePay)`.

## Administration use cases

Associated with `Admin` through six top-level capabilities:

### View Dashboard

Shows revenue for the day, open-order count, low-stock count, new-message count, recent orders, and catalogue media readiness.

### Manage Products

Includes:

- Create / Edit Product
- Manage Price & Stock
- Assign Brand, Category, Type & Display Tag
- Upload Product Images
- Activate / Deactivate Product

The diagram must not claim a standalone Product Tag CRUD screen or hard-delete behavior. Tags are assigned from the product editor, and product visibility is changed through activation/deactivation.

### Manage Orders

Includes:

- View Order Details
- Update Order Status

### Manage Customers

Includes:

- View Customer Details
- Suspend / Reactivate Customer

### Manage Content

Includes:

- Create / Edit / Publish Blog Posts
- Review Contact Messages
- Update Contact Message Status
- Manage Newsletter Subscriber Status

### Configure Store Operations

Includes:

- Configure Shipping Methods
- Manage Promotions
- Configure SePay Settings

Admin mutations are audit-recorded by the application, but `View Audit History` is excluded because the current project has no Admin page that exposes the audit table.

## Payment Integration use cases

Associated with `SePay`:

- Process Bank Transfer Webhook

The webhook use case includes:

- Authenticate & Validate Webhook
- Match Order & Verify Amount
- Update Payment & Order Status

The connector must not run from SePay directly to `View Own Order & Payment Status`. SePay changes system state through the webhook; the Customer later reads that state from Order Details.

## UML conventions

- Solid lines represent actor associations.
- A hollow-triangle generalization arrow points from `Authenticated Customer` to `Visitor / Guest`.
- A dashed `<<include>>` arrow points from the base use case to the required included use case.
- A dashed `<<extend>>` arrow points from the optional extension to its base use case.
- Use `include` only for required subflows and `extend` only for optional behavior.
- Actors stay outside the system boundary; every use case stays inside it.

## Deliverables

- A standalone HTML artifact with inline SVG for lossless zoom and inspection.
- A high-resolution PNG export suitable for reports and presentations.
- An SVG export when the selected renderer supports it reliably.
- A concise validation receipt covering actor count, use-case count, system-boundary count, relationship semantics, runtime errors, and visual inspection.

## Acceptance criteria

- All labels are in English.
- Exactly four actors are visible: Visitor / Guest, Authenticated Customer, Admin, and SePay.
- Exactly one Lumenora system boundary is visible.
- Cart and Wishlist are visibly available to Visitor / Guest.
- Checkout visibly requires an authenticated, profile-complete Customer.
- SePay connects only to the bank-transfer webhook flow.
- Admin capabilities match the current Dashboard, Products, Orders, Customers, Content, and Settings modules.
- No unsupported standalone Tag management, generic Site Settings, guest Checkout, or Admin audit-history page is shown.
- No connector crosses an unrelated ellipse, actor, label, or legend.
- Text remains readable at full-image view and at 100% report-page zoom.
- The PNG has no clipped content and no horizontal or vertical overflow.
