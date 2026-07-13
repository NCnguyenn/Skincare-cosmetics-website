# Lumenora Home — Summer Suncare Event Redesign

## Assignment

Redesign and implement the **Sale / Event** area on the Lumenora Home page. Replace the current implementation with a more distinctive luxury editorial campaign for Summer 2026.

The result must feel like premium Korean skincare: calm, art-directed, luminous, and credible. It must **not** resemble a marketplace banner, an AI product collage, or a generic beach-sale graphic.

Work directly in this repository. Preserve unrelated work and existing storefront behaviour.

## Product assets — use these exact files

Use the real product packshots in HTML/CSS. Do **not** generate, redraw, approximate, distort, or replace product packaging, labels, logos, Korean characters, SPF numbers, or fine print.

| Role | Product | Absolute source file |
| --- | --- | --- |
| Hero product | Beauty of Joseon Relief Sun: Rice + Probiotics | `D:\laragon\www\Lumenora\images\Suncare\Beauty-of-Joseon-Relief-Sun-Rice-Probiotics\Beauty-of-Joseon-Relief-Sun-Rice-Probiotics-1.png` |
| Supporting product | Dr.G Bright Toning Up / Tone-Up Glow Sunscreen SPF 45 | `D:\laragon\www\Lumenora\images\Suncare\Tone-Up-Glow-Sunscreen-SPF-45\Tone-Up-Glow-Sunscreen-SPF-45-1.png` |
| Supporting product / product card | Invisible Shield Daily UV Sunscreen SPF 50 | `D:\laragon\www\Lumenora\images\Suncare\Invisible-Shield-Daily-UV-Sunscreen-SPF-50\Invisible-Shield-Daily-UV-Sunscreen-SPF-50-1.png` |

Visual references (open these image files before designing):

![Beauty of Joseon packshot](D:/laragon/www/Lumenora/images/Suncare/Beauty-of-Joseon-Relief-Sun-Rice-Probiotics/Beauty-of-Joseon-Relief-Sun-Rice-Probiotics-1.png)

![Dr.G packshot](D:/laragon/www/Lumenora/images/Suncare/Tone-Up-Glow-Sunscreen-SPF-45/Tone-Up-Glow-Sunscreen-SPF-45-1.png)

![Invisible Shield packshot](D:/laragon/www/Lumenora/images/Suncare/Invisible-Shield-Daily-UV-Sunscreen-SPF-50/Invisible-Shield-Daily-UV-Sunscreen-SPF-50-1.png)

If a supplied packshot cannot be cleanly used at hero scale, place it in a compact product card below the hero. Never ask an image generator to invent an "equivalent" branded product.

## Required campaign copy

All user-facing copy in this block must be English.

```text
Eyebrow: LUMENORA / SUMMER SUNCARE EVENT

Headline:
Daily sun care.
Light on skin, all summer long.

Offer:
UP TO 20% OFF
SELECTED SUNSCREENS

Body:
Three sunscreen finishes for every summer day: moisture-rich, ultra-light,
and natural tone-up. Find the protection that feels made for your skin.

Primary CTA: Shop the event →

Supporting labels:
01 Moisture
02 Ultra-light
03 Tone-up

Disclaimer: Selected products only.
```

Keep prices, inventory, linking, and discount calculation connected to the existing PHP/catalog data. Do not invent a price or discount. A product without a valid catalog price must not become purchasable merely for this design.

## Desired creative direction

Create a new **background/environment artwork only** if an image generation capability is available. Product packshots must remain separate, authentic HTML/CSS images layered over that background.

The background should be a refined, photographic editorial studio scene:

- warm ivory, oat, pale sand, soft butter-yellow and one restrained peach-beige accent;
- sculptural travertine or ceramic plinth; translucent amber acrylic or a sheer fabric panel; delicate sunlight refraction; soft natural contact shadows;
- a sense of early-morning summer sunlight without literal beach imagery;
- a dimensional composition that feels designed, not an empty cream canvas.

Avoid all of the following: hard left/right split panels, tropical palms, water splashes, seashells, glitter, excessive gradients, random decorative objects, fake text in the image, fake product packaging, overly glossy 3D renders, and generic e-commerce sale banners.

## Layout requirements

### Desktop

- Full-width, wide 16:9 campaign block with elegant rounded corners.
- Place live copy on the left at approximately 40–44% of the width.
- Let the text area flow naturally into the scene; it must not be a blank rectangle or a hard colour split.
- Place the editorial product scene on the right at approximately 56–60%.
- Beauty of Joseon is the large foreground hero.
- Dr.G sits lower or mid-depth with a subtle peach-beige sunscreen swatch behind it.
- The third product is optional in the hero only when it remains visually clean; otherwise show it below.
- Use realistic, restrained CSS shadows and preserve correct product proportions.
- Make the “Shop the event” CTA obvious and premium.

### Product cards

- Place a clean three-card product row below the hero.
- Each card uses the real product image and existing live product data.
- Show the finish label and valid sale information only.
- Keep cards compact, quiet, and consistent with the campaign — no red price stickers or loud badges.

### Mobile

- Stack copy first, then the scene, then cards.
- Do not crop product labels or make the CTA hard to find.
- Retain readable contrast, semantic HTML, meaningful alt text, keyboard usability, and responsive image loading.

## Implementation and verification

1. Inspect the existing Home event block, related CSS, and sales data before editing.
2. Rework only the necessary template, styles, and image assets.
3. Remove obsolete styles from the old event treatment when safe.
4. Keep all visible Event/Sale copy English.
5. Validate PHP syntax and run the relevant project tests after implementation.
6. Provide a concise summary listing changed files and verification results.

## Quality bar

Before declaring success, inspect the rendered desktop and mobile Home page. The visual should feel like an editorial skincare campaign that could appear on a premium beauty retailer, with real product authenticity and a clear promotional hierarchy.
