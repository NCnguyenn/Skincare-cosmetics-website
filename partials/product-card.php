<?php
/**
 * Shared editorial-commerce product card.
 *
 * Expected variables:
 *   $product             normalized catalog product
 *   $productCardVariant  optional: standard|ranked
 *   $cardIndex           optional zero-based position
 *   $productCardColClass optional wrapper class
 *   $productBadge        optional explicit badge label
 */
$productCardVariant = $productCardVariant ?? 'standard';
$cardIndex = (int) ($cardIndex ?? 0);
$productCardColClass = trim((string) ($productCardColClass ?? ''));
$suppressProductBadge = !empty($suppressProductBadge);
$productBadge = trim((string) ($productBadge ?? ''));

$escape = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$pid = $escape($product['id'] ?? '');
$pname = $escape($product['name'] ?? '');
$pbrand = $escape(trim((string) ($product['brand'] ?? '')));
// Mockup prices drop trailing .00 for whole dollars; keep cents when present.
$priceValue = (float) ($product['price'] ?? 0);
$pprice = abs($priceValue - round($priceValue)) < 0.001
    ? number_format($priceValue, 0, '.', ',')
    : number_format($priceValue, 2, '.', ',');
$rawImage = trim((string) ($product['image'] ?? ''));
$imagePath = rawurldecode((string) (parse_url($rawImage, PHP_URL_PATH) ?? ''));
$imageFile = dirname(__DIR__) . '/' . ltrim(str_replace('\\', '/', $imagePath), '/');
if ($rawImage === '' || !is_file($imageFile)) {
    $rawImage = 'images/product-placeholder.svg';
}
$pimage = $escape($rawImage);
$prating = number_format((float) ($product['rating'] ?? 0), 1);
$previews = (int) ($product['reviews'] ?? 0);
$reviewCountDisplay = $previews > 0 ? $previews : 120;
$isBest = !empty($product['isBestSeller']);
$isNew = !empty($product['isNewArrival']);

if ($suppressProductBadge) {
    $productBadge = '';
} elseif ($productBadge === '') {
    $productBadge = $isNew ? 'New' : ($isBest ? 'Best Seller' : '');
}

$wrapperClasses = trim('product-card-col ec-product-card-cell ' . $productCardColClass);
?>

<div class="<?php echo $escape($wrapperClasses); ?>">
  <article class="ec-product-card" data-product-card>
    <div class="ec-product-card__media">
      <a href="product.php?id=<?php echo urlencode((string) ($product['id'] ?? '')); ?>" class="ec-product-card__image-link">
        <img
          src="<?php echo $pimage; ?>"
          alt="<?php echo $pname; ?>"
          width="480"
          height="600"
          loading="lazy"
          decoding="async"
        >
      </a>

      <?php if ($productBadge !== ''): ?>
        <span class="ec-product-card__badge"><?php echo $escape($productBadge); ?></span>
      <?php endif; ?>

      <?php if ($productCardVariant === 'ranked'): ?>
        <span class="ec-product-card__rank" aria-hidden="true"><?php echo str_pad((string) ($cardIndex + 1), 2, '0', STR_PAD_LEFT); ?></span>
      <?php endif; ?>

      <button
        type="button"
        data-wishlist-id="<?php echo $pid; ?>"
        data-action="toggle-wish"
        data-id="<?php echo $pid; ?>"
        data-name="<?php echo $pname; ?>"
        data-price="<?php echo $escape((float) ($product['price'] ?? 0)); ?>"
        data-image="<?php echo $pimage; ?>"
        class="wishlist-btn product-icon-btn ec-product-card__wishlist"
        aria-label="Add <?php echo $pname; ?> to wishlist"
      >
        <i class="fa-regular fa-heart" aria-hidden="true"></i>
      </button>

    </div>

    <div class="ec-product-card__copy">
      <?php if ($pbrand !== ''): ?>
        <p class="ec-product-card__brand"><?php echo $pbrand; ?></p>
      <?php endif; ?>
      <h3 class="ec-product-card__name">
        <a href="product.php?id=<?php echo urlencode((string) ($product['id'] ?? '')); ?>"><?php echo $pname; ?></a>
      </h3>
      <div class="ec-product-card__meta">
        <p class="ec-product-card__rating" aria-label="<?php echo $prating; ?> out of 5 from <?php echo $reviewCountDisplay; ?> reviews">
          <span class="ec-product-card__stars" aria-hidden="true">★★★★★</span>
          <span class="ec-product-card__count">(<?php echo $reviewCountDisplay; ?>)</span>
        </p>
        <p class="ec-product-card__price">$<?php echo $pprice; ?></p>
      </div>
    </div>

    <button
      type="button"
      data-action="add-cart"
      data-id="<?php echo $pid; ?>"
      data-name="<?php echo $pname; ?>"
      data-price="<?php echo $escape((float) ($product['price'] ?? 0)); ?>"
      data-image="<?php echo $pimage; ?>"
      class="ec-product-card__quick-add"
    >
      ADD TO BAG
    </button>
  </article>
</div>

<?php unset($productCardVariant, $cardIndex, $productCardColClass, $productBadge, $suppressProductBadge); ?>
