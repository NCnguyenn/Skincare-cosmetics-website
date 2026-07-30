<?php
require_once 'db.php';
require_once __DIR__ . '/lib/home_catalog.php';
require_once 'header.php';

function ecHomeEsc($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$allProducts = getProducts();
$brandOptions = ecHomeBrandOptions($allProducts);
$recommendedProducts = ecHomeRecommendedProducts($allProducts, 8, __DIR__);
$sequenceProducts = array_slice($recommendedProducts, 0, 3);
$compositionProducts = array_slice($recommendedProducts, 3, 2);
$newEditProducts = ecHomeNewEditProducts($allProducts, 5, [], __DIR__);
$journalPosts = array_slice(getBlogPosts(), 0, 3);

$skinGoals = [
    [
        'title' => 'AWAKEN',
        'image' => 'images/editorial-reference/collection-skincare.webp',
        'href' => 'shop.php?categories[]=skincare#catalog',
    ],
    [
        'title' => 'NURTURE',
        'image' => 'images/editorial-reference/collection-bodycare.webp',
        'href' => 'shop.php?categories[]=bodycare#catalog',
    ],
    [
        'title' => 'RESTORE',
        'image' => 'images/editorial-reference/collection-suncare.webp',
        'href' => 'shop.php?categories[]=suncare#catalog',
    ],
    [
        'title' => 'PROLONG',
        'image' => 'images/editorial-reference/collection-fragrance.webp',
        'href' => 'shop.php#catalog',
    ],
];

$ritualTiles = [
    [
        'eyebrow' => '01. CLEANSE',
        'title' => 'Cleanse',
        'subtitle' => 'Polish gently. Remove what you don’t need.',
        'image' => 'images/editorial-reference/ritual-cleanse.webp',
        'href' => 'shop.php?categories[]=cleansers#catalog',
        'link' => 'SHOP CLEANSERS →',
    ],
    [
        'eyebrow' => '02. TREAT',
        'title' => 'Treat',
        'subtitle' => 'Nourish and support. Target what your skin needs most.',
        'image' => 'images/editorial-reference/ritual-treat.webp',
        'href' => 'shop.php?categories[]=serums#catalog',
        'link' => 'SHOP TREATMENTS →',
    ],
    [
        'eyebrow' => '03. PROTECT',
        'title' => 'Protect',
        'subtitle' => 'Shield and defend. Support your skin better all day.',
        'image' => 'images/editorial-reference/ritual-protect.webp',
        'href' => 'shop.php?categories[]=suncare#catalog',
        'link' => 'SHOP SUNCARE →',
    ],
];

$newsletterStatus = '';
if (isset($_GET['subscribed'])) {
    $newsletterStatus = $_GET['subscribed'] === '1'
        ? 'Thank you for subscribing.'
        : 'Please enter a valid email address.';
}
?>

<div class="ec-home editorial-commerce-home">
  <section class="ec-home-hero" aria-labelledby="ec-home-title">
    <div class="ec-home-hero__media">
      <img
        class="ec-home-hero__image"
        src="images/editorial-reference/home-hero.webp"
        alt="A considered skincare ritual arranged on warm stone"
        width="1920"
        height="1080"
        loading="eager"
        fetchpriority="high"
        decoding="async"
      >
    </div>
    <div class="ec-home-hero__content">
      <p class="ec-home-kicker">THE CURATED EDIT</p>
      <h1 id="ec-home-title">Less routine.<br>More ritual.</h1>
      <p class="ec-home-hero__subtitle">Thoughtfully formulated skincare for daily elevated moments.</p>
      <a href="shop.php" class="ec-home-button ec-home-button--light">SHOP THE EDIT</a>
    </div>
  </section>

  <nav class="ec-home-category-ticker" aria-label="Category Navigation">
    <div class="ec-home-category-ticker__inner ec-home-shell">
      <div class="ec-home-category-ticker__list">
        <a href="shop.php?categories[]=skincare" class="ec-home-category-ticker__link">ALL SKINCARE</a>
        <a href="shop.php?categories[]=serums" class="ec-home-category-ticker__link">SERUMS</a>
        <a href="shop.php?categories[]=moisturizers" class="ec-home-category-ticker__link">MOISTURIZERS &amp; NIGHT CREAMS</a>
        <a href="shop.php?categories[]=cleansers" class="ec-home-category-ticker__link">CLEANSERS</a>
        <a href="shop.php?categories[]=eye-lip" class="ec-home-category-ticker__link">EYE &amp; LIP CARE</a>
        <a href="shop.php?categories[]=suncare" class="ec-home-category-ticker__link">SUNCARE</a>
        <a href="shop.php?categories[]=exfoliators" class="ec-home-category-ticker__link">EXFOLIATORS</a>
      </div>
      <a href="shop.php" class="ec-home-category-ticker__all">EXPLORE ALL BEAUTY &rarr;</a>
    </div>
  </nav>

  <section class="ec-home-skin-goals ec-home-section ec-home-shell" aria-labelledby="ec-skin-goals-title">
    <header class="ec-home-collection-intro">
      <p class="ec-home-kicker">PHILOSOPHY &amp; FORMULA</p>
      <h2 id="ec-skin-goals-title">Four shelves. Many hours.</h2>
      <p>Skin, body, sun, and fragrance — curated across independent and established brands for how they work in ritual, not in isolation.</p>
    </header>
    <div class="ec-home-skin-goals__grid">
      <?php foreach ($skinGoals as $goal): ?>
        <a class="ec-home-goal-card" href="<?php echo ecHomeEsc($goal['href']); ?>">
          <img src="<?php echo ecHomeEsc($goal['image']); ?>" alt="<?php echo ecHomeEsc($goal['title']); ?>" width="640" height="480" loading="lazy" decoding="async">
          <div class="ec-home-goal-card__overlay"></div>
          <span><?php echo ecHomeEsc($goal['title']); ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="ec-home-trust" aria-label="Lumenora standards">
    <div class="ec-home-trust__grid ec-home-shell">
      <div><strong>AUTHENTIC &amp; INDEPENDENT</strong><span>Curated with care</span></div>
      <div><strong>FREE SHIPPING $50+</strong><span>On all orders</span></div>
      <div><strong>SAMPLES WITH EVERY ORDER</strong><span>Try before you commit</span></div>
      <div><strong>EASY 30-DAY RETURNS</strong><span>Shop with confidence</span></div>
    </div>
  </section>

  <section class="ec-home-brand-rail ec-home-shell" aria-labelledby="ec-home-brand-title">
    <div class="ec-home-brand-rail__heading">
      <p class="ec-home-kicker">THE HOUSES WE CURATE</p>
    </div>
    <nav class="ec-home-brand-rail__list" aria-label="Brands we carry">
      <?php foreach ($brandOptions as $brandKey => $brandName): ?>
        <a href="<?php echo ecHomeEsc('shop.php?' . http_build_query(['brands' => [$brandKey]]) . '#catalog'); ?>"><?php echo ecHomeEsc($brandName); ?></a>
      <?php endforeach; ?>
      <a class="ec-home-brand-rail__all" href="shop.php#catalog">EXPLORE ALL BRANDS <span aria-hidden="true">&rarr;</span></a>
    </nav>
  </section>

  <?php if ($sequenceProducts !== []): ?>
    <section class="ec-home-sequence ec-home-section ec-home-shell" aria-labelledby="ec-home-sequence-title">
      <div class="ec-home-sequence__grid">
        <div class="ec-home-sequence__media">
          <img src="images/editorial-reference/morning-sequence.webp" alt="Morning skincare products arranged in soft botanical light" width="1200" height="800" loading="lazy" decoding="async">
        </div>
        <div class="ec-home-sequence__copy">
          <p class="ec-home-kicker">A DAILY RITUAL</p>
          <h2 id="ec-home-sequence-title">Morning Sequence</h2>
          <p class="ec-home-sequence__subtitle">Three intentional steps designed to awaken and protect — your skin can meet the day with calm and clarity.</p>
          <ol class="ec-home-sequence__products">
            <?php foreach ($sequenceProducts as $sequenceProduct): ?>
              <li>
                <a href="product.php?id=<?php echo urlencode((string) ($sequenceProduct['id'] ?? '')); ?>">
                  <div class="ec-home-sequence__info">
                    <small><?php echo ecHomeEsc($sequenceProduct['brand'] ?? 'Lumenora'); ?></small>
                    <strong><?php echo ecHomeEsc($sequenceProduct['name'] ?? ''); ?></strong>
                    <em><?php echo ecHomeEsc($sequenceProduct['type'] ?? 'Daily care'); ?></em>
                  </div>
                  <b class="ec-home-sequence__price">$<?php echo ecHomeEsc(number_format((float) ($sequenceProduct['price'] ?? 0), 2)); ?></b>
                </a>
              </li>
            <?php endforeach; ?>
          </ol>
          <a href="shop.php#catalog" class="ec-home-arrow-link">SHOP THE ROUTINE <span aria-hidden="true">&rarr;</span></a>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php if ($compositionProducts !== []): ?>
    <section class="ec-home-compositions ec-home-section ec-home-shell" aria-labelledby="ec-compositions-title">
      <div class="ec-home-compositions__heading">
        <p class="ec-home-kicker">CURATED BOTANICALS</p>
        <h2 id="ec-compositions-title">Compositions for the Skin</h2>
        <p>Formulated to perform in harmony. Designed for your skin's natural balance.</p>
      </div>
      <div class="ec-home-compositions__feature">
        <img src="images/editorial-reference/compositions-feature.webp" alt="Cream and serum composition on warm stone" width="1200" height="800" loading="lazy" decoding="async">
      </div>
      <div class="ec-home-compositions__products">
        <?php foreach ($compositionProducts as $cardIndex => $product): ?>
          <?php
            $product['tag'] = ['code' => 'SPECIAL_EDIT', 'label' => 'SPECIAL EDIT'];
            $productCardVariant = 'standard';
            $productCardColClass = '';
            include __DIR__ . '/partials/product-card.php';
          ?>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

  <section class="ec-home-brand-story" aria-labelledby="ec-home-brand-story-title">
    <div class="ec-home-brand-story__copy">
      <p class="ec-home-kicker">STATEMENT FORMULAS</p>
      <h2 id="ec-home-brand-story-title">Many houses.<br>One considered edit.</h2>
      <p>A considered edit of favourites from independent and established houses, chosen to work beautifully together.</p>
      <a href="shop.php#catalog" class="ec-home-button ec-home-button--light">DISCOVER &rarr;</a>
    </div>
    <div class="ec-home-brand-story__media" aria-hidden="true">
      <img src="images/editorial-reference/campaign-oxblood.webp" alt="Macro photo of dark botanical foliage" width="1200" height="780" loading="lazy" decoding="async">
    </div>
  </section>

  <section class="ec-home-quiz-panel ec-home-section ec-home-shell" aria-labelledby="ec-home-quiz-title">
    <div class="ec-home-quiz-panel__media">
      <img src="images/editorial-reference/beauty-quiz.webp" alt="A warm tabletop skincare ritual with candle and serum" width="1200" height="720" loading="lazy" decoding="async">
    </div>
    <div class="ec-home-quiz-panel__copy">
      <p class="ec-home-kicker">PERSONALIZED RITUAL</p>
      <h2 id="ec-home-quiz-title">Take the Beauty Quiz</h2>
      <p>Answer a few quick questions about your skin, lifestyle, and what matters most to your routine.</p>
      <ul>
        <li>Personalized product recommendations</li>
        <li>Results from real routines</li>
        <li>Curated for you, not everyone else</li>
      </ul>
      <a href="quiz.php" class="ec-home-button ec-home-button--ink">START QUIZ</a>
    </div>
  </section>

  <section class="ec-home-ritual ec-home-section ec-home-shell" aria-labelledby="ec-ritual-title">
    <header class="ec-home-heading ec-home-heading--split">
      <div>
        <p class="ec-home-kicker">THE THREE STEPS</p>
        <h2 id="ec-ritual-title">CLEANSE. TREAT. PROTECT.</h2>
      </div>
      <p class="ec-home-heading__subtitle">Every product is formulated to work together in seamless harmony.</p>
    </header>
    <div class="ec-home-ritual__grid">
      <?php foreach ($ritualTiles as $tile): ?>
        <article class="ec-home-ritual__tile">
          <a href="<?php echo ecHomeEsc($tile['href']); ?>" class="ec-home-ritual__media">
            <img src="<?php echo ecHomeEsc($tile['image']); ?>" alt="<?php echo ecHomeEsc($tile['title']); ?>" width="900" height="600" loading="lazy" decoding="async">
          </a>
          <div class="ec-home-ritual__content">
            <p class="ec-home-kicker"><?php echo ecHomeEsc($tile['eyebrow']); ?></p>
            <h3><?php echo ecHomeEsc($tile['title']); ?></h3>
            <?php if (!empty($tile['subtitle'])): ?>
              <p class="ec-home-ritual__desc"><?php echo ecHomeEsc($tile['subtitle']); ?></p>
            <?php endif; ?>
            <a href="<?php echo ecHomeEsc($tile['href']); ?>" class="ec-home-arrow-link"><?php echo ecHomeEsc($tile['link']); ?></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <?php if ($newEditProducts !== []): ?>
    <section class="ec-home-bestsellers ec-home-new-edit ec-home-section" aria-labelledby="ec-bestsellers-title">
      <div class="ec-home-bestsellers__inner ec-home-new-edit__inner ec-home-shell">
        <header class="ec-home-heading ec-home-heading--split">
          <div>
            <p class="ec-home-kicker">MOST LOVED</p>
            <h2 id="ec-bestsellers-title">BESTSELLERS</h2>
          </div>
          <a href="shop.php#catalog" class="ec-home-arrow-link">VIEW ALL <span aria-hidden="true">&rarr;</span></a>
        </header>
        <div class="ec-home-bestsellers__grid ec-home-new-edit__grid">
          <?php foreach ($newEditProducts as $cardIndex => $product): ?>
            <?php $productCardVariant = 'standard'; $productCardColClass = ''; include __DIR__ . '/partials/product-card.php'; ?>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php
    $dbPosts = getBlogPosts();
    $featuredPost = $dbPosts[0] ?? [
        'id' => 'niacinamide-power',
        'category' => 'BOTANICALS',
        'title' => 'The Power of Niacinamide: Fading Dark Spots and Beyond',
        'image' => 'images/blog/blog_niacinamide_1783691925286.png'
    ];
    $sidePost1 = $dbPosts[1] ?? [
        'id' => 'why-add-serum',
        'category' => 'GUIDE',
        'title' => 'Why You Should Add a Serum To Your Daily Routine',
        'image' => 'images/blog/blog_double_cleanse_1783691945223.png'
    ];
    $sidePost2 = $dbPosts[2] ?? [
        'id' => 'morning-ritual-guide',
        'category' => 'RITUALS',
        'title' => 'The Ultimate Morning Ritual Guide',
        'image' => 'images/blog/blog_skin_barrier_1783691974387.png'
    ];
  ?>
  <section class="ec-home-journal ec-home-section ec-home-shell" aria-labelledby="ec-home-journal-title">
    <header class="ec-home-heading ec-home-heading--split">
      <div>
        <p class="ec-home-kicker">EDITORIAL &amp; ADVICE</p>
        <h2 id="ec-home-journal-title">THE LUMENORA JOURNAL</h2>
        <p>Insightful stories on modern skincare &amp; conscious living</p>
      </div>
      <a href="blog.php" class="ec-home-arrow-link">VIEW ALL <span aria-hidden="true">&rarr;</span></a>
    </header>
    <div class="ec-home-journal__grid">
      <article class="ec-home-journal__feature">
        <a href="article.php?id=<?php echo urlencode((string) ($featuredPost['id'] ?? 'niacinamide-power')); ?>">
          <div class="ec-home-journal__feature-media">
            <img src="<?php echo ecHomeEsc($featuredPost['image'] ?? 'images/blog/blog_niacinamide_1783691925286.png'); ?>" alt="<?php echo ecHomeEsc($featuredPost['title'] ?? 'The Power of Niacinamide: Fading Dark Spots and Beyond'); ?>" width="1000" height="620" loading="lazy" decoding="async">
          </div>
          <span class="ec-home-journal__tag"><?php echo ecHomeEsc(strtoupper($featuredPost['category'] ?? 'BOTANICALS')); ?></span>
          <h3><?php echo ecHomeEsc($featuredPost['title'] ?? 'The Power of Niacinamide: Fading Dark Spots and Beyond'); ?></h3>
        </a>
      </article>
      <div class="ec-home-journal__list">
        <article class="ec-home-journal__item">
          <a href="article.php?id=<?php echo urlencode((string) ($sidePost1['id'] ?? 'why-add-serum')); ?>">
            <div class="ec-home-journal__item-thumb">
              <img src="<?php echo ecHomeEsc($sidePost1['image'] ?? 'images/blog/blog_double_cleanse_1783691945223.png'); ?>" alt="<?php echo ecHomeEsc($sidePost1['title'] ?? 'Why You Should Add a Serum To Your Daily Routine'); ?>" width="360" height="240" loading="lazy" decoding="async">
            </div>
            <div class="ec-home-journal__item-content">
              <span class="ec-home-journal__tag"><?php echo ecHomeEsc(strtoupper($sidePost1['category'] ?? 'GUIDE')); ?></span>
              <strong><?php echo ecHomeEsc($sidePost1['title'] ?? 'Why You Should Add a Serum To Your Daily Routine'); ?></strong>
            </div>
          </a>
        </article>
        <article class="ec-home-journal__item">
          <a href="article.php?id=<?php echo urlencode((string) ($sidePost2['id'] ?? 'morning-ritual-guide')); ?>">
            <div class="ec-home-journal__item-thumb">
              <img src="<?php echo ecHomeEsc($sidePost2['image'] ?? 'images/blog/blog_skin_barrier_1783691974387.png'); ?>" alt="<?php echo ecHomeEsc($sidePost2['title'] ?? 'The Ultimate Morning Ritual Guide'); ?>" width="360" height="240" loading="lazy" decoding="async">
            </div>
            <div class="ec-home-journal__item-content">
              <span class="ec-home-journal__tag"><?php echo ecHomeEsc($sidePost2['category'] ?? 'RITUALS'); ?></span>
              <strong><?php echo ecHomeEsc($sidePost2['title'] ?? 'The Ultimate Morning Ritual Guide'); ?></strong>
            </div>
          </a>
        </article>
      </div>
    </div>
  </section>

  <section class="ec-home-newsletter" aria-labelledby="ec-newsletter-title">
    <div class="ec-home-newsletter__inner ec-home-shell">
      <div class="ec-home-newsletter__content">
        <p class="ec-home-kicker">THE EDIT, DELIVERED</p>
        <h2 id="ec-newsletter-title">A quieter approach to beauty.</h2>
        <p class="ec-home-newsletter__subtitle">Join for early access to new arrivals, editorial notes, and considered ritual ideas.</p>
      </div>
      <div class="ec-home-newsletter__action">
        <form action="subscribe.php" method="post" class="ec-home-newsletter__form">
          <label class="visually-hidden" for="ec-home-email">Email address</label>
          <input id="ec-home-email" name="email" type="email" autocomplete="email" placeholder="Enter your email" required>
          <button type="submit">SUBSCRIBE</button>
        </form>
        <p class="ec-home-newsletter__status" role="status"><?php echo ecHomeEsc($newsletterStatus); ?></p>
      </div>
      <div class="ec-home-newsletter__media" aria-hidden="true">
        <img src="images/editorial-reference/newsletter-model.jpg" alt="Model portrait" width="600" height="800" loading="lazy" decoding="async">
      </div>
    </div>
  </section>
</div>

<?php require_once 'footer.php'; ?>
