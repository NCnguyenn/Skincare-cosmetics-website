# Lumenora — Design Diagnosis, Visual Direction & Redesign Plan

**Role:** Senior art director × UI/UX × premium e-commerce design  
**Date:** 2026-07-13  
**Status:** Direction only — **no code in this phase**  
**Stack context:** PHP multi-page, Bootstrap 5, `css/custom.css`, Cormorant Garamond + Manrope  
**Branch baseline:** `demo-branded-catalog` (committed/pushed before this plan)

---

# 1. Design diagnosis of the current interface

## 1.1 What already works

| Strength | Evidence in codebase |
|----------|----------------------|
| **Clear brand ambition** | Homepage already speaks “issue magazine”: kicker `Lumenora / The Quiet Ritual Issue`, H1 *Skin, edited with light.*, pull quote, folio strips, issue panel meta. |
| **Type pairing is right for beauty** | Cormorant Garamond (display) + Manrope (UI) is a credible human choice — not Inter/Poppins “AI SaaS.” |
| **Paper palette foundation** | Warm paper `#FDFBF7`, cream hero, charcoal ink — correct family for skincare editorial. |
| **Some commerce bones are solid** | Shop filters/collections exist; product partial has price/sale/ATC; cart is line-item structured; checkout is real auth-bound flow; sale event has price validation (`qamHasPurchasablePrice`). |
| **Product photography assets** | Catalog folders with multi-angle product shots; editorial covers (`quiet-cover`, ritual images) exist to build from. |
| **Homepage narrative arc** | Cover → why → event → best sellers → more product → ritual/reviews/newsletter is a magazine-like sequence, not a random widget dump. |
| **`.btn-premium` sharpness** | Charcoal, uppercase, `border-radius: 0` — one of the few places that already feels store-correct. |

**Bottom line:** Lumenora is not starting from zero. It has *intent*. The problem is **inconsistent execution**: magazine language on Home fights soft-UI / glass / multi-card systems elsewhere, and conversion pages fall back to Bootstrap utility patchwork.

---

## 1.2 What looks generic or AI-generated

These are the “this was assembled by pattern, not directed by a person” tells:

1. **Pill glass masthead**  
   `.masthead-shell`: `border-radius: var(--radius-pill)`, `backdrop-filter: blur(18px)`, frosted paper fill, soft floating shadow. This is 2023–2025 AI-site chrome — not a beauty magazine masthead.

2. **Glass / blur everywhere as “premium”**  
   Scrolled header `blur(20px)`; wishlist orbs with translucent fills; toast glass; quick-view glass. Real luxury sites use **paper, ink, and type**, not frosted UI.

3. **Radius inflation**  
   Tokens: `--radius-xl: 2rem`, `--radius-lg: 1.25rem`, pills on product ATC (`.product-cart-btn`), soft rounded product shells (`.product-art-shell`). Over-rounded cards = SaaS marketplace, not print beauty.

4. **Hover theater**  
   Product cards: `translateY(-7px)` + heavy shadow. AI templates love “cards that float.” Editorial stores let the **object** move slightly (image scale), not the whole module bounce.

5. **Multiple competing product card languages**  
   - Home unified: `.qam-unified-card`  
   - Home suncare: `.qam-suncare-card`  
   - Shop: `.product-art-shell` / `partials/product-card.php`  
   Same store should not have three “design systems” for one job.

6. **Decorative gradients that don’t mean anything**  
   Legacy hero/feature blocks with ink-red + ink-blue corner washes (`linear-gradient(135deg, rgba(143, 62, 50…)` / blue). Looks like “smart default gradient spice,” not brand light.

7. **Shimmer / gold glam on summer event**  
   Offer shimmer animation, champagne borders on dark — can tip into fake luxury if not tightly controlled; currently competes with Quiet Ritual voice.

8. **Stock-adjacent empty states & utility pages**  
   Cart empty icon box + “luxury treats” copy; Bootstrap `bg-success-subtle` stock badges on PDP; form pages still feel template-adjacent.

9. **Icon + soft tile trust patterns**  
   `.trust-item` rounded tiles with FA icons — halfway to icon-in-circle feature grid energy.

10. **Folio strip repetition**  
    “Lumenora · The Quiet Ritual Issue” between many sections becomes a **looped decoration**, not pacing. Print magazines use folio sparingly.

---

## 1.3 What weakens luxury / editorial feeling

| Issue | Why it hurts |
|-------|----------------|
| **Soft radius + glass** | Luxury beauty editorial is edges, paper, and crop — not iOS widgets. |
| **Sage as “primary brand color” on UI chrome** | Olive works as botanical *accent*; as default active/link/success it starts to feel wellness-app green. |
| **Too many muted mid-tones without black structure** | Paper-on-cream-on-beige without hard charcoal rules flattens hierarchy → “beige website.” |
| **Inconsistent magazine vs store voice** | Home is poetic; cart says “luxury treats”; summer says “Summer glow. Your skin deserves this.” — three brands. |
| **Product cards that look like UI cards, not plates** | Thick padded shells with hairline-on-gray backgrounds frame products like dashboard tiles. |
| **Badge sticker piles** | Best + New + Sale + Rating chips on shop cards = supermarket, not desk edit. |
| **Bootstrap default DNA on commerce pages** | PDP/cart/checkout/auth use utility classes heavily; typography scale and spacing diverge from Home’s custom system. |
| **Dark mode as inverted skin** | Optional, but current dark tokens make cream brand feel like generic dark UI app. |
| **Summer event as fashion ad island** | Dark glam banner can be gorgeous if intentional — currently reads as a **different art director** than Quiet Ritual. |

---

## 1.4 What weakens e-commerce conversion

| Issue | Conversion impact |
|-------|-------------------|
| **Fragmented product card hierarchy** | Users re-learn where price/ATC live per section → friction. |
| **ATC placement inconsistency** | Shop card: ATC *above* name/price in markup order; home unified: ATC bar after info — scan pattern breaks. |
| **Price/sale clarity uneven** | Sale % sometimes badge-only; some event products “View details for availability” if price invalid — good honesty, but needs design system for sold-out/unpriced. |
| **PDP trust is Bootstrap badges** | Green/yellow/red subtle badges look admin, not boutique — reduces premium confidence. |
| **Cart/checkout under-art-directed** | Function exists, but low visual confidence at money moment (where luxury brands usually *increase* calm clarity). |
| **Wishlist heart as glass orb** | Competes with product image; easy mis-tap; looks like social app. |
| **Quick view glass overlay** | Desktop novelty; often hurts mobile mental model and can hide price. |
| **Nav IA thin for a full store** | Desktop primary: Home / Shop All / Quiz / Blog — About, Contact, collections buried. Shop discovery depends on landing deep in `shop.php`. |
| **Filter UX risk on Shop** | Strong filters exist; if chips look like soft SaaS pills, category browsing feels app-y not editorial catalog. |
| **Low-contrast muted text** | `--color-muted: #A39E98` on paper can fail secondary price/meta readability. |
| **Empty cart copy** | “Luxury treats” undermines serious skincare trust. |

---

# 2. Three premium visual directions

---

## Direction A — “Quiet Issue” (Editorial paper magazine)

### Name
**Quiet Issue**

### Mood
A bound quarterly beauty magazine that also takes orders. Calm, intelligent, selective. Light is the brand; product is the cover object. Quiet confidence, not spa brochure, not fashion shout.

Keywords: *composed, paper, luminous, curated, trustworthy.*

### Color palette

| Token | Name | Hex | Role |
|-------|------|-----|------|
| `--paper` | Warm paper | `#FDFBF7` | Page |
| `--cream` | Cream board | `#F5F0EA` | Alt sections, media wells |
| `--ink` | Soft charcoal | `#1C1A17` | Text, primary chrome |
| `--ink-muted` | Stone | `#7A746C` | Meta (AA-safe on paper) |
| `--line` | Hairline | `rgba(28,26,23,0.10)` | Rules |
| `--olive` | Leaf | `#5F6F52` | Accent only (links, active filter) |
| `--clay` | Rose clay | `#A66B5B` | Sale, pull quotes, emphasis |
| `--brass` | Quiet brass | `#B08D57` | Stars only |
| `--umber` | Deep umber | `#2A2622` | Footer, rare dark bands |
| `--alert` | Ink red | `#8F3E32` | Errors, low stock |

**Ratio:** 70% paper/cream · 20% ink type · 7% olive · 2% clay · ≤1% brass.

### Typography
- Display: **Cormorant Garamond** 400/500/600 + italic for emotion  
- UI/body: **Manrope** 400/500/600 (avoid 800 “tech bold”)  
- Eyebrow: 10–11px, uppercase, tracking 0.18–0.22em  
- Cover H1: large, tight tracking (−0.02em), 1–2 lines  
- Product title: 1.05–1.2rem, max 2 lines  
- Price: Manrope 600, always clearer than category meta  

### Layout principles
- Magazine **acts** (cover, essay, edit, ritual, correspondence), not widget stack  
- Hairline rules and paper bands > floating cards  
- Asymmetry on storytelling; even grid on commerce  
- Radius: **0–4px** commerce; media wells max 2–4px  
- Max content ~1320px; full-bleed only for cover/event photography  
- One primary CTA per major section  

### Image / photography
- Soft window light, warm neutrals  
- Product on paper, linen, ceramic — not infinity white only  
- Editorial covers: negative space for type  
- Macro texture (cream swirl, water, SPF film) as secondary gallery  
- No beauty-filter plastic skin  

### Button / form / navigation
- Primary: ink fill, paper text, 0 radius, uppercase tracking ~0.14em  
- Secondary: ink outline → fill on hover  
- Text link: underline offset 3–4px  
- Inputs: ~48px height, 1px line border, labels above, 0 radius  
- Nav: typographic masthead (not glass pill capsule); scrolled = solid paper bar, blur ≤0–8px  
- Active nav: ink + 1px underline  

### Product card
Object plate, not app card:
1. 4:5 media  
2. max 1–2 badges (Sale *or* New *or* Best — not all)  
3. thin heart, no glass  
4. category eyebrow → stars → name → price/sale → full-width ink ATC  

### Homepage hero
Single cover image + issue kicker + H1 + 2-sentence lede + Shop the Edit / Find your routine + small issue TOC panel (3 notes). No carousel.

### Shop
Chapter catalog: title + lede, sticky type filters, result count, 3-col desktop grid, optional collection openers (Suncare / Lip Care) as full-width chapter heads.

### Product detail
55/45 gallery + sticky buy column: brand → name → rating → price → promise → qty → ATC → trust strip → accordions. Related = “Complete the ritual.”

### Cart / checkout
Quiet desk: lines + sticky summary; checkout linear and almost Swiss; zero magazine decoration on payment; confirmation may return to calm editorial.

### Blog / editorial
Featured essay + list; article measure ~65–72ch; clay pull quotes; inline “shop this story” product plate.

### Strengths
- Aligns with existing Home language and assets  
- Best magazine × store balance  
- Lowest rewrite cost relative to current tokens  
- Anti-AI by restraint  

### Risks
- Can stay “too beige” if ink structure and contrast are weak  
- Needs ruthless killing of glass/radius or it stays mid  
- Must unify summer event into same voice or it will keep fracturing  

---

## Direction B — “Atelier Noir” (Fashion beauty studio)

### Name
**Atelier Noir**

### Mood
High-fashion beauty desk. Sharp, cinematic, decisive. Closer to *Vogue Beauty* / contemporary fragrance e-comm than wellness.

Keywords: *graphic, glamorous, modern, high contrast, editorial crop.*

### Color palette

| Token | Hex | Role |
|-------|-----|------|
| Gallery white | `#F7F5F2` | Page |
| Warm black | `#12100E` | Ink, frames |
| Oxblood | `#6E2F2A` | CTA, sale |
| Bone | `#E8E2D9` | Alt bands |
| Night | `#1A1816` | Dark hero/footer |
| Ash | `#6F6A64` | Meta |
| Champagne | `#C4A574` | Stars only |

Olive/sage **removed** from brand primary.

### Typography
- Aggressive display scale (H1 up to ~6rem desktop)  
- Hard left alignment more often  
- Wide-tracking logo optional (caps)  
- Manrope or similar for UI; serif for headlines  

### Layout principles
- 0 radius almost everywhere  
- 2px rules as graphic devices  
- Dark/light banding: white → bone → night  
- 4-col dense shop grid on large desktop  
- Overlap type on image allowed with disciplined scrim  

### Image / photography
- Studio contrast, shadow play, black seamless or concrete  
- Fashion crop, attitude portraits, product as object of desire  
- Less cream softness  

### Button / form / navigation
- Primary oxblood solid  
- Secondary black outline  
- Nav sparse black type; cart count oxblood  
- Forms: black focus ring, 0 radius  

### Product card
Sharp frame; uppercase meta; hover invert info strip black; “−20%” oxblood bar; ATC reveals as white bar on dark or solid black.

### Homepage hero
Full-bleed monochrome/low-color cover; huge serif; oxblood CTA; thin category ticker `CLEANSE — TREAT — SEAL — PROTECT`.

### Shop
Black thin toolbar with count; type filters; dense grid; collection headers full-bleed night + white serif.

### Product detail
Gallery bleeds left; buy column on bone panel; editor’s note italic; large oxblood ATC.

### Cart / checkout
Stark Swiss; night summary panel; oxblood place order; fashion-retail confidence.

### Blog
Cover-story scale headlines; black rules; opinionated titles.

### Strengths
- Maximum differentiation and “art directed” drama  
- Excellent desire + shareability  
- Kills beige problem completely  

### Risks
- Fights current cream/olive system and gentle K-beauty assortment  
- Can chill trust for barrier/sensitive formulas  
- Higher implementation and asset cost  
- Easy to become costume “luxury” if oxblood/gold overused  

---

## Direction C — “Ceramic Light” (Sensorial boutique journal)

### Name
**Ceramic Light**

### Mood
Intimate apothecary of light. Porcelain, milk glass, morning water. You can almost feel cream and cool ceramic. Warm, restorative, giftable.

Keywords: *tactile, gentle, luminous, intimate, slow.*

### Color palette

| Token | Hex | Role |
|-------|-----|------|
| Milk | `#FBF8F4` | Page |
| Bisque | `#EBD8C8` | Soft sections |
| Petal | `#D4A59A` | Soft sale/accent |
| Pale leaf | `#A8B5A0` | Secondary |
| Warm stone | `#2E2A26` | Text |
| Espresso | `#3D342C` | CTA/footer |
| Candle | `#E8C9A0` | Rare warmth |

### Typography
- More italic Cormorant for emotion  
- Slightly larger body (16px), line-height 1.75  
- Journal hierarchy more than issue hierarchy  

### Layout principles
- Tone-on-tone section washes  
- Softer media wells (8–12px **only** on image wells — not SaaS 24px cards)  
- Fewer products per row (often 3)  
- Ritual step layouts  

### Image / photography
- Morning window light, condensation, hands applying balm  
- Props: ceramic, stone, glass, water — never gold-marble cliché  
- Real skin texture OK  

### Button / form / navigation
- Espresso primary  
- Petal outline secondary  
- Inputs soft border, max 6px radius  
- Warm scrolled header (solid, not glass)  

### Product card
Product in bisque well; serif name; soft sale; espresso ATC outline→fill.

### Homepage hero
Split still-life + type; *Morning light, bottle by bottle.*; trust line under hero (text, not icon circus).

### Shop
Warm chips; gentle chapter washes; “Featured / Ritual order / Price” sort language.

### Product detail
“How it feels” sensory bullets before ingredients; sticky mobile price bar; reviews as letters with skin-type tags.

### Cart / checkout
Friendly calm; free-shipping progress thin espresso; totals still high-contrast.

### Blog
Journal stamps, reading time, warm paper article bg.

### Strengths
- Maximum sensory/skin-feel brand  
- Strong gift & lip/body/suncare seasons  
- Soft luxury without purple AI  

### Risks
- Less “art magazine,” more “boutique journal”  
- Low contrast trap if not disciplined  
- Aesop-adjacent cliché if brown/sterile  
- Clean-girl pastel drift  

---

# 3. Recommendation: ship Direction A — Quiet Issue

## Why Quiet Issue is the strongest fit

1. **Honors the brief exactly**  
   “Art magazine about cosmetics” + “real online store” is Quiet Issue’s native tension. Atelier Noir over-weights fashion desire; Ceramic Light over-weights boutique softness.

2. **Matches assortment truth**  
   Catalog is botanical / K-beauty / suncare / lip / barrier language. Paper + olive accent + clay sale reads as **formulation intelligence**, not nightclub glam.

3. **Builds on what already works**  
   Home issue language, fonts, paper tokens, editorial assets. The job is **discipline and unification**, not brand transplant.

4. **Anti-AI path is concrete**  
   Kill glass masthead, kill radius-xl cards, kill hover lift, kill multi-card systems, tighten type and ink structure. Human designers edit; AI generators add effects.

5. **Conversion path is clear**  
   One product card, one ATC language, sober checkout, price always loud. Luxury at Lumenora = **clarity with taste**, not ornament at payment.

### Selective borrows (not hybrids)
- From **Atelier Noir:** zero-radius buttons already half-present; occasional full-bleed **umber** event band; harder black ATC hover states.  
- From **Ceramic Light:** sensory one-liners on PDP; morning-light photo direction for new shoots.  
- Do **not** import oxblood primary or bisque-on-milk low-contrast body text.

### Non-negotiable Quiet Issue rules
1. No glassmorphism panels or frosted masthead capsules.  
2. Commerce radius ≤ 4px; pills only for true filter chips if needed — prefer underline chips.  
3. One product card system sitewide.  
4. Price and ATC findable in under one second.  
5. Checkout is calm and plain; editorial returns after purchase.  
6. Summer/event modules must share type, radius, and CTA grammar with Quiet Ritual — different photo, same designer.

---

# 4. Practical redesign specification (Quiet Issue)

## 4.1 Global design tokens

```
/* Color */
--paper: #FDFBF7;
--cream: #F5F0EA;
--ink: #1C1A17;
--ink-muted: #7A746C;        /* improved vs #A39E98 */
--ink-faint: rgba(28,26,23,0.55);
--line: rgba(28,26,23,0.10);
--line-strong: rgba(28,26,23,0.16);
--olive: #5F6F52;
--olive-soft: #E8EDE5;
--clay: #A66B5B;
--brass: #B08D57;
--umber: #2A2622;
--alert: #8F3E32;
--success-ink: #5F6F52;      /* text success, not neon green */
--surface-white: #FFFFFF;    /* product photo wells only */

/* Type */
--font-display: 'Cormorant Garamond', Georgia, serif;
--font-body: 'Manrope', system-ui, sans-serif;
--fs-display: clamp(3rem, 5.5vw, 5.25rem);
--fs-h2: clamp(2rem, 3.2vw, 3rem);
--fs-h3: clamp(1.25rem, 1.6vw, 1.6rem);
--fs-body: 15px;             /* 16px long-form articles */
--fs-small: 13px;
--fs-xs: 11px;
--fs-eyebrow: 10px;
--lh-body: 1.65;
--lh-display: 1.05;
--track-eyebrow: 0.2em;
--track-btn: 0.14em;

/* Space */
--space-section: clamp(4.5rem, 7vw, 7.5rem);
--space-block: clamp(2.5rem, 4vw, 4.5rem);
--space-element: 1.5rem;
--space-tight: 0.75rem;
--page-gutter: clamp(1rem, 3vw, 2.5rem);
--content-max: 1320px;
--measure-prose: 68ch;

/* Shape — QUIET ISSUE CRITICAL */
--radius-none: 0;
--radius-media: 2px;
--radius-chip: 2px;          /* not pill-by-default */
--radius-pill: 9999px;       /* cart count only */

/* Elevation — rare */
--shadow-dropdown: 0 12px 40px -20px rgba(28,26,23,0.25);
--shadow-none-cards: none;   /* product cards do not float */

/* Motion */
--ease-out: cubic-bezier(0.16, 1, 0.3, 1);
--dur-fast: 180ms;
--dur-normal: 320ms;
--dur-media: 700ms;
```

**Deprecate / stop using as default:** `--radius-xl`, heavy `--shadow-hover` on cards, blue/red decorative gradient recipes, glass `backdrop-filter` > 8px on chrome.

**Dark mode:** treat as optional later; do not invest polish until light brand is unified.

---

## 4.2 Header and footer rules

### Header
| State | Rules |
|-------|--------|
| **Structure** | Row 1: left utility (lang optional) · center wordmark · right search/wish/cart/account. Row 2 desktop: text nav. |
| **Default (top of page)** | Transparent or paper; **no pill shell**, no blur capsule. Wordmark Cormorant uppercase tracking ~0.2–0.28em. |
| **Scrolled** | Solid `rgba(253,251,247,0.97)` or full paper; 1px bottom hairline; height compact (~56–64px); logo smaller; optional center nav collapse into one row. Blur **optional ≤8px**, never the hero device. |
| **Nav links** | Manrope 12–13px; color ink; active = ink + 1px underline offset 6px; hover underline. No colored pills. |
| **Icons** | Optical 20–22px; cart/wish count = small ink or clay disc, white number. |
| **Mobile** | Hamburger → full paper drawer; large type links; include About/Contact; search field first. |
| **IA recommendation** | Desktop: Home · Shop · (Collections hover optional) · Quiz · Journal (rename Blog) · — utilities right. About/Contact in footer + mobile. |

### Footer
- Background umber `#2A2622`, text paper/cream  
- 4 columns: Shop, Help, About, Newsletter  
- Newsletter: single field + ink-on-paper or paper-outline button  
- Legal line small; no giant social orbs  
- Top hairline or thin rule in faint paper  

---

## 4.3 Button system

| Variant | Spec |
|---------|------|
| **Primary** | bg ink, color paper, border ink, radius 0, uppercase, tracking 0.14em, min-height 48px, px 1.5rem, font 11–12px weight 600. Hover: fill olive **or** invert to outline (pick one sitewide — recommend fill olive). |
| **Secondary** | transparent, border 1px ink, color ink. Hover: fill ink, color paper. |
| **Ghost / text** | no border; underline on hover; for Quiz, Learn more. |
| **Critical commerce** | Always Primary for Add to Cart, Checkout, Place Order. |
| **Destructive** | text alert or outline alert; not primary fill. |
| **Disabled** | opacity 0.4, no hover lift. |
| **Forbidden** | gradients, glow, pill ATC on product grids, animated shimmer on buttons. |

---

## 4.4 Form system

- Label above field, Manrope 12px medium, ink  
- Field: height 48px, radius 0, bg paper or white, border 1px `line-strong`  
- Focus: border ink or olive, 0 glow ring (or 1px offset outline for a11y)  
- Error: border alert + text 12px alert below  
- Success message: olive text on olive-soft band, radius 0  
- Select/textarea match inputs  
- Checkbox/radio: square/circle 16px, ink, not Bootstrap default blue  
- Checkout fields same system as login — **one form language**  

---

## 4.5 Product card system (single source of truth)

**One visual system** for Home, Shop, Wishlist, Related — even if class names temporarily differ during migration.

```
┌──────────────────────────┐
│ MEDIA 4:5                │  heart top-right (thin)
│ badge top-left (0–1)     │
├──────────────────────────┤
│ CATEGORY · TYPE          │  eyebrow
│ ★★★★★ 4.8 (124)         │  brass stars optional
│ Product name             │  2-line clamp
│ $28   $34   −18%         │  price always visible
│ [ ADD TO CART ]          │  full width ink bar
└──────────────────────────┘
```

| Rule | Spec |
|------|------|
| Shell | No large padding card frame; media + type + ATC. Border optional hairline **or** no border + divider under media. |
| Radius | media 2px; shell 0 |
| Hover | image scale 1.03 @ 700ms; **no** translateY card lift; **no** shadow theater |
| Badges | max 2; prefer 1. SALE = clay type or clay soft chip. NEW = olive. BEST = outline ink. |
| Heart | 36px hit; paper or transparent; 1px line; no blur glass |
| ATC | always last; always full width; label `ADD TO CART` |
| Sale price | sale strong; original del muted; −% clay |
| Unpurchasable | no fake price; status line + `VIEW PRODUCT` secondary |

**Deprecate:** separate suncare card as long-term system (event may use same card with finish eyebrow only).

---

## 4.6 Section layout rules

| Rule | Spec |
|------|------|
| Section vertical padding | `--space-section` |
| Section head | eyebrow + H2 + optional 1-line lede; optional text link right on desktop |
| Background rhythm | paper → cream → paper → rare umber band → paper (max one dark band per page above footer) |
| Folio strips | only between **major acts** (max 3–4 on Home), not every block |
| Pull quotes | once per page max on Home; clay italic Cormorant |
| Grids | products 2/3/4 col by breakpoint; never uneven card heights — equal media ratio |
| Full-bleed | hero cover, one event, footer — not every promo |

---

## 4.7 Responsive behavior

| Breakpoint | Behavior |
|------------|----------|
| **≥1200px** | Shop 3–4 col; PDP side-by-side sticky buy; cart 8/4 |
| **992–1199** | Shop 3 col; header may single-row scroll earlier |
| **768–991** | Shop 2 col; PDP stack (gallery then buy); filters drawer or horizontal chips |
| **≤767** | Shop 2 col dense; ATC min 44px height; sticky mobile ATC bar on PDP optional; cart summary below lines or sticky bottom bar for checkout CTA |
| **Touch** | no hover-only critical actions; quick view not required |

---

## 4.8 Interaction / hover rules

| Element | Interaction |
|---------|-------------|
| Product image | scale 1.03, ease-out, 700ms |
| Text links | underline offset |
| Buttons | color/border change, **no** bounce/spring overshoot |
| Conveyor | pause on hover/focus; drag still OK |
| Header | height/padding transition ≤350ms |
| Forbidden | parallax that shifts layout; shimmer loops on offers; card float; glow |

`prefers-reduced-motion: reduce` → disable scale/conveyor/animation; keep opacity if needed.

---

## 4.9 Accessibility and contrast rules

- Body ink on paper: well above AA  
- Muted meta minimum ~4.5:1 for prices and essential UI (`#7A746C` on `#FDFBF7` target)  
- Never light gray on cream for price  
- Focus visible: 2px ink outline offset 2px on interactive elements  
- Stars: not color-only — include rating number  
- Error not color-only — text message  
- Hit targets ≥44×44px mobile (heart, qty, icons)  
- Images: meaningful alt; decorative empty alt  
- Don’t rely on grain overlay for separation  

---

# 5. Page-by-page redesign plan

## 5.1 Home

**Job:** Cover story that sells the edit.

| Block | Redesign |
|-------|----------|
| Hero | Keep cover composition; tighten type hierarchy; issue panel as TOC; CTAs primary+text. Remove any residual glass. |
| Why | Keep numbered notes — good anti-icon-grid. Stronger rules between items; less soft tile. |
| Pull quote | Keep one; clay; max 12 words ideal. |
| Summer event | **Same designer as Quiet Ritual:** either (a) umber full-bleed photo with paper type panel, same radius 0–4, same CTA grammar, no shimmer; or (b) cream editorial spread with photo. Align copy tone with Quiet Issue (less “deserves this,” more precise offer). |
| Event products | **Use unified product card**, finish label as category eyebrow (`01 / Moisture`). |
| Best sellers | Keep conveyor concept; unified cards; pause on hover; no glass wish. |
| Main product grid | Unified cards; section head + Shop all link. |
| Ritual / story | Asymmetric image+type; one CTA. |
| Reviews | Quote-led; name + skin type; brass stars. |
| Newsletter | Hairline box, single field, primary button. |
| Folio | Reduce count. |

---

## 5.2 Shop

**Job:** Catalog as chapters.

| Element | Redesign |
|---------|----------|
| Header | `Shop` or `The Edit` + one-line lede + result count |
| Filters | Sticky left desktop; horizontal chips mobile; active = olive or ink underline, not filled purple/sage pills |
| Collections | All / Best / Sale / New as text chips |
| Categories | Skincare, Suncare, Bodycare, Lip Care as chapter filters |
| Grid | Unified product card; consistent gaps |
| Chapter openers | Optional full-width cream band + image + short essay when collection selected |
| Empty | Typeset message + clear filters |
| Pagination | Restyle Bootstrap defaults to Quiet Issue |

---

## 5.3 Product detail

**Job:** Desire + facts + buy.

| Zone | Redesign |
|------|----------|
| Gallery | Large plate (prefer 4:5 or 1:1 consistent), thumbs with ink active border radius 0; lightbox keep |
| Buy column | Sticky desktop; order: brand eyebrow → name → rating link → price/sale → 2-line promise → skin type chips → qty → primary ATC → secondary wishlist → trust strip (shipping/returns/authentic as **text**, not Bootstrap success badges) |
| Stock | Quiet typography: `In stock` / `Low stock — 3 left` / `Out of stock` in ink/clay/alert — not green admin badges |
| Accordions | Ingredients, How to use, Shipping — hairline dividers |
| Related | “Complete the ritual” + 3–4 unified cards |
| Cross-sell copy | Editorial one-liners where data allows |

---

## 5.4 Cart

**Job:** Review without anxiety.

| Element | Redesign |
|---------|----------|
| Title | `Your cart` + count |
| Lines | Thumb 72×90 4:5, name, unit price, qty stepper (radius 0), line total, remove text link |
| Summary | Sticky: subtotal, shipping estimate, discount, total (emphasized), primary `Checkout` |
| Free shipping | One line + thin progress in ink/olive |
| Empty | Editorial, no trash-icon comedy: “Your edit is empty.” + Shop the Edit |
| Copy | Kill “luxury treats” |

---

## 5.5 Checkout + order success

**Job:** Trust and completion.

| Element | Redesign |
|---------|----------|
| Layout | Narrow focused column + summary; steps as text `1 Information — 2 Shipping — 3 Payment` |
| Forms | Quiet Issue form system only |
| Payment / place order | Full-width primary; no decorative panels |
| Errors | Inline, calm, specific |
| Order success | Order number, what’s next, continue shopping; light editorial calm — no confetti |
| Order detail | Clean table/list; same type system as profile |

---

## 5.6 Blog + article

**Job:** Authority that feeds shop.

| Page | Redesign |
|------|----------|
| Blog index | One featured large story + list (date, category, deck) |
| Article | 68ch measure; serif titles; optional drop cap once; clay pull quote; inline product plate with price+ATC; end related + shop this story |
| Naming | Consider UI label **Journal** (footer/nav) while URL may stay blog.php |

---

## 5.7 Account / profile / wishlist / auth

| Page | Redesign |
|------|----------|
| Login/Register | Centered narrow column; paper field; brand wordmark; optional soft editorial still (not chaotic faces); primary CTA |
| Profile | Tabs or sections with hairlines; address cards radius 0–2; same forms |
| Wishlist | Grid of unified cards; empty editorial state |
| Profile setup | Progress as text steps; calm onboarding |

---

## 5.8 About / contact

| Page | Redesign |
|------|----------|
| About | Magazine essay + one large still; values as **numbered rules** (like Home why), not icon circles |
| Contact | Practical details + form; success state olive-soft band |

---

# 6. Implementation checklist for coding agent

**Constraint:** Design-system and CSS-first; keep PHP structure; Bootstrap stays as grid utility.  
**Do not** introduce new CSS frameworks.  
**Primary files:** `css/custom.css`, `header.php`, `footer.php`, `partials/product-card.php`, `index.php`, `shop.php`, `product.php`, `cart.php`, `checkout.php`, `blog.php`, `article.php`, auth/profile/wishlist/about/contact/order pages, `js/main.js` as needed.

---

## Priority 0 — Lock direction (read-only alignment)
- [ ] Confirm **Quiet Issue** as the only active direction  
- [ ] Pin non-negotiables: no glass masthead, radius ≤4px commerce, one product card, sober checkout  
- [ ] Screenshot baseline: Home, Shop, PDP, Cart, Checkout (desktop + mobile) for before/after  

## Priority 1 — Global tokens & kill AI tells (foundation)
**Do first. Unblocks everything.**

- [ ] **1.1** Rewrite `:root` tokens to Quiet Issue palette + radius/shadow policy  
- [ ] **1.2** Raise muted contrast (`#7A746C` or better)  
- [ ] **1.3** Remove or neutralize decorative blue/red gradient recipes on legacy blocks  
- [ ] **1.4** Disable card hover lift/shadow patterns globally for product modules  
- [ ] **1.5** Cap/remove backdrop-filter glass on header, cards, wishlist, toasts  
- [ ] **1.6** Body grain stay ≤ ~0.03 opacity  
- [ ] **1.7** Document token comments at top of `custom.css` for future agents  

## Priority 2 — Header, footer, buttons, forms (chrome)
- [ ] **2.1** Redesign `.masthead-shell`: kill pill glass capsule → flat/typographic bar  
- [ ] **2.2** Scrolled header: solid paper + hairline  
- [ ] **2.3** Nav active/hover underline system  
- [ ] **2.4** Unify `.btn-premium` + editorial buttons into one button system  
- [ ] **2.5** Form controls shared classes for login, register, contact, checkout, profile  
- [ ] **2.6** Footer umber band + 4-col + newsletter Quiet Issue  
- [ ] **2.7** Mobile drawer paper, large type, complete links  

## Priority 3 — Product card single system (conversion core)
- [ ] **3.1** Redesign `partials/product-card.php` markup order: media → badges → heart → info → price → ATC last  
- [ ] **3.2** CSS: 4:5, no float hover, ink ATC bar, badge limits  
- [ ] **3.3** Map Home `.qam-unified-card` to same visual rules  
- [ ] **3.4** Retire visual uniqueness of `.qam-suncare-card` (structure may stay briefly; look must match)  
- [ ] **3.5** Wishlist/related grids consume same card  
- [ ] **3.6** Sale price row: current + del + %  

## Priority 4 — Home page assembly
- [ ] **4.1** Hero polish to token system (no new effects)  
- [ ] **4.2** Reduce folio strips  
- [ ] **4.3** Why + pull quote spacing  
- [ ] **4.4** Summer event restyle into Quiet Issue grammar (remove shimmer if still present)  
- [ ] **4.5** Best seller conveyor + unified cards  
- [ ] **4.6** Remaining sections + newsletter  
- [ ] **4.7** Copy pass: one voice (remove “luxury treats” energy anywhere)  

## Priority 5 — Shop
- [ ] **5.1** Page head + count  
- [ ] **5.2** Filter/chip restyle (underline active)  
- [ ] **5.3** Grid with unified card  
- [ ] **5.4** Empty/zero-result state  
- [ ] **5.5** Pagination restyle  
- [ ] **5.6** Collection chapter openers if data supports  

## Priority 6 — Product detail
- [ ] **6.1** Gallery + thumb system Quiet Issue  
- [ ] **6.2** Buy column order + sticky  
- [ ] **6.3** Replace Bootstrap stock badges with typographic status  
- [ ] **6.4** Trust strip text  
- [ ] **6.5** Accordions  
- [ ] **6.6** Related ritual row  
- [ ] **6.7** Mobile sticky ATC optional  

## Priority 7 — Cart, checkout, orders
- [ ] **7.1** Cart line layout + summary sticky  
- [ ] **7.2** Empty cart editorial  
- [ ] **7.3** Free shipping micro-progress  
- [ ] **7.4** Checkout form/summary Quiet Issue (no ornament on pay)  
- [ ] **7.5** Order success + order detail calm  
- [ ] **7.6** Preserve all checkout API/auth behavior — visual only  

## Priority 8 — Blog, article, about, contact
- [ ] **8.1** Blog index featured + list  
- [ ] **8.2** Article measure, quote, product insert  
- [ ] **8.3** About essay layout  
- [ ] **8.4** Contact form + details  

## Priority 9 — Auth, profile, wishlist
- [ ] **9.1** Login/register layout  
- [ ] **9.2** Profile/addresses  
- [ ] **9.3** Wishlist grid  
- [ ] **9.4** Profile setup steps  

## Priority 10 — QA gate (must pass before merge)
- [ ] **10.1** Screenshot after: same 5 pages × desktop/mobile  
- [ ] **10.2** AI-slop audit checklist: no purple, no glass cards, no glow blobs, no mega-radius, no gold spam, no icon-circle grids  
- [ ] **10.3** Conversion audit: price <1s, ATC <1s, checkout labels, mobile total visible  
- [ ] **10.4** Contrast spot-check muted text + buttons  
- [ ] **10.5** `prefers-reduced-motion` check  
- [ ] **10.6** Run existing PHP/JS tests; fix regressions once  
- [ ] **10.7** Cross-page: header, buttons, cards identical language  

---

## Suggested implementation sequence (sprints)

| Sprint | Scope | Outcome |
|--------|--------|---------|
| **S1** | Priority 1–2 | Site chrome stops looking AI-glass; tokens locked |
| **S2** | Priority 3–4 | Product selling system + Home coherent |
| **S3** | Priority 5–6 | Catalog + PDP conversion |
| **S4** | Priority 7 | Money path trust |
| **S5** | Priority 8–10 | Content/account + QA |

---

## One-line filter for every PR

> If it would not survive art direction review for a print beauty magazine **and** would not help someone buy a serum with confidence, it does not ship.

---

*End of diagnosis and plan. No code in this document. Next human decision: approve Quiet Issue, then authorize coding agent to execute Priority 1.*
