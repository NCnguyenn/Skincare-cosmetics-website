# Lumenora Wireframe Component Analysis

Component inventory for each User wireframe generated for Assignment 2 / P5.  
Position values are approximate desktop layout references (top → bottom, left → right).

---

## Shared chrome (most storefront pages)

| Section | Component | Position | Purpose | Interaction |
|---------|-----------|----------|---------|-------------|
| Announcement | Promo bar | Top full width | Site-wide message | Informational |
| Header | Language selector | Top left | Locale display | Optional switch |
| Header | Logo LUMENORA | Top center | Brand identity | Link to home |
| Header | Search icon | Top right | Open product search | Click |
| Header | Wishlist icon | Top right | Saved items | Navigate to wishlist |
| Header | Cart icon | Top right | Cart access | Navigate to cart |
| Header | Account icon | Top right | Auth / profile | Login or profile |
| Nav row | Home / Shop All / Quiz / Blog | Below logo | Primary navigation | Clickable links |
| Newsletter | Email input | Near footer | Capture email | Text input |
| Newsletter | Subscribe button | Near footer | Submit email | Click / submit |
| Footer | Shop / Edit / Care / About columns | Bottom | Secondary navigation | Links |
| Footer | Legal links | Bottom bar | Terms / Privacy / Accessibility | Links |
| Footer | Social icons | Bottom bar | Social presence | External links |

---

## Home (`index` / `home`)

| Section | Component | Position | Purpose | Interaction |
|---------|-----------|----------|---------|-------------|
| Hero | Hero image placeholder | Top main | Campaign visual | Static / decorative |
| Hero | Headline | Over/near hero | Brand message | Static |
| Hero | Shop the Edit button | Hero CTAs | Enter catalog | Navigate shop |
| Hero | Take the Quiz button | Hero CTAs | Personalization | Navigate quiz |
| Brands | Brand marquee chips | Below hero | Discover brands | Filter shop by brand |
| Best sellers | Product cards (×4) | Mid page | Highlight top products | Open product / add to bag |
| Product card | Product image placeholder | Card top | Visual stand-in | Open product |
| Product card | Name / rating / price | Card body | Key product info | Read |
| Product card | Add to Bag | Card bottom | Commerce action | Click |
| Product card | Wishlist heart | Card meta | Save product | Toggle |
| Cover story | Editorial image + copy | Mid page | Content marketing | Read the Edit |
| Categories | Category cards ×3 | Mid-lower | SUNCARE / SKINCARE / BODYCARE | Filter catalog |
| Category products | Product grid ×8 | Below categories | Cross-category sampling | Open product |
| Ritual | Steps 01–03 | Lower mid | Education (Cleanse/Treat/Moisturize) | Informational |
| Community | Testimonial cards ×3 | Lower | Social proof | Read |
| Community | Trust badges | Right column | Brand values | Informational |

---

## Shop (`shop`)

| Section | Component | Position | Purpose | Interaction |
|---------|-----------|----------|---------|-------------|
| Intro | Page title + stats | Top content | Context + counts | Static |
| Intro | Shop banner image | Top right | Visual context | Static |
| Toolbar | Category tabs ALL/SKIN/BODY/SUN | Below intro | Category refine | Toggle filter |
| Toolbar | Sort dropdown | Toolbar right | Result ordering | Select |
| Toolbar | Filters button | Toolbar right | Open filter panel | Click |
| Grid | Product cards ×12 | Main | Browse catalog | Open / add |
| Pagination | Prev / numbers / Next | Below grid | Page through results | Click |

---

## Product (`product`)

| Section | Component | Position | Purpose | Interaction |
|---------|-----------|----------|---------|-------------|
| Breadcrumb | Path trail | Top | Location context | Navigate up |
| Gallery | Main product image | Left column | Primary visual | Zoom / view |
| Gallery | Thumbnails ×4 | Under main | Alternate views | Switch image |
| Info | Brand badge | Right top | Brand attribution | Static |
| Info | Product title | Right | Identify product | Static |
| Info | Star rating + review count | Right | Social proof | View reviews |
| Info | Price + stock badge | Right | Purchase readiness | Static |
| Info | Description snippet | Right | Short sell copy | Read |
| Info | Quantity stepper | Right | Choose quantity | +/- |
| Info | Add to Bag | Right | Add line item | Click |
| Info | Wishlist | Right | Save product | Toggle |
| Tabs | Description / Ingredients / How to use / Reviews | Below main | Deep product info | Tab switch |
| Related | Product cards ×4 | Bottom | Cross-sell | Open product |

---

## Cart (`cart`)

| Section | Component | Position | Purpose | Interaction |
|---------|-----------|----------|---------|-------------|
| Stepper | Steps 1–3 | Top | Checkout progress | Informational |
| Items table | Product row (image, name, price, qty, total) | Left | Edit cart lines | Qty / remove |
| Items table | Quantity stepper | Row | Change quantity | +/- |
| Actions | Continue shopping | Under table | Return to catalog | Navigate |
| Summary | Subtotal / shipping / tax | Right | Cost breakdown | Static |
| Summary | Promo code input + Apply | Right | Discount | Input + click |
| Summary | Grand total | Right | Payable amount | Static |
| Summary | Proceed to Checkout | Right primary | Next step | Navigate checkout |

---

## Checkout (`checkout`)

| Section | Component | Position | Purpose | Interaction |
|---------|-----------|----------|---------|-------------|
| Stepper | Step 2 active | Top | Progress | Informational |
| Contact | Email / phone fields | Left | Contact capture | Text input |
| Shipping | Name / address / province / district / notes | Left | Delivery data | Input / select |
| Payment | Radio: Card | Left | Payment choice | Select |
| Payment | Radio: SePay QR + QR placeholder | Left | Bank transfer | Select + scan |
| Payment | Radio: COD | Left | Cash payment | Select |
| Summary | Line items + totals | Right | Confirm order | Static |
| Summary | Place Order | Right primary | Submit order | Click / submit |

---

## Login (`login`)

| Section | Component | Position | Purpose | Interaction |
|---------|-----------|----------|---------|-------------|
| Brand panel | Login brand image placeholder | Left half | Brand immersion | Static |
| Form | Welcome title | Right | Context | Static |
| Form | Email field | Right | Credential | Text input |
| Form | Password field | Right | Credential | Text input (masked) |
| Form | Sign In button | Right | Authenticate | Submit |
| Form | Create account link | Below form | Registration path | Navigate register |

---

## Register (`register`)

| Section | Component | Position | Purpose | Interaction |
|---------|-----------|----------|---------|-------------|
| Brand panel | Register image placeholder | Left | Brand immersion | Static |
| Form | Full name / email / phone | Right | Identity | Text input |
| Form | Password / confirm password | Right | Credential setup | Text input |
| Form | Terms checkbox | Right | Consent | Toggle |
| Form | Create Account button | Right | Register | Submit |
| Form | Sign in link | Below | Existing users | Navigate login |

---

## Profile (`profile`)

| Section | Component | Position | Purpose | Interaction |
|---------|-----------|----------|---------|-------------|
| Sidebar | Avatar placeholder | Left | Identity | Static |
| Sidebar | Menu items (Info, Addresses, Orders, Wishlist, Preferences, Logout) | Left | Account sections | Navigate / switch panel |
| Panel | Upload photo control | Right | Change avatar | Upload |
| Panel | Profile fields (name, email, phone, DOB, skin type, gender) | Right | Edit profile | Input / select |
| Panel | Save Changes / Cancel | Right bottom | Persist or discard | Click |

---

## Profile setup (`profile-setup`)

| Section | Component | Position | Purpose | Interaction |
|---------|-----------|----------|---------|-------------|
| Stepper | Steps 1–3 | Top | Onboarding progress | Informational |
| Card | Skin type option cards ×4 | Center | Preference capture | Select one |
| Card | Concern checkboxes | Center | Multi-select needs | Toggle |
| Card | Back / Complete Profile | Bottom | Navigation | Click |

---

## Quiz (`quiz`)

| Section | Component | Position | Purpose | Interaction |
|---------|-----------|----------|---------|-------------|
| Progress | Question counter + bar | Top content | Progress | Informational |
| Question | Title + description | Center | Prompt | Read |
| Options | Option cards ×4 | Center grid | Answer choices | Select |
| Nav | Previous / Next Question | Bottom | Step through quiz | Click |

---

## Blog (`blog`)

| Section | Component | Position | Purpose | Interaction |
|---------|-----------|----------|---------|-------------|
| Hero | Featured article image + title | Top | Highlight story | Read article |
| Filters | Category pills + search | Below hero | Refine journal | Filter / search |
| Grid | Article cards (thumb, tag, title, excerpt, read) | Main | Browse posts | Open article |

---

## Article (`article`)

| Section | Component | Position | Purpose | Interaction |
|---------|-----------|----------|---------|-------------|
| Meta | Category, title, author/date | Top | Article identity | Static |
| Cover | Cover image placeholder | Below meta | Visual lead | Static |
| Body | Paragraphs, H2, tip box, steps | Left column | Content | Read |
| Body | Inline image placeholder | In body | Illustration | Static |
| Body | Share bar | Body bottom | Social share | Click |
| Sidebar | Table of contents | Right | Jump to sections | Anchor links |
| Sidebar | Related articles | Right | Discovery | Navigate |
| Sidebar | Promo card | Right | Commerce CTA | Shop |

---

## About (`about`)

| Section | Component | Position | Purpose | Interaction |
|---------|-----------|----------|---------|-------------|
| Hero | About banner + title | Top | Brand story entry | Static |
| Mission/Vision | Two-column text | Mid | Brand narrative | Read |
| Standards | Value cards ×4 | Mid | Differentiators | Read |
| Partners | Partner cards | Lower | Credibility | Read |

---

## Contact (`contact`)

| Section | Component | Position | Purpose | Interaction |
|---------|-----------|----------|---------|-------------|
| Header | Page title + intro | Top center | Context | Static |
| Info | Address / phone / email / hours / social cards | Left | Contact channels | Click links |
| Form | Name / email / subject / message | Right | Message capture | Text input |
| Form | Send Message | Right bottom | Submit inquiry | Submit |
| Map | Map / location placeholder | Below form row | Location visual | Static |

---

## Wishlist (`wishlist`)

| Section | Component | Position | Purpose | Interaction |
|---------|-----------|----------|---------|-------------|
| Header | Title + item count | Top | Context | Static |
| Grid | Saved product cards ×6 | Main | Review saved items | Open / add to bag |
| Actions | Continue shopping | Bottom left | Return to shop | Navigate |
| Actions | Clear wishlist | Bottom right | Bulk remove | Click |

---

## Order detail (`order-detail`)

| Section | Component | Position | Purpose | Interaction |
|---------|-----------|----------|---------|-------------|
| Header | Order ID + status badges | Top | Identify order | Static |
| Items | Line items with thumbnails | Left | Purchased products | Static |
| Timeline | Status history | Left lower | Fulfilment tracking | Read |
| Summary | Cost breakdown | Right | Money summary | Static |
| Address | Delivery address block | Right | Where shipped | Static |
| Actions | Download invoice / Reorder | Right | Post-purchase actions | Click |

---

## Order success (`order-success`)

| Section | Component | Position | Purpose | Interaction |
|---------|-----------|----------|---------|-------------|
| Stepper | Step 3 complete | Top | Flow complete | Static |
| Confirmation | Success icon + thank you | Center | Reassurance | Static |
| Summary | Order ID / date / payment / total | Center card | Receipt snapshot | Static |
| Address | Delivery summary | Center | Confirm ship-to | Static |
| Actions | View order / Continue shopping | Bottom | Next paths | Navigate |

---

## 404 (`404`)

| Section | Component | Position | Purpose | Interaction |
|---------|-----------|----------|---------|-------------|
| Content | Error label + headline | Center | Explain missing page | Static |
| Content | Description | Center | Guidance | Static |
| Actions | Return Home | Center | Recovery | Navigate home |
| Actions | Browse Shop | Center | Recovery | Navigate shop |

---

## Notes for P5 report

1. Components listed are **structural** (wireframe level), not pixel-perfect UI kit tokens.
2. Shared header/footer appear on essentially all User pages in this set.
3. Image areas always use **placeholder + diagonal X** in the PNG wireframes.
4. No Admin-only components are included (no Admin mockups in input).
