<?php
require_once 'db.php';
require_once 'header.php';


$saleProductIds = [
  'Beauty-of-Joseon-Relief-Sun-Rice-Probiotics',
  'Invisible-Shield-Daily-UV-Sunscreen-SPF-50',
  'Tone-Up-Glow-Sunscreen-SPF-45',
];

$previewProductIds = [
  'Bamboo-Ultra-Hydrating-Toner',
  'Rice-Water-Bright',
  'Mugwort-Calming-Cream',
  'Vitamin-C-15%-Brightening-Ampoule',
  'Snail-Mucin-96%-Repair-Essence',
  'Mineral-Sport-Protection-Sunscreen-SPF-50',
  'Centella-Cica-Calming-Toner',
  'Volcanic-Sea-Clay-Detox-Masque',
];

$saleProducts = getProductsByIds($saleProductIds);
$previewProducts = getProductsByIds($previewProductIds);
$bestProducts = getBestSellers(8);
$bestLeadProduct = $bestProducts[0] ?? null;

$productNotes = [
  'Bamboo-Ultra-Hydrating-Toner' => 'A fluid veil for skin that wants water, not weight.',
  'Birch-Moisturizing-Soothing-Gel' => 'A cool seal of comfort for light-catching skin.',
  'Rice-Water-Bright' => 'A soft cleanse that leaves the surface calm and clear.',
  'Centella-Cica-Calming-Toner' => 'A calming toner that leaves stressed skin feeling composed again.',
  'Mugwort-Calming-Cream' => 'A quiet cream for days when the barrier asks for less.',
  'Green-Tea-Deep-Cleansing' => 'A fresh reset with a polished, never-stripped finish.',
  'Volcanic-Sea-Clay-Detox-Masque' => 'A clay edit for texture, pores, and Sunday stillness.',
  'Body-Lotion-Lavender-Patchouli' => 'Body care with the hush of linen and warm skin.',
  'Beauty-of-Joseon-Relief-Sun-Rice-Probiotics' => 'A creamy, comfortable daily SPF with a soft, hydrated finish.',
  'Invisible-Shield-Daily-UV-Sunscreen-SPF-50' => 'Weightless daily SPF for summer light, city glare, and polished bare skin.',
  'Tone-Up-Glow-Sunscreen-SPF-45' => 'A tinted SPF for an even-looking, softly brightened finish.',
  'Vitamin-C-15%-Brightening-Ampoule' => 'A brightening ampoule for dull mornings and uneven-looking tone.',
  'Snail-Mucin-96%-Repair-Essence' => 'A cushiony essence for bounce, barrier comfort, and post-cleanse glow.',
  'Mineral-Sport-Protection-Sunscreen-SPF-50' => 'A mineral shield made for outdoor days without a heavy finish.',
];

$bestSellerNotes = [
  'Bamboo-Ultra-Hydrating-Toner' => 'The water-light reset readers return to when skin feels tight, tired, or overworked.',
  'Birch-Moisturizing-Soothing-Gel' => 'A cooling gel texture with the kind of calm finish that photographs beautifully.',
  'Mugwort-Calming-Cream' => 'The comfort cream for redness-prone days, edited down to exactly what the barrier wants.',
];

$saleDetails = [
  'Beauty-of-Joseon-Relief-Sun-Rice-Probiotics' => ['label' => 'Moisture', 'discount' => 20],
  'Invisible-Shield-Daily-UV-Sunscreen-SPF-50' => ['label' => 'Ultra-light', 'discount' => 20],
  'Tone-Up-Glow-Sunscreen-SPF-45' => ['label' => 'Tone-up', 'discount' => 20],
];

$whyNotes = [
  ['number' => '01', 'title' => 'Barrier-first care', 'copy' => 'Every edit starts with moisture, comfort, and a calm-looking skin barrier.'],
  ['number' => '02', 'title' => 'Botanical restraint', 'copy' => 'Plant-led formulas are chosen for purpose, not noise, so routines stay gentle and clear.'],
  ['number' => '03', 'title' => 'Routine clarity', 'copy' => 'Shop by skin type, concern, or ritual step without losing the quiet luxury feeling.'],
  ['number' => '04', 'title' => 'Made to be used', 'copy' => 'Textures stay light, wearable, and easy to repeat from morning shelf to evening reset.'],
];

$customerReviews = [
  [
    'rating' => '5.0',
    'quote' => 'The toner feels like water but leaves my skin calmer by the time I finish the rest of my routine.',
    'name' => 'Mai Tran',
    'detail' => 'Combination skin / Bamboo Toner',
  ],
  [
    'rating' => '4.9',
    'quote' => 'I bought the mugwort cream for redness days. It looks beautiful on the shelf, but more importantly it actually feels quiet.',
    'name' => 'An Nguyen',
    'detail' => 'Sensitive skin / Mugwort Cream',
  ],
  [
    'rating' => '4.8',
    'quote' => 'The sunscreen is the first SPF I keep in my bag because it does not fight with makeup or summer humidity.',
    'name' => 'Linh Pham',
    'detail' => 'Daily SPF / Invisible Shield',
  ],
];

$ritualSteps = [
  ['step' => '01', 'name' => 'Cleanse', 'copy' => 'Begin with a soft reset.', 'href' => 'shop.php?type=cleansers'],
  ['step' => '02', 'name' => 'Treat', 'copy' => 'Layer quiet actives with restraint.', 'href' => 'shop.php?type=serums'],
  ['step' => '03', 'name' => 'Moisturize', 'copy' => 'Hold moisture with a polished finish.', 'href' => 'shop.php?type=moisturizers'],
  ['step' => '04', 'name' => 'Protect', 'copy' => 'Finish with light made wearable.', 'href' => 'shop.php?type=sunscreens'],
];

$issueNotes = [
  ['label' => 'Issue', 'value' => 'Quiet Ritual'],
  ['label' => 'Texture', 'value' => 'Soft finish'],
  ['label' => 'Mood', 'value' => 'Warm ivory'],
];

function qamProductNote(array $product, array $notes) {
  return $notes[$product['id']] ?? 'A composed essential for the edited routine.';
}

function qamBestSellerNote(array $product, array $notes) {
  return $notes[$product['id']] ?? 'A reader favorite selected for texture, finish, and repeat ritual value.';
}

function qamSaleDetail(array $product, array $details) {
  return $details[$product['id']] ?? ['label' => 'Summer Edit', 'discount' => 10];
}

function qamSalePrice(array $product, array $details) {
  $basePrice = (float) ($product['originalPrice'] ?? $product['price'] ?? 0);
  if ($basePrice <= 0) {
    return null;
  }

  $catalogSale = isset($product['salePrice']) ? (float) $product['salePrice'] : 0.0;
  if ($catalogSale > 0 && $catalogSale < $basePrice) {
    return round($catalogSale, 2);
  }

  $detail = qamSaleDetail($product, $details);
  $discount = max(0, min(90, (int) $detail['discount']));
  return round($basePrice * (100 - $discount) / 100, 2);
}

function qamHasPurchasablePrice(array $product, $salePrice = null): bool {
  $basePrice = (float) ($product['originalPrice'] ?? $product['price'] ?? 0);
  if ($basePrice <= 0) {
    return false;
  }

  if ($salePrice === null) {
    return true;
  }

  return is_numeric($salePrice) && (float) $salePrice > 0;
}

function qamEsc($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function qamRatingValue(array $product) {
  return number_format((float) ($product['rating'] ?? 4.8), 1);
}

function qamReviewCount(array $product) {
  return (int) ($product['reviews'] ?? 0);
}

function qamRatingMarkup(array $product) {
  return '<div class="qam-card-rating" aria-label="' . qamEsc(qamRatingValue($product) . ' out of 5 from ' . qamReviewCount($product) . ' reviews') . '">' .
    '<span class="qam-stars" aria-hidden="true">★★★★★</span>' .
    '<span class="qam-rating-text">' . qamEsc(qamRatingValue($product)) . ' (' . qamEsc(qamReviewCount($product)) . ')</span>' .
    '</div>';
}

function qamQuickViewAttrs(array $product, $price, $description) {
  $attrs = [
    'data-qv-id' => $product['id'] ?? '',
    'data-qv-name' => $product['name'] ?? '',
    'data-qv-price' => number_format((float) $price, 2, '.', ''),
    'data-qv-image' => $product['image'] ?? '',
    'data-qv-description' => $description,
    'data-qv-type' => $product['type'] ?? '',
    'data-qv-skin-type' => $product['skinType'] ?? '',
    'data-qv-rating' => qamRatingValue($product),
    'data-qv-reviews' => qamReviewCount($product),
    'data-qv-url' => 'product.php?id=' . urlencode((string) ($product['id'] ?? '')),
  ];

  $html = '';
  foreach ($attrs as $name => $value) {
    $html .= ' ' . $name . '="' . qamEsc($value) . '"';
  }
  return $html;
}
?>

<main class="qam-home">
  <section class="qam-hero" aria-labelledby="qam-hero-title">
    <div class="qam-hero-media reveal">
      <picture>
        <source srcset="images/Editorial/quiet-cover.webp" type="image/webp">
        <img
          src="images/Editorial/quiet-cover.png"
          alt="Lumenora quiet ritual model holding a minimal skincare bottle"
          width="1536"
          height="2048"
          class="qam-cover"
          fetchpriority="high"
        />
      </picture>
    </div>

    <div class="qam-hero-copy reveal">
      <p class="qam-issue-kicker">Lumenora / The Quiet Ritual Issue</p>
      <h1 id="qam-hero-title">Skin, edited with light.</h1>
      <p class="qam-hero-lede">
        Barrier-first formulas, soft textures, and a polished finish for skin that looks composed without trying too hard.
      </p>

      <div class="qam-hero-actions">
        <a href="shop.php" class="qam-link-primary">Shop The Edit</a>
        <a href="quiz.php" class="qam-link-secondary">Take The Quiz</a>
      </div>
    </div>

    <div class="qam-issue-panel reveal" aria-label="Issue details">
      <?php foreach ($issueNotes as $note): ?>
        <div>
          <span><?php echo htmlspecialchars($note['label']); ?></span>
          <strong><?php echo htmlspecialchars($note['value']); ?></strong>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <div class="qam-folio" aria-hidden="true"><span>Lumenora &middot; The Quiet Ritual Issue</span></div>

  <section class="qam-why" aria-labelledby="qam-why-title">
    <div class="qam-section-head reveal">
      <span>Why Choose Lumenora</span>
      <h2 id="qam-why-title">Reasons to let us live on your shelf.</h2>
      <p>Clear routines, gentle formulas, and a quieter way to choose skincare without losing the feeling of beauty.</p>
    </div>

    <div class="qam-why-grid reveal-stagger">
      <?php foreach ($whyNotes as $note): ?>
        <article class="qam-why-item reveal">
          <span><?php echo htmlspecialchars($note['number']); ?></span>
          <h3><?php echo htmlspecialchars($note['title']); ?></h3>
          <p><?php echo htmlspecialchars($note['copy']); ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <blockquote class="qam-pull-quote reveal">
    <span>Skincare is not correction. It is composition.</span>
  </blockquote>

  <div class="qam-folio" aria-hidden="true"><span>Lumenora &middot; The Quiet Ritual Issue</span></div>

  <section class="qam-objects">
    <section class="qam-suncare-event reveal" aria-labelledby="qam-suncare-event-title">
      <div class="qam-suncare-event-visual" aria-hidden="true">
        <picture>
          <img
            class="qam-suncare-event-hero"
            src="images/Editorial/summer-sale-hero.png"
            alt="Lumenora Summer Sale – skincare products artistically arranged beside a turquoise pool with lavender and golden hour light"
            width="1920"
            height="1080"
            loading="lazy"
            decoding="async"
          />
        </picture>
      </div>

      <div class="qam-suncare-event-copy">
        <p class="qam-suncare-event-kicker">Lumenora / Summer Sale Event</p>
        <h2 id="qam-suncare-event-title">Summer glow.<br><em>Your skin deserves this.</em></h2>
        <p class="qam-suncare-event-offer">
          <span>Up to 20% off</span>
          <span>Selected sunscreens</span>
        </p>
        <p class="qam-suncare-event-lede">Three sunscreen finishes for every summer day: moisture-rich, ultra-light, and natural tone-up. Find the protection that feels made for your skin.</p>
        <a href="shop.php?category=suncare" class="qam-suncare-event-cta">Shop the sale <span aria-hidden="true">&#8594;</span></a>
        <ul class="qam-suncare-event-notes" aria-label="Featured sunscreen finishes">
          <li><strong>01</strong> Moisture</li>
          <li><strong>02</strong> Ultra-light</li>
          <li><strong>03</strong> Tone-up</li>
        </ul>
        <p class="qam-suncare-event-disclaimer">Selected products only.</p>
      </div>
    </section>


    <div class="qam-section-head qam-section-head-split reveal qam-suncare-cards-head">
      <div>
        <span>The Summer Edit</span>
        <p>Three finishes for summer light. Shop the sunscreens featured in this event.</p>
      </div>
      <a href="shop.php?category=suncare" class="qam-link-secondary">Shop the event</a>
    </div>

    <div class="qam-sale-products-grid qam-suncare-product-grid reveal-stagger">
      <?php foreach ($saleProducts as $index => $product): ?>
        <?php
          $saleDetail = qamSaleDetail($product, $saleDetails);
          $salePrice = qamSalePrice($product, $saleDetails);
          $saleOriginalPrice = (float) ($product['originalPrice'] ?? $product['price'] ?? 0);
          $saleDescription = qamProductNote($product, $productNotes);
          $canPurchase = qamHasPurchasablePrice($product, $salePrice);
          $hasValidSale = $canPurchase && $salePrice !== null && $saleOriginalPrice > (float) $salePrice;
        ?>
        <article class="qam-suncare-card">
          <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="qam-suncare-card-media">
            <img
              src="<?php echo htmlspecialchars($product['image']); ?>"
              alt="<?php echo htmlspecialchars($product['name']); ?>"
              loading="lazy"
              decoding="async"
            />
          </a>

          <div class="qam-suncare-card-body">
            <span class="qam-suncare-card-finish">
              <?php echo str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?> / <?php echo htmlspecialchars($saleDetail['label']); ?>
            </span>
            <h3 class="qam-suncare-card-title">
              <a href="product.php?id=<?php echo urlencode($product['id']); ?>">
                <?php echo htmlspecialchars($product['name']); ?>
              </a>
            </h3>

            <?php if ($hasValidSale): ?>
              <div class="qam-suncare-card-price">
                <strong>$<?php echo number_format((float) $salePrice, 2); ?></strong>
                <del>$<?php echo number_format($saleOriginalPrice, 2); ?></del>
                <span class="qam-suncare-card-save"><?php echo (int) $saleDetail['discount']; ?>% off</span>
              </div>
            <?php elseif ($canPurchase): ?>
              <div class="qam-suncare-card-price">
                <strong>$<?php echo number_format($saleOriginalPrice, 2); ?></strong>
              </div>
            <?php else: ?>
              <p class="qam-suncare-card-status">View details for availability</p>
            <?php endif; ?>

            <?php if ($canPurchase): ?>
              <button
                data-action="add-cart"
                data-id="<?php echo htmlspecialchars($product['id']); ?>"
                data-name="<?php echo htmlspecialchars($product['name']); ?>"
                data-price="<?php echo htmlspecialchars((string) $salePrice); ?>"
                data-image="<?php echo htmlspecialchars($product['image']); ?>"
                class="qam-suncare-card-cta"
                type="button"
              >
                Add to cart
              </button>
            <?php else: ?>
              <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="qam-suncare-card-cta qam-suncare-card-cta-link">
                View product
              </a>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <div class="qam-folio" aria-hidden="true"><span>Lumenora &middot; The Quiet Ritual Issue</span></div>

  <section class="qam-best" aria-labelledby="qam-best-title">
    <!-- Top Introduction -->
    <div class="qam-best-heading reveal">
      <div class="qam-best-intro">
        <span class="qam-issue-kicker">The Proven Edit</span>
        <h2 id="qam-best-title">Best Sellers, treated like cover stars.</h2>
      </div>
      <p class="qam-best-description">
        A ranked beauty desk edit of the formulas with the strongest repeat ritual energy: tactile, calm, and made for skin that catches light. The products readers keep on the shelf after the first bottle is finished.
      </p>
    </div>

    <!-- Bottom Conveyor Belt -->
    <div class="qam-best-conveyor reveal" data-editorial-conveyor>
      <div class="qam-best-track">
        <?php
        // Duplicate products to create seamless infinite scroll loop
        $conveyorProducts = array_merge($bestProducts, $bestProducts); 
        foreach ($conveyorProducts as $index => $product): 
          $bestDescription = qamBestSellerNote($product, $bestSellerNotes);
        ?>
          <div class="qam-conveyor-card">
            <article class="qam-unified-card">
              <div class="qam-card-media">
                <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="qam-card-image-link">
                  <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" loading="lazy" />
                </a>
                <span class="qam-card-badge">BEST</span>
                <button
                  data-wishlist-id="<?php echo htmlspecialchars($product['id']); ?>"
                  data-action="toggle-wish"
                  data-id="<?php echo htmlspecialchars($product['id']); ?>"
                  data-name="<?php echo htmlspecialchars($product['name']); ?>"
                  data-price="<?php echo htmlspecialchars($product['price']); ?>"
                  data-image="<?php echo htmlspecialchars($product['image']); ?>"
                  class="qam-card-wish-btn"
                  aria-label="Add <?php echo htmlspecialchars($product['name']); ?> to wishlist"
                >
                  <i class="fa-regular fa-heart"></i>
                </button>
                <div class="qam-quick-view-trigger">
                  <button
                    class="qam-quick-view-btn"
                    type="button"
                    <?php echo qamQuickViewAttrs($product, $product['price'], $bestDescription); ?>
                  >
                    QUICK VIEW
                  </button>
                </div>
              </div>
              <div class="qam-card-info">
                <span class="qam-card-category"><?php echo htmlspecialchars($product['type']); ?> / <?php echo htmlspecialchars($product['skinType']); ?></span>
                <?php echo qamRatingMarkup($product); ?>
                <h3 class="qam-card-title">
                  <a href="product.php?id=<?php echo urlencode($product['id']); ?>"><?php echo htmlspecialchars($product['name']); ?></a>
                </h3>
                <div class="qam-card-price">
                  <strong>$<?php echo number_format((float) $product['price'], 2); ?></strong>
                </div>
              </div>
              <button
                data-action="add-cart"
                data-id="<?php echo htmlspecialchars($product['id']); ?>"
                data-name="<?php echo htmlspecialchars($product['name']); ?>"
                data-price="<?php echo htmlspecialchars($product['price']); ?>"
                data-image="<?php echo htmlspecialchars($product['image']); ?>"
                class="qam-card-add-btn"
                type="button"
              >
                ADD TO CART
              </button>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
      <button class="qam-conveyor-toggle" type="button" aria-label="Pause best seller carousel" data-conveyor-toggle>
        <i class="fa-solid fa-pause" aria-hidden="true"></i>
      </button>
    </div>
  </section>

  <div class="qam-folio" aria-hidden="true"><span>Lumenora &middot; The Quiet Ritual Issue</span></div>

  <section class="qam-products" aria-labelledby="qam-products-title">
    <div class="qam-section-head qam-section-head-split reveal">
      <div>
        <span>Lumenora Products</span>
        <h2 id="qam-products-title">A composed shelf, edited for skin.</h2>
        <p>Eight essentials from the Lumenora catalog, previewed like a beauty desk spread before the full shop opens.</p>
      </div>
      <a href="shop.php" class="qam-link-secondary">Show More</a>
    </div>

    <div class="qam-product-gallery reveal-stagger">
      <?php foreach ($previewProducts as $product): ?>
        <?php $previewDescription = qamProductNote($product, $productNotes); ?>
        <div style="max-width: 280px; width: 100%; margin: 0 auto;">
          <article class="qam-unified-card">
            <div class="qam-card-media">
              <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="qam-card-image-link">
                <img
                  src="<?php echo htmlspecialchars($product['image']); ?>"
                  alt="<?php echo htmlspecialchars($product['name']); ?>"
                  loading="lazy"
                />
              </a>
              <button
                data-wishlist-id="<?php echo htmlspecialchars($product['id']); ?>"
                data-action="toggle-wish"
                data-id="<?php echo htmlspecialchars($product['id']); ?>"
                data-name="<?php echo htmlspecialchars($product['name']); ?>"
                data-price="<?php echo htmlspecialchars($product['price']); ?>"
                data-image="<?php echo htmlspecialchars($product['image']); ?>"
                class="qam-card-wish-btn"
                type="button"
                aria-label="Add <?php echo htmlspecialchars($product['name']); ?> to wishlist"
              >
                <i class="fa-regular fa-heart"></i>
              </button>
              <div class="qam-quick-view-trigger">
                <button
                  class="qam-quick-view-btn"
                  type="button"
                  <?php echo qamQuickViewAttrs($product, $product['price'], $previewDescription); ?>
                >
                  QUICK VIEW
                </button>
              </div>
            </div>

            <div class="qam-card-info">
              <span class="qam-card-category"><?php echo htmlspecialchars($product['type']); ?> / <?php echo htmlspecialchars($product['skinType']); ?></span>
              <?php echo qamRatingMarkup($product); ?>
              <h3 class="qam-card-title">
                <a href="product.php?id=<?php echo urlencode($product['id']); ?>">
                  <?php echo htmlspecialchars($product['name']); ?>
                </a>
              </h3>
              <div class="qam-card-price">
                <strong>$<?php echo number_format((float) $product['price'], 2); ?></strong>
              </div>
            </div>

            <button
              data-action="add-cart"
              data-id="<?php echo htmlspecialchars($product['id']); ?>"
              data-name="<?php echo htmlspecialchars($product['name']); ?>"
              data-price="<?php echo htmlspecialchars($product['price']); ?>"
              data-image="<?php echo htmlspecialchars($product['image']); ?>"
              class="qam-card-add-btn"
              type="button"
            >
              Add To Cart
            </button>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <div class="qam-folio" aria-hidden="true"><span>Lumenora &middot; The Quiet Ritual Issue</span></div>

  <section class="qam-ritual" aria-labelledby="qam-ritual-title">
    <div class="qam-ritual-image reveal">
      <picture>
        <source srcset="images/Editorial/ritual-edit.webp" type="image/webp">
        <img
          src="images/Editorial/ritual-edit.png"
          alt="Lumenora morning skincare ritual with cream jar"
          width="1536"
          height="2048"
          loading="lazy"
          decoding="async"
        />
      </picture>
    </div>

    <div class="qam-ritual-copy reveal">
      <span class="qam-issue-kicker">The Ritual Edit</span>
      <h2 id="qam-ritual-title">A routine with fewer, better gestures.</h2>
      <p>
        Lumenora edits the bathroom shelf into a calm sequence: one reset, one treatment, one veil of comfort, one layer of light.
      </p>

      <div class="qam-ritual-grid">
        <?php foreach ($ritualSteps as $step): ?>
          <a href="<?php echo htmlspecialchars($step['href']); ?>" class="qam-ritual-step">
            <span><?php echo htmlspecialchars($step['step']); ?></span>
            <strong><?php echo htmlspecialchars($step['name']); ?></strong>
            <small><?php echo htmlspecialchars($step['copy']); ?></small>
          </a>
        <?php endforeach; ?>
      </div>

      <a href="quiz.php" class="qam-link-secondary reveal" style="margin-top: 3rem; display: inline-block;">
        Take the Skin Quiz
      </a>
    </div>
  </section>

  <div class="qam-folio" aria-hidden="true"><span>Lumenora &middot; The Quiet Ritual Issue</span></div>

  <section class="qam-reviews" aria-labelledby="qam-reviews-title">
    <div class="qam-section-head reveal">
      <span>Customer Reviews</span>
      <h2 id="qam-reviews-title">Notes from routines already in motion.</h2>
      <p>Real shelf notes, rewritten with the same quiet editorial voice as the rest of the issue.</p>
    </div>

    <div class="qam-review-grid reveal-stagger">
      <?php foreach ($customerReviews as $review): ?>
        <article class="qam-review-card reveal">
          <div class="qam-quote-wrapper">
            <span class="qam-quote-bg">“</span>
            <span class="qam-review-stars"><?php echo htmlspecialchars($review['rating']); ?> rating</span>
            <blockquote><?php echo htmlspecialchars($review['quote']); ?></blockquote>
          </div>
          <div class="d-flex align-items-center gap-3">
            <div class="qam-review-avatar">
              <?php echo htmlspecialchars(substr($review['name'], 0, 1)); ?>
            </div>
            <div>
              <strong><?php echo htmlspecialchars($review['name']); ?></strong>
              <small><?php echo htmlspecialchars($review['detail']); ?></small>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <div class="qam-folio" aria-hidden="true"><span>Lumenora &middot; The Quiet Ritual Issue</span></div>

  <section class="qam-letter" aria-labelledby="qam-letter-title">
    <div class="qam-letter-inner reveal">
      <span>The Lumenora Letter</span>
      <h2 id="qam-letter-title">Notes on skin, texture, and light.</h2>
      <p>Receive quiet routine edits, new launches, and private offers from the Lumenora studio.</p>
      <form action="subscribe.php" method="POST" class="qam-letter-form">
        <input
          type="email"
          name="email"
          placeholder="your@email.com"
          required
          aria-label="Email address for newsletter"
        />
        <button type="submit">Subscribe</button>
      </form>
    </div>
  </section>

  <div class="qam-qv-modal" id="quickViewModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="quickViewTitle">
    <button class="qam-qv-backdrop" type="button" data-qv-close aria-label="Close quick view"></button>
    <div class="qam-qv-content" role="document">
      <button class="qam-qv-close" type="button" data-qv-close aria-label="Close quick view">&times;</button>
      <div class="qam-qv-image" data-qv-image></div>
      <div class="qam-qv-info" data-qv-info></div>
    </div>
  </div>
</main>

<?php
require_once 'footer.php';
?>
