# Lumenora Use Case Presentation Image Design

## Goal

Create a presentation-ready English use case overview for the Lumenora e-commerce system. The result must be generated directly with the image-generation capability, using the supplied legacy diagram only as a visual-layout reference. Do not create the diagram with PlantUML, Mermaid, SVG, HTML, or other diagram-generating code.

## Intended Use

- 16:9 presentation slide and project-report illustration.
- Legible when displayed on a classroom projector or laptop screen.
- A high-level UML overview rather than a CRUD-level implementation diagram.

## Visual Direction

- Wide 16:9 landscape canvas.
- Warm ivory or near-white background.
- Large navy system boundary and title: `Lumenora E-Commerce System - Use Case Overview`.
- Five clearly separated, lightly tinted functional domains with thin dashed borders.
- Clean UML stick-figure actors outside the system boundary.
- White elliptical use cases with domain-colored outlines.
- Thin black association lines, dashed dependency arrows, and minimal line crossings.
- Compact UML legend in the lower-right corner.
- No 3D effects, decorative illustrations, gradients that reduce contrast, logos, or watermarks.

## Actors

- `Guest` on the upper-left.
- `Authenticated Customer` on the lower-left.
- `Admin` on the upper-right.
- `SePay` on the lower-right.
- `Authenticated Customer` specializes `Guest` through actor generalization.

## Functional Domains and Exact Use Case Labels

### 1. Discovery & Content

- `Browse / Search Products`
- `View Product Details`
- `Take Skin Quiz`
- `View Personalized Recommendations`
- `Manage Wishlist`
- `Read Blog Articles`
- `Contact / Subscribe`
- `Register`
- `Sign In`

### 2. Shopping & Checkout

- `Manage Cart`
- `Checkout`
- `Apply Promotion Code`
- `Select Delivery Address`
- `Select Shipping Method`
- `Select Payment Method`
- `Place Order`

### 3. Customer Account & Orders

- `Manage Profile & Addresses`
- `View / Track Orders`
- `Sign Out`

### 4. Admin Management

- `View Dashboard`
- `Manage Catalog & Taxonomy`
- `Manage Orders`
- `Manage Customers`
- `Manage Content & Inquiries`
- `Configure Shipping, Promotions & SePay`
- `Admin Sign Out`

### 5. Payment Integration

- `Reconcile Bank Transfer Payment`

## UML Relationships

- `Take Skin Quiz` includes `View Personalized Recommendations`.
- `Apply Promotion Code` extends `Checkout`.
- `Checkout` includes `Select Delivery Address`.
- `Checkout` includes `Select Shipping Method`.
- `Checkout` includes `Select Payment Method`.
- `Checkout` includes `Place Order`.
- `SePay` is associated with `Reconcile Bank Transfer Payment`.
- Use association lines from each actor only to the high-level use cases that actor initiates.
- Do not use `include` as a generic decomposition relationship for cart, catalog, or CRUD operations.

## Business Notes

Use at most two small pale-yellow notes:

- `Cart and Wishlist are browser-local.`
- `Checkout requires an authenticated customer, completed profile, and non-empty cart.`

## Accuracy and Quality Constraints

- Every visible label must be in English and spelled exactly as specified.
- Avoid duplicate use cases, malformed UML arrows, orphaned labels, and lines that terminate on domain boxes.
- All actors, use cases, domain titles, relationship stereotypes, and legend entries must remain legible.
- The image should resemble the supplied legacy diagram in overall organization, while being materially cleaner and less dense.
- If the first generation contains text errors or illegible labels, iterate once with a targeted correction while preserving the approved composition.

## Delivery

- Generate with the built-in image-generation tool in infographic/diagram mode.
- Use the supplied legacy diagram as a composition and styling reference, not as an edit target whose incorrect UML must be preserved.
- Render the final image inline and report whether the built-in image-generation mode was used.
