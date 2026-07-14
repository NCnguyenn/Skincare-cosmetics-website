<?php
require_once 'db.php';
require_once 'header.php';

function ecFillProductSelection(array $preferred, array $catalog, int $limit): array {
    $selected = [];
    $seen = [];
    foreach (array_merge($preferred, $catalog) as $product) {
        $id = (string) ($product['id'] ?? '');
        if ($id === '' || isset($seen[$id])) {
            continue;
        }
        $seen[$id] = true;
        $selected[] = $product;
        if (count($selected) === $limit) {
            break;
        }
    }
    return $selected;
}

function ecFirstProductInCategory(array $catalog, string $category): ?array {
    foreach ($catalog as $product) {
        if (strcasecmp((string) ($product['category'] ?? ''), $category) === 0) {
            return $product;
        }
    }
    return null;
}

function ecHomeEsc($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function ecHomeProductHasImage(?array $product): bool {
    if ($product === null) {
        return false;
    }
    $rawImage = trim((string) ($product['image'] ?? ''));
    if ($rawImage === '') {
        return false;
    }
    $imagePath = rawurldecode((string) (parse_url($rawImage, PHP_URL_PATH) ?? ''));
    return is_file(__DIR__ . '/' . ltrim(str_replace('\\', '/', $imagePath), '/'));
}

function ecFirstRenderableProduct(array $products): ?array {
    foreach ($products as $product) {
        if (ecHomeProductHasImage($product)) {
            return $product;
        }
    }
    return null;
}

$allProducts = getProducts();
$newProducts = ecFillProductSelection(getNewArrivals(4), $allProducts, 4);
$bestProducts = ecFillProductSelection(getBestSellers(4), $allProducts, 4);
$heroProduct = ecFirstRenderableProduct(array_merge($newProducts, $bestProducts, $allProducts));
$featureProducts = ecFillProductSelection(
    getProductsByIds([
        'The-Ordinary-Niacinamide-10%',
        'Vitamin-C-15%-Brightening-Ampoule',
        'Mugwort-Calming-Cream',
    ]),
    $allProducts,
    3
);
$featureLead = ecFirstRenderableProduct($featureProducts) ?? $heroProduct;

$categoryCards = [
    [
        'label' => 'Skin',
        'category' => 'Skincare',
        'href' => 'shop.php?category=skincare',
        'copy' => 'Cleansers, treatments and moisturizers selected for a considered routine.',
    ],
    [
        'label' => 'Body',
        'category' => 'Bodycare',
        'href' => 'shop.php?category=bodycare',
        'copy' => 'Daily body care chosen for texture, comfort and repeat use.',
    ],
    [
        'label' => 'Sun',
        'category' => 'Suncare',
        'href' => 'shop.php?category=suncare',
        'copy' => 'Everyday protection across lightweight, mineral and outdoor formulas.',
    ],
];
?>

<main class="ec-home">
  <section class="ec-home-hero" aria-labelledby="ec-home-title">
    <div class="ec-home-hero__copy reveal">
      <p class="ec-kicker">THE LUMENORA SELECTION</p>
      <h1 id="ec-home-title" class="ec-home-hero__title">Beauty worth knowing.</h1>
      <p class="ec-home-hero__dek">Independent and established beauty, selected across skin, body and sun with a clear point of view.</p>
      <div class="ec-actions">
        <a href="shop.php" class="ec-button ec-button--dark">SHOP THE SELECTION</a>
        <a href="shop.php#brand-filter" class="ec-text-link">EXPLORE BRANDS</a>
      </div>
    </div>

    <div class="ec-home-hero__media reveal">
      <?php if ($heroProduct !== null && !empty($heroProduct['image'])): ?>
        <a href="product.php?id=<?php echo urlencode((string) $heroProduct['id']); ?>" class="ec-home-hero__image-link">
          <img
            src="<?php echo ecHomeEsc($heroProduct['image']); ?>"
            alt="<?php echo ecHomeEsc($heroProduct['name']); ?>"
            width="960"
            height="1200"
            fetchpriority="high"
          >
        </a>
        <p class="ec-home-hero__credit">
          Featured / <?php echo ecHomeEsc($heroProduct['brand'] ?? ''); ?> / <?php echo ecHomeEsc($heroProduct['name']); ?>
        </p>
      <?php endif; ?>
    </div>
  </section>

  <section class="ec-standard" aria-label="The Lumenora standard">
    <article class="ec-standard__item">
      <span>01</span>
      <h2>AUTHENTIC PRODUCTS</h2>
      <p>Products are presented with clear brand, formula and catalog information.</p>
    </article>
    <article class="ec-standard__item">
      <span>02</span>
      <h2>CONSIDERED SELECTION</h2>
      <p>A focused shelf across established names and independent beauty.</p>
    </article>
    <article class="ec-standard__item">
      <span>03</span>
      <h2>CLEAR PRODUCT GUIDANCE</h2>
      <p>Shop by category, formula and skin compatibility without the guesswork.</p>
    </article>
  </section>

  <?php if (!empty($newProducts)): ?>
    <section class="ec-new ec-section" aria-labelledby="ec-new-title">
      <header class="ec-section-head reveal">
        <div>
          <p class="ec-kicker">RECENTLY ADDED</p>
          <h2 id="ec-new-title">New &amp; Noted</h2>
        </div>
        <a href="shop.php?sort=new" class="ec-text-link">VIEW ALL / <?php echo count($allProducts); ?></a>
      </header>
      <div class="ec-product-grid reveal-stagger">
        <?php foreach ($newProducts as $cardIndex => $product): ?>
          <?php
          $productCardVariant = 'standard';
          $productCardColClass = '';
          include __DIR__ . '/partials/product-card.php';
          ?>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

  <section class="ec-feature" aria-labelledby="ec-feature-title">
    <div class="ec-feature__media reveal">
      <?php if ($featureLead !== null && !empty($featureLead['image'])): ?>
        <img
          src="<?php echo ecHomeEsc($featureLead['image']); ?>"
          alt="<?php echo ecHomeEsc($featureLead['name']); ?>"
          width="960"
          height="1100"
          loading="lazy"
          decoding="async"
        >
      <?php endif; ?>
    </div>
    <div class="ec-feature__copy reveal">
      <p class="ec-kicker">The Feature / Focused Treatments</p>
      <h2 id="ec-feature-title">The Feature</h2>
      <p>Three focused formulas selected from the current catalog for customers comparing treatment textures, ingredients and finish.</p>
      <ol class="ec-feature__list">
        <?php foreach ($featureProducts as $index => $product): ?>
          <li>
            <span><?php echo str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?></span>
            <a href="product.php?id=<?php echo urlencode((string) $product['id']); ?>">
              <strong><?php echo ecHomeEsc($product['brand'] ?? ''); ?></strong>
              <?php echo ecHomeEsc($product['name']); ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ol>
      <a href="shop.php?type=serums" class="ec-button ec-button--light">SHOP TREATMENTS</a>
    </div>
  </section>

  <?php if (!empty($bestProducts)): ?>
    <section class="ec-best ec-section" aria-labelledby="ec-best-title">
      <header class="ec-section-head reveal">
        <div>
          <p class="ec-kicker">THE CURRENT RANKING</p>
          <h2 id="ec-best-title">Best Sellers</h2>
        </div>
        <a href="shop.php?sort=best" class="ec-text-link">SHOP BEST SELLERS</a>
      </header>
      <div class="ec-product-grid reveal-stagger">
        <?php foreach ($bestProducts as $cardIndex => $product): ?>
          <?php
          $productCardVariant = 'ranked';
          $productCardColClass = '';
          include __DIR__ . '/partials/product-card.php';
          ?>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

  <section class="ec-categories ec-section" aria-labelledby="ec-categories-title">
    <header class="ec-section-head reveal">
      <div>
        <p class="ec-kicker">THE CATEGORY INDEX</p>
        <h2 id="ec-categories-title">Shop by Category</h2>
      </div>
    </header>
    <div class="ec-category-grid">
      <?php foreach ($categoryCards as $categoryCard): ?>
        <?php
        $categoryProducts = array_values(array_filter($allProducts, static function (array $product) use ($categoryCard): bool {
            return strcasecmp((string) ($product['category'] ?? ''), $categoryCard['category']) === 0;
        }));
        $categoryProduct = ecFirstRenderableProduct($categoryProducts) ?? ecFirstProductInCategory($allProducts, $categoryCard['category']);
        ?>
        <a href="<?php echo ecHomeEsc($categoryCard['href']); ?>" class="ec-category-card reveal">
          <?php if ($categoryProduct !== null && !empty($categoryProduct['image'])): ?>
            <img
              src="<?php echo ecHomeEsc($categoryProduct['image']); ?>"
              alt=""
              width="720"
              height="900"
              loading="lazy"
              decoding="async"
            >
          <?php endif; ?>
          <span class="ec-category-card__overlay">
            <strong><?php echo ecHomeEsc($categoryCard['label']); ?></strong>
            <small><?php echo ecHomeEsc($categoryCard['copy']); ?></small>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="ec-newsletter" aria-labelledby="ec-newsletter-title">
    <div>
      <p class="ec-kicker">NOTES FROM THE BEAUTY DESK</p>
      <h2 id="ec-newsletter-title">A considered inbox.</h2>
      <p>New launches, useful product notes and selected offers — sent with restraint.</p>
    </div>
    <form class="ec-newsletter__form" action="#" method="post">
      <label class="visually-hidden" for="ec-newsletter-email">Email address</label>
      <input id="ec-newsletter-email" name="email" type="email" autocomplete="email" placeholder="Email address" required>
      <button type="submit">SUBSCRIBE</button>
    </form>
  </section>
</main>

<?php require_once 'footer.php'; ?>
