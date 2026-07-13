# Lumenora — Premium Visual Direction

**Role:** Brand strategy × Art direction × UI/UX × E-commerce conversion  
**Date:** 2026-07-13  
**Stack context:** PHP multi-page (Bootstrap 5 + `css/custom.css` + Cormorant Garamond / Manrope)  
**Brand promise:** An elegant art magazine about cosmetics — that also sells, clearly and trustworthily.

---

## North Star

Lumenora should feel like **opening a bound beauty magazine** (issue cover, pull quotes, chapter spreads, folio lines) while behaving like a **serious skincare retailer** (price, stock signals, filters, cart math, checkout confidence).

**Not:** spa brochure, K-beauty TikTok storefront, purple-SaaS template, or “luxury” made of gold foil and serif shouting.  
**Yes:** curated light, paper surfaces, product as object of desire, quiet confidence, human editorial judgment.

**Human-designer test (pass/fail):** If you remove the logo, would someone still believe a real art director art-directed this — or would it look like Midjourney “luxury skincare website”?

---

## Shared Guardrails (all three directions)

### Always keep (commerce truth)
- Price always visible, never decorative
- Sale = original + sale + % off in one line (no mystery discounts)
- Primary CTA hierarchy: **Add to Cart / Checkout** louder than **Wishlist / Share**
- Trust near money: shipping note, returns, secure checkout, real ratings
- Filters and sort legible on Shop; search results never “pretty empty”
- Cart line items scannable; totals sticky on mobile
- Checkout is calm, linear, low ornament

### Always kill (AI / fake-luxury tells)
- Purple gradients, neon glows, blob meshes, glassmorphism panels
- Floating abstract shapes “for interest”
- Excessive `rounded-2xl` / pill-everything
- Soft multi-layer drop shadows on every card
- Stock “woman touching face in white bathroom” without brand specificity
- Gold foil + marble + “Indulge in radiance” copy
- Emoji chips, confetti, bounce-everywhere microinteractions
- Inter / Poppins / Montserrat as “premium” body fonts
- Identical 3-column feature grids with icon-in-circle

### Photography rule (all directions)
Product is hero. Skin is context. Light is the brand.  
Prefer: controlled still-life, soft directional light, real texture (cream, glass, water, paper).  
Avoid: beauty filter skin, over-retouched glow, identical 45° bottle on seamless gray.

---

# Direction 1 — “Quiet Issue”

### Mood and personality
A **literary beauty quarterly**. Restrained, intelligent, slightly intimate. Feels like *Kinfolk* met a formulary lab and decided to sell only what it would put on the cover. Calm authority. No shouting. Editorial rhythm: cover → essay → shoppable edit → ritual → correspondence (blog).

Personality keywords: *composed, luminous, selective, trustworthy, paper-soft.*

This is the closest evolution of Lumenora’s current system — but **hardened**: less glass, less radius, more type discipline, more magazine architecture.

### Color palette

| Role | Name | Hex | Use |
|------|------|-----|-----|
| Page | Warm paper | `#FDFBF7` | Body background |
| Surface | Cream board | `#F5F0EA` | Hero panels, alternate sections |
| Ink | Soft charcoal | `#1C1A17` | Body text, UI chrome |
| Ink muted | Stone | `#8A847C` | Meta, captions, placeholders |
| Accent botanical | Olive leaf | `#5F6F52` | Links, active filters, success-adjacent |
| Accent clay | Rose clay | `#A66B5B` | Sale, secondary emphasis, pull quotes |
| Accent gold (rare) | Quiet brass | `#B08D57` | Stars only — never large fills |
| Line | Hairline ink | `rgba(28,26,23,0.10)` | Rules, dividers |
| Inverse | Deep umber | `#2A2622` | Footer, dark editorial bands |
| Alert | Ink red | `#8F3E32` | Errors, low stock (sparingly) |

**Ratio:** 70% paper/cream · 20% charcoal type · 8% olive · 2% clay. Gold never above ~1%.

### Typography direction
- **Display:** Cormorant Garamond — large, slightly tight tracking on display (−0.02em), generous on small caps eyebrows
- **Body / UI:** Manrope 400/500/600 — never 800 if it looks “tech”
- **Display scale:** Cover H1 ~ clamp(3.2rem, 6vw, 5.5rem), section H2 ~ 2.4–3rem, product title 1.05–1.2rem (not competing with section titles)
- **Eyebrows:** 10–11px, uppercase, letter-spacing 0.18–0.22em, Manrope 600
- **Price:** Manrope 600, tabular-ish spacing; sale price clay or charcoal, struck original muted
- **Never:** italic body paragraphs longer than 2 lines; never all-caps product names

### Spacing and layout principles
- **Section padding:** 5–8rem vertical desktop; 3.5–5rem mobile
- **Grid:** 12-col mental model; content max ~1320px; magazine spreads can break full-bleed
- **Asymmetry on purpose:** 5/7 or 4/8 splits for hero and about; product grids stay even (2 / 3 / 4)
- **Rules over cards:** Prefer hairline dividers and paper bands over boxed modules
- **Radius:** Images 0–4px; buttons 0–2px; pills only for true chips (skin type, SPF)
- **Whitespace is editorial silence** — don’t fill with secondary CTAs

### Homepage hero concept
**Cover spread, not banner.**

- Full-bleed or near-bleed still: one quiet cover image (profile/light/product still — not collage)
- Left or overlaid masthead block:
  - Eyebrow: `Lumenora / Vol. 03 · Quiet Ritual`
  - H1: *Skin, edited with light.* (keep poetic, one line break max)
  - Lede: 2 sentences max — benefit + store invitation
  - CTAs: solid charcoal `Shop the Edit` + text link `Find your routine` (quiz)
- Right or bottom **issue panel** (small, typeset like TOC): issue themes, 3 product links, “From $xx”
- No carousel. No autoplay video. One cover, one story.

### Shop page design
**Chapter, not catalog dump.**

- Top: thin issue bar + large title `Shop` + one-line edit description
- **Filters:** left column desktop (sticky), horizontal chip strip mobile; olive active state with underline, not filled purple pills
- **Toolbar:** result count · sort · optional view density (comfortable / dense)
- **Grid:** 3-col desktop / 2-col tablet / 2-col mobile (dense) — cards aligned, equal media ratio 4:5
- Optional **collection covers** as full-width chapter openers between categories (Suncare, Lip Care) — 1 image + short essay + “Shop chapter”
- Empty state: typeset, not sad illustration

### Product card design
**Object plate + commerce line.**

```
┌─────────────────────┐
│  [4:5 product plate]│  ← no glass heart blob; heart is thin outline top-right
│  badge: NEW / SALE  │  ← small corner typography, not sticker explosion
├─────────────────────┤
│  SKINCARE · OILY    │  ← 10px eyebrow
│  ★★★★★ 4.8 (124)   │  ← brass stars, muted count
│  Product Name       │  ← serif or medium sans, 2-line clamp
│  $28  $34  −18%     │  ← always clear
│  [ ADD TO CART ]    │  ← full-width charcoal bar, 11px tracking
└─────────────────────┘
```

- Hover: image scale 1.03 only (700ms ease); border hairline darkens slightly  
- No floating shadow lift theater  
- Quick view optional desktop-only overlay text, not glass pill

### Product detail page layout
**Spread + buy rail.**

- Desktop: gallery 55% | buy column 45% sticky  
- Gallery: large hero + row of thumbs; optional “texture macro” as last image  
- Buy column order:
  1. Breadcrumb  
  2. Brand/category eyebrow  
  3. Product name (serif, ~2rem)  
  4. Rating + review jump link  
  5. Price block (sale logic)  
  6. 2-line promise  
  7. Size/variant if any  
  8. Qty + **Add to Cart** (primary) + Wishlist (secondary icon)  
  9. Trust strip: free ship threshold · returns · authenticity  
  10. Accordion: Ingredients · How to use · Shipping  
- Below fold: “Complete the ritual” (3 related), then long-form editorial if exists  
- No giant floating “Buy now” chat bubble

### Cart and checkout UX style
**Quiet desk, not boutique chaos.**

- Cart: two-column desktop — lines left, summary right sticky  
- Line: thumb 72×90 · name · variant · unit price · qty stepper · remove text link  
- Summary: subtotal, shipping estimate, discount, **total in serif or heavy sans**  
- Checkout: single column max 640px feel, steps as text (`1 Information — 2 Shipping — 3 Payment`) not circus stepper  
- Forms: 1px charcoal-20 borders, 0 radius, labels above, errors ink-red inline  
- Payment / place order button: full width charcoal, high contrast  
- Zero magazine flourishes after “Place order” — confirmation page may return to editorial calm

### Blog / article visual style
- Index: one featured large story + list of essays with date, category, 1-line deck  
- Article: measure ~65–72ch, serif drop cap optional once, pull quotes in clay italic  
- Inline product callout: thin border, product thumb, price, “Add” — never banner ad energy  
- End: “Related reading” + “Shop this story”

### Buttons, forms, badges, navigation
| Element | Spec |
|---------|------|
| Primary btn | `#1C1A17` fill, `#FDFBF7` text, 0 radius, 12–14px uppercase tracking 0.14em, py 0.9–1.1rem |
| Secondary btn | transparent, 1px charcoal border, fill on hover |
| Ghost / text | underline offset 4px on hover |
| Inputs | h ~48px, border 1px `rgba(28,26,23,0.15)`, focus border olive or charcoal |
| Badges | 9–10px uppercase; SALE clay text or soft clay-10 bg; NEW olive; BEST outline only |
| Nav | Centered wordmark; links Manrope 12–13px; scrolled header paper 92% opacity **without heavy blur glass** (blur ≤8px or none) |
| Footer | Dark umber band, 4-col links, newsletter single field |

### Image direction and photography style
- Soft north light / window light; warm neutrals  
- Products on paper, linen, ceramic — not pure infinity white  
- Occasional human: hands, collarbone, wet skin — never stock smile  
- Grain subtle (you already have body grain at ~2.5% — keep it)  
- Crop for magazine covers: negative space for type

### Microcopy tone
Measured, adult, slightly literary. Never cutesy.

- Hero: “Skin, edited with light.”  
- CTA: “Shop the Edit” / “Add to ritual” (use “cart” at decision points: “Add to Cart”)  
- Empty cart: “Your edit is empty. Start with a cleanser or SPF.”  
- Error: “We couldn’t place that order. Check the card details and try again.”  
- Success: “Order confirmed. Your ritual is on its way.”

Avoid: “Yaaas,” “glow up,” “slay,” “indulge your skin journey.”

### What to avoid
- Glassmorphism wishlist orbs  
- Multi-badge sticker piles  
- Rounded soft-UI product cards  
- Overuse of sage green large backgrounds  
- Parallax that makes text unreadable  
- Folio strips between *every* section (use between major acts only)

---

# Direction 2 — “Atelier Noir”

### Mood and personality
A **high-fashion beauty studio**. Think *Vogue Beauty* × contemporary fragrance house. Confident, graphic, nocturnal polish by day. More contrast, more crop drama, more “fashion week backstage” energy — still skincare-first, not makeup carnival.

Personality keywords: *sharp, glamorous, modern, decisive, cinematic.*

Best if Lumenora wants to feel younger, more “desire,” less “wellness retreat.”

### Color palette

| Role | Name | Hex | Use |
|------|------|-----|-----|
| Page | Gallery white | `#F7F5F2` | Background |
| Ink | True black-warm | `#12100E` | Type, frames |
| Accent | Oxblood | `#6E2F2A` | Primary CTA, sale |
| Accent 2 | Bone | `#E8E2D9` | Alternate bands |
| Accent 3 | Steel blue (rare) | `#2C3E55` | Links in long text only |
| Gold | Champagne | `#C4A574` | Stars, limited edition |
| Surface dark | Night | `#1A1816` | Hero reverse, footer |
| Muted | Ash | `#6F6A64` | Meta |

**Ratio:** High contrast black/white with oxblood punctuation. Green is **out**.

### Typography direction
- **Display:** Playfair Display or keep Cormorant but **heavier contrast sizes** (display 6rem+, aggressive crop)  
- **Body:** Neue Haas / Manrope / Suisse-like — Manrope OK if tracking tightened  
- **Logo lockup:** Wide tracking wordmark, all caps optional for logo only  
- Big numbers for issue volumes and prices on dark panels  
- Section titles can run full-bleed, overlapping imagery (carefully)

### Spacing and layout principles
- Tighter product grids, larger hero type  
- Hard left alignment more often; less centered “spa calm”  
- Thick rules (2px) as graphic devices  
- Radius: **0** almost everywhere  
- Dark/light banding: white → bone → night → white

### Homepage hero concept
- **Full-bleed monochrome or low-color portrait/still**, large serif headline over image with strong scrim only under text  
- Kicker: `THE BEAUTY ISSUE · 07`  
- Dual CTA: oxblood solid + white outline  
- Marquee or single thin ticker of categories (not emoji): `CLEANSE — TREAT — SEAL — PROTECT`  
- Below: 3 “cover story” product tiles with oversized type, not equal cards

### Shop page design
- Black thin header bar with count: `48 products`  
- Filters as vertical type list with oxblood active underline  
- Grid 4-col desktop aggressive; hover reveals white “+ CART” bar  
- Collection headers: full-bleed dark with white serif title

### Product card design
- Sharp frame, 3:4 or 4:5  
- Name in uppercase 11px tracking optional for fashion feel OR title case serif — pick one, don’t mix  
- Price bottom-left; heart bottom-right or top  
- Sale: oxblood “−20%” top-left bar  
- Hover: invert info strip to black

### Product detail page layout
- Gallery full-bleed left edge (break container)  
- Buy column on bone panel  
- Large oxblood ATC  
- “Editor’s note” block in italic serif under description  
- Social proof as pull quote from review, not star soup only

### Cart and checkout UX style
- Stark, high contrast, almost Swiss  
- Summary panel night background, white type, oxblood place-order  
- Progress as numbered black circles  
- Feels like fashion e-comm (SSENSE energy) not spa

### Blog / article visual style
- Cover stories with huge titles  
- Black rules, bylines uppercase  
- Photography heavy; short decks  
- More opinionated headlines (“Why SPF is the only glam that matters”)

### Buttons, forms, badges, navigation
- Primary: oxblood, 0 radius, uppercase  
- Secondary: black outline  
- Nav: black wordmark, sparse links, cart count in oxblood  
- Forms: black focus ring 1px  
- Badges: black or oxblood rectangles, no pills

### Image direction and photography style
- Harder light, shadow play, studio floors  
- Black seamless or concrete  
- Models with attitude; product as fashion object  
- Film contrast, less cream softness

### Microcopy tone
Direct, stylish, slightly cool.

- “Add to bag”  
- “Sold out — notify me”  
- “The edit just got sharper.”  
- Less poetry, more command.

### What to avoid
- Soft sage wellness  
- Rounded everything  
- Pastel gradients  
- Over-feminine script fonts  
- Losing skincare trust (always keep ingredients/shipping clarity — fashion without substance kills conversion for skincare)

### Risk for Lumenora
Strong brand — but **fights** existing cream/olive system and demo botanical catalog. Higher rewrite cost. Can feel cold for barrier-repair / gentle K-beauty assortment.

---

# Direction 3 — “Ceramic Light”

### Mood and personality
A **sensorial apothecary of light**. Porcelain, milk glass, morning water, slow rituals. Closer to physical boutique: you can almost smell citrus-neroli and feel cool ceramic. Warm, intimate, tactile — still refined, never rustic farmhouse.

Personality keywords: *tactile, gentle, luminous, intimate, restorative.*

Best if Lumenora wants maximum “skin feel” and giftability (lip care, body, suncare summers).

### Color palette

| Role | Name | Hex | Use |
|------|------|-----|-----|
| Page | Milk | `#FBF8F4` | Background |
| Clay soft | Bisque | `#EBD8C8` | Sections, cards subtle |
| Blush | Petal | `#D4A59A` | Accents, sale soft |
| Sage mist | Pale leaf | `#A8B5A0` | Secondary accent |
| Ink | Warm stone | `#2E2A26` | Text |
| Deep | Espresso | `#3D342C` | Footer / dark |
| Highlight | Candle | `#E8C9A0` | Rare warmth |
| Line | Soft rule | `rgba(46,42,38,0.08)` | Dividers |

**Ratio:** Milk + bisque dominate; blush and sage as whispers. Lower contrast than Noir; higher warmth than Quiet Issue.

### Typography direction
- **Display:** Cormorant Garamond *italic* used more for emotion  
- **Body:** Manrope or Source Serif for long journal entries  
- Slightly larger body (16px), line-height 1.75  
- Softer hierarchy — less magazine “issue,” more journal

### Spacing and layout principles
- More rounded only where material suggests: ceramic-like 8–12px on image wells — **not** 24px SaaS cards  
- Generous gaps; fewer items per row (3 max desktop often)  
- Horizontal “ritual steps” layouts  
- Soft section transitions (tone on tone), fewer hard dark bands

### Homepage hero concept
- Split: left cream still-life (jar + water + linen), right type  
- H1: *Morning light, bottle by bottle.*  
- Supporting: short ritual promise + primary Shop + secondary “Build a routine”  
- Trust row under hero: clean ingredients · skin types · free returns (text, not icon circus)

### Shop page design
- Warm filter chips (bisque fill when active)  
- Cards sit on milk with subtle bisque image well  
- Category chapters as soft full-width washes with pottery/still images  
- Sorting language: “Featured,” “Ritual order,” “Price”

### Product card design
- Image in soft bisque well (not white cutout only)  
- Rounded 8px media only  
- Name serif, price below, soft blush for sale %  
- ATC: espresso fill or outline → fill  
- Heart: simple, no glass

### Product detail page layout
- Lifestyle + packshot gallery mixed  
- “How it feels” sensory bullets (texture, scent family, finish) above ingredients  
- ATC sticky mobile bar with price  
- Reviews as short letters (“notes from skin”) with skin type tags

### Cart and checkout UX style
- Friendly calm; progress as text  
- Soft surfaces but **sharp readability** for totals  
- Encouragement microcopy once: “You’re $12 from free shipping” — progress bar thin espresso  
- Avoid playfulness that reduces trust at payment

### Blog / article visual style
- Journal aesthetic: date stamps, reading time, warm paper article bg  
- Inline illustrations optional (line botanical, 1-color)  
- Softer pull quotes in blush

### Buttons, forms, badges, navigation
- Primary: espresso `#3D342C`  
- Secondary: blush outline  
- Inputs: softer borders, 4–6px radius max  
- Nav: warmer scrolled state, no heavy blur  
- Badges: “New” sage-mist text; “Sale” blush text

### Image direction and photography style
- Morning window light, condensation, cream swirls, hands applying balm  
- Props: ceramic, stone, glass, water — never marble cliché slabs with gold  
- Skin real: texture OK, pores OK, no plastic perfection

### Microcopy tone
Warm, sensory, second-person soft.

- “Add to your shelf”  
- “A lighter finish for humid days.”  
- “We’ll hold your place in line.” (stock)  
- Still avoid wellness clichés: no “holistic glow journey.”

### What to avoid
- Becoming Aesop clone (too brown, too sterile typography)  
- Cottagecore / dried flowers overload  
- Too-low contrast (accessibility fails)  
- Soft UI that hides price and stock  
- Pastel candy K-beauty chaos

### Risk for Lumenora
Beautiful and conversion-friendly for gifts — but **less “art magazine”**, more “boutique journal.” Can drift into generic clean-girl if not art-directed tightly.

---

# Recommendation: Ship Direction 1 — “Quiet Issue”

## Why this is the strongest fit for Lumenora

1. **Name + existing system alignment**  
   Lumenora already lives in paper, Cormorant, olive/clay, folio strips, “Quiet Ritual Issue,” product-as-cover-star. Direction 1 **edits the magazine you already opened** instead of throwing out the issue.

2. **Magazine × store tension solved correctly**  
   Quiet Issue keeps editorial architecture (cover, folio, pull quote, chapters) while mandating commerce clarity (price hierarchy, sharp ATC, sober checkout). Atelier Noir wins fashion desire but can chill trust for barrier care. Ceramic Light wins softness but softens the “art magazine” brief.

3. **Assortment fit**  
   Catalog is botanical / K-beauty / suncare / lip / body — gentle actives, not couture fragrance. Olive + clay + paper reads as **formulation intelligence**, not nightclub glam.

4. **Implementation realism**  
   Tokens in `css/custom.css` already map (~paper, charcoal, primary olive, secondary clay). Direction 1 is a **disciplined redesign**: kill glass, reduce radius, tighten type, unify cards, elevate PDP/cart — not a full brand transplant.

5. **Human-designer edge over AI sludge**  
   Quiet Issue’s signature is **restraint and typesetting**, not effects. AI sites over-decorate; this direction wins by **what you refuse to add**.

### How to make Quiet Issue unmistakably non-AI (non-negotiables)

| Do | Don’t |
|----|--------|
| 0–4px radius on commerce UI | 16–24px soft cards everywhere |
| Hairline rules + paper bands | Glass panels and glow |
| One cover image, typeset | Collage hero + floating shapes |
| Charcoal ATC bars | Gradient buttons |
| Folio between major acts only | Decorative lines spam |
| Real product light & texture | Generic bathroom stock |
| Clay for sale/emphasis only | Gold luxury overload |
| Checkout almost Swiss-plain | Editorial flourishes on payment |

### Optional “studio salt” from Direction 2
Borrow **only**: sharper zero-radius buttons, stronger black ATC, occasional full-bleed dark band for events (Summer Suncare). Do not borrow oxblood-as-primary or 4-col aggressive fashion grid.

### Optional “warmth” from Direction 3
Borrow **only**: sensory one-liners on PDP (“gel-cream, no film”), morning-light photography direction. Do not borrow low-contrast bisque-on-milk for body text.

---

# Practical UI Redesign Checklist  
## For a coding agent (existing PHP project)

**Primary files:** `css/custom.css`, `header.php`, `footer.php`, `index.php`, `shop.php`, `product.php`, `cart.php`, `checkout.php`, `blog.php`, `article.php`, `about.php`, `contact.php`, `login.php`, `register.php`, `wishlist.php`, `profile.php`, `partials/product-card.php`, `partials/breadcrumb.php`, `js/main.js`  
**Do not:** invent new frameworks; stay Bootstrap 5 + custom CSS.  
**Do:** implement Quiet Issue tokens and components; screenshot key pages after.

---

## A. Design tokens & global foundation

- [ ] **A1.** In `:root`, lock Quiet Issue palette exactly (paper `#FDFBF7`, cream `#F5F0EA`, charcoal `#1C1A17`, olive `#5F6F52`, clay `#A66B5B`, brass `#B08D57`, umber `#2A2622`, muted `#8A847C`). Deprecate unused coral/ink-blue if they create noise — or map them only to rare semantic uses.
- [ ] **A2.** Set radii: `--radius-commerce: 0` (buttons, inputs, badges); `--radius-media: 2px` (images); remove reliance on `--radius-xl` / large pills except true chips.
- [ ] **A3.** Shadows: only `--shadow-sm` for dropdowns/modals; **remove hover lift shadows** on product cards.
- [ ] **A4.** Hairlines: standardize `--hairline` / `--hairline-strong`; use for cards instead of heavy borders.
- [ ] **A5.** Body grain overlay: keep ≤ 0.03 opacity; ensure it doesn’t kill text contrast.
- [ ] **A6.** Dark mode tokens: keep parity, but **light mode is brand-primary**; don’t invert editorial photography.
- [ ] **A7.** Typography tokens: display Cormorant, body Manrope; document sizes for H1/H2/H3/body/small/eyebrow/price in comments at top of `custom.css`.
- [ ] **A8.** Kill decorative blur: header scrolled state max `backdrop-filter: blur(8px)` or solid `rgba(253,251,247,0.96)` — no frosted glass cards.

## B. Navigation, header, footer

- [ ] **B1.** `header.php`: unscrolled = transparent over hero; scrolled = paper bar, thinner padding, logo smaller, nav visible desktop.
- [ ] **B2.** Wordmark: Cormorant, consistent size tokens; no glow.
- [ ] **B3.** Nav links: Manrope ~12–13px; active state = charcoal + thin underline, not colored pill.
- [ ] **B4.** Icons: search, wishlist, cart, account — 1px optical alignment; cart count badge = charcoal or clay disc with white number (small).
- [ ] **B5.** Mobile drawer: paper bg, large type links, no gradient; focus trap retained.
- [ ] **B6.** Footer: umber/dark surface; 4 columns + newsletter; hairline separators; no giant social orbs.

## C. Shared components (buttons, forms, badges)

- [ ] **C1.** `.btn-premium` / primary: charcoal fill, 0 radius, uppercase tracking ~0.14em, hover olive or charcoal-soft — **not** gradient.
- [ ] **C2.** Outline buttons: 1px charcoal, hover fill charcoal.
- [ ] **C3.** Form controls sitewide (login, register, contact, checkout, profile): height ~48px, 0 radius, label above, error `#8F3E32` text.
- [ ] **C4.** Badges in `partials/product-card.php`: single horizontal stack max 2 visible + “Sale”; style as typography chips not candy stickers; brass only for star badge.
- [ ] **C5.** Wishlist heart: transparent or paper circle **without** glassmorphism; filled clay/charcoal when active.
- [ ] **C6.** Toasts: paper + hairline + charcoal text; success uses olive text, not green neon.

## D. Product card (single source of truth)

- [ ] **D1.** Unify homepage cards (`.qam-unified-card` / conveyor) and shop cards (`.product-card`) to **one visual language** even if class names differ.
- [ ] **D2.** Media aspect-ratio `4 / 5`; `object-fit: cover`; hover scale `1.03` @ ~700ms; no shadow bounce.
- [ ] **D3.** Info order: category eyebrow → rating → title (2-line clamp) → price row → ATC.
- [ ] **D4.** Price row: sale price strong; original `del` muted; `−%` in clay.
- [ ] **D5.** ATC: full-width charcoal bar attached to card bottom (or immediately under info); label `ADD TO CART`.
- [ ] **D6.** Remove glass quick-view pills; if quick view kept, use solid paper button + charcoal type.
- [ ] **D7.** Ensure `partials/product-card.php` matches shop; homepage includes same price/sale logic.

## E. Homepage (`index.php`)

- [ ] **E1.** Hero = single cover composition; keep issue kicker + H1 + lede + 2 CTAs + issue panel; no extra blobs.
- [ ] **E2.** Folio strips: only between major acts (max ~4–5), not every block.
- [ ] **E3.** Pull quote: clay italic Cormorant; short; no emoji.
- [ ] **E4.** Suncare/event band: may use darker full-bleed image; CTA solid, chips without emoji (text only).
- [ ] **E5.** Best sellers conveyor: pause on hover; cards = unified Quiet Issue card; no uneven heights.
- [ ] **E6.** Ritual / editorial sections: 5/7 image-type split; serif titles; one CTA max per section.
- [ ] **E7.** Reviews: quote-led, name + skin type; stars brass; avoid fake carousel chrome.
- [ ] **E8.** Newsletter: simple field + charcoal submit; hairline container; no gradient box.

## F. Shop (`shop.php`)

- [ ] **F1.** Page title + short edit lede; result count visible.
- [ ] **F2.** Filters: sticky desktop; olive/charcoal active underline; clear-all link.
- [ ] **F3.** Sort select: quiet native or custom matching forms.
- [ ] **F4.** Grid gaps consistent; collection chapter openers if collections exist (lip, suncare).
- [ ] **F5.** Pagination or infinite: typeset, not big rounded Bootstrap default — restyle.
- [ ] **F6.** Empty/filter-zero state: editorial sentence + reset filters CTA.

## G. Product detail (`product.php`)

- [ ] **G1.** Layout: gallery + sticky buy column desktop; stack mobile.
- [ ] **G2.** Buy column order per Quiet Issue spec (name, rating, price, promise, qty, ATC, trust, accordions).
- [ ] **G3.** ATC primary full width; wishlist secondary.
- [ ] **G4.** Trust strip under ATC (shipping / returns / authentic) in 11–12px muted.
- [ ] **G5.** Related “Complete the ritual” = 3–4 unified cards.
- [ ] **G6.** Breadcrumb partial: small caps / small type, hairline separation.

## H. Cart, checkout, order success

- [ ] **H1.** `cart.php`: line items scannable; qty steppers quiet; summary sticky; total emphasized.
- [ ] **H2.** Free-shipping progress: thin bar charcoal/olive, one line microcopy.
- [ ] **H3.** `checkout.php`: linear form sections; minimal ornament; primary Place Order charcoal.
- [ ] **H4.** Validation errors inline; focus states visible (accessibility).
- [ ] **H5.** `order-success.php`: calm confirmation, order number, continue shopping link — light editorial, no confetti.

## I. Blog & article

- [ ] **I1.** `blog.php`: featured story + list; dates and categories as eyebrows.
- [ ] **I2.** `article.php`: long-read measure ~68ch; serif headings; clay pull quotes; product insert card Quiet Issue style.
- [ ] **I3.** Related posts + shop-the-story row at end.

## J. Utility pages (About, Contact, Auth, Wishlist, Profile)

- [ ] **J1.** About: magazine essay + one still image; team/values without icon-circle grid cliché (use numbered list or rules).
- [ ] **J2.** Contact: form Quiet Issue + short practical details (email, hours).
- [ ] **J3.** Login/Register: centered narrow column, paper field, no full-bleed chaotic stock faces if avoidable; if bg image, low contrast overlay + typeset brand.
- [ ] **J4.** Wishlist: same product cards; empty state editorial.
- [ ] **J5.** Profile/addresses: clean tables/forms; commerce clarity over magazine play.

## K. Motion, a11y, performance

- [ ] **K1.** Motion: opacity/translate only; respect `prefers-reduced-motion`.
- [ ] **K2.** Focus visible on all interactive elements (charcoal outline 1–2px offset).
- [ ] **K3.** Contrast: body text on paper ≥ WCAG AA; muted text not below ~4.5:1 for critical UI.
- [ ] **K4.** Images: width/height attrs; lazy below fold; prefer WebP where already used.
- [ ] **K5.** No layout shift from web fonts: keep font-display swap; avoid huge FOIT blocks.

## L. QA pass (human-designer + conversion)

- [ ] **L1.** Screenshot: Home, Shop, PDP, Cart, Checkout, Blog article, Login — desktop + mobile.
- [ ] **L2.** AI-slop audit: no purple, no glow blobs, no glass cards, no mega-radius, no gold spam.
- [ ] **L3.** Conversion audit: price visible in 1s; ATC findable in 1s; checkout fields labeled; total always visible mobile cart.
- [ ] **L4.** Cross-page consistency: same ATC, same badge language, same header behavior.
- [ ] **L5.** Run existing PHP/JS tests if touched (`tests/`, layout check scripts); fix regressions once.

---

## Implementation order (for the coding agent)

1. Tokens + buttons + forms + header/footer (global)  
2. Product card partial + homepage/shop alignment  
3. PDP buy column  
4. Cart + checkout sobriety  
5. Blog/article typesetting  
6. Auth/profile/about polish  
7. Screenshot QA + AI-slop audit  

---

## One-line brand filter (pin this in PR descriptions)

> If it wouldn’t look at home in a well-art-directed beauty print magazine **and** wouldn’t help someone buy a serum with confidence, it doesn’t ship.

---

*End of visual direction. Recommended path: **Quiet Issue** with selective sharpness from Atelier Noir and sensory PDP language from Ceramic Light.*
