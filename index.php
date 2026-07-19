<?php
require_once 'db.php';
require_once __DIR__ . '/lib/home_catalog.php';
require_once 'header.php';

function ecHomeEsc($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$allProducts = getProducts();
$renderableProducts = array_values(array_filter($allProducts, 'ecHomeProductHasImage'));
$bestProducts = ecHomeSelectBestSellers($allProducts, 4, [], __DIR__);
$usedIds = array_map('strval', array_column($bestProducts, 'id'));
$ritualProducts = ecHomeRitualProducts($renderableProducts, 4, $usedIds, __DIR__);
$catalogBrands = ecHomeCatalogBrands($allProducts);

$concernCards = [
    [
        'label' => 'HYDRATION',
        'eyebrow' => 'DRYNESS',
        'href' => 'shop.php?search=hydration#catalog',
        'image' => 'images/concern_hydration.jpg',
        'copy' => 'Deep moisture and barrier comfort.',
    ],
    [
        'label' => 'BRIGHTENING',
        'eyebrow' => 'DULLNESS',
        'href' => 'shop.php?search=brightening#catalog',
        'image' => 'images/concern_brightening.jpg',
        'copy' => 'Radiance-focused formulas for an even-looking finish.',
    ],
    [
        'label' => 'SENSITIVITY',
        'eyebrow' => 'BARRIER CARE',
        'href' => 'shop.php?skinType=sensitive#catalog',
        'image' => 'images/concern_sensitivity.jpg',
        'copy' => 'Calm, gentle care for easily unsettled skin.',
    ],
    [
        'label' => 'ANTI-AGING',
        'eyebrow' => 'AGE DEFENCE',
        'href' => 'shop.php?search=anti-aging#catalog',
        'image' => 'images/concern_anti_aging.jpg',
        'copy' => 'Prevent and repair visible signs of ageing.',
    ],
];

$newsletterStatus = '';
if (isset($_GET['subscribed'])) {
    $newsletterStatus = $_GET['subscribed'] === '1'
        ? 'Thank you for subscribing.'
        : 'Please enter a valid email address.';
}
?>

<main class="ec-home">
  <section class="ec-home-hero" aria-labelledby="ec-home-title">
    <picture>
      <source media="(max-width: 767.98px)" srcset="images/hero_editorial_model_new.jpg" type="image/jpeg">
      <source srcset="images/hero_editorial_model_new.jpg" type="image/jpeg">
      <img
        class="ec-home-hero__image"
        src="images/hero_editorial_model_new.jpg"
        alt="Luminous skincare model beside a botanical serum, moisturizer and sunscreen"
        width="1896"
        height="830"
        loading="eager"
        fetchpriority="high"
        decoding="async"
      >
    </picture>
    <div class="ec-home-hero__copy">
      <h1 id="ec-home-title">SKIN, EDITED<br>WITH LIGHT.</h1>
      <div class="ec-home-actions">
        <a href="shop.php#catalog" class="ec-home-button ec-home-button--ink">SHOP THE EDIT</a>
        <a href="quiz.php" class="ec-home-button ec-home-button--outline">TAKE THE QUIZ</a>
      </div>
    </div>
  </section>

  <?php if (count($catalogBrands) >= 2): ?>
    <section class="ec-home-brand-rail" aria-labelledby="ec-brands-title">
      <h2 id="ec-brands-title">DISCOVER THE BRANDS &nbsp;&nbsp;&rarr;</h2>
      <div class="ec-home-brand-rail__list" aria-label="Brands in the Lumenora catalog">
        <?php foreach (array_slice($catalogBrands, 0, 8) as $brand): ?>
          <?php $brandUrl = 'shop.php?' . http_build_query(['brands' => [$brand['key']]]) . '#catalog'; ?>
          <a href="<?php echo ecHomeEsc($brandUrl); ?>"><?php echo ecHomeEsc($brand['label']); ?></a>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

  <section class="ec-home-concerns ec-home-shell" aria-labelledby="ec-concerns-title">
    <header class="ec-home-heading ec-home-heading--center">
      <h2 id="ec-concerns-title">SHOP BY CONCERN</h2>
    </header>
    <div class="ec-home-concern-grid">
      <?php foreach ($concernCards as $concern): ?>
        <a href="<?php echo ecHomeEsc($concern['href']); ?>" class="ec-home-concern-card">
          <img src="<?php echo ecHomeEsc($concern['image']); ?>" alt="<?php echo ecHomeEsc($concern['label']); ?>" width="640" height="640" loading="lazy" decoding="async">
          <span class="ec-home-concern-card__veil" aria-hidden="true"></span>
          <span class="ec-home-concern-card__copy">
            <strong><?php echo ecHomeEsc($concern['label']); ?></strong>
            <b aria-hidden="true">&rarr;</b>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <?php if (!empty($bestProducts)): ?>
    <section class="ec-best ec-home-shell" aria-labelledby="ec-best-title">
      <header class="ec-home-heading ec-home-heading--center">
        <h2 id="ec-best-title">BEST SELLERS</h2>
      </header>
      <div class="ec-product-grid ec-product-grid--<?php echo count($bestProducts); ?>" aria-label="Best-selling products">
        <?php foreach ($bestProducts as $cardIndex => $product): ?>
          <?php
          $productCardVariant = 'standard';
          $productCardColClass = '';
          $suppressProductBadge = true; // home mockup has no product badges
          include __DIR__ . '/partials/product-card.php';
          ?>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

  <section class="ec-home-cover-story" aria-labelledby="ec-cover-story-title">
    <div class="ec-home-cover-story__copy">
      <p class="ec-home-kicker">THE EDIT</p>
      <h2 id="ec-cover-story-title">COVER STORY:<br>RITUALS OF<br>RADIANCE</h2>
      <p>Light is not just what we see&mdash;<br>it&rsquo;s what we care for.</p>
      <a href="blog.php" class="ec-home-button ec-home-button--light">READ THE EDIT</a>
    </div>
    <div class="ec-home-cover-story__media">
      <img src="images/cover_story_editorial.jpg" alt="Skincare ritual in warm natural light" width="1000" height="760" loading="lazy" decoding="async">
    </div>
  </section>

  <?php if (!empty($ritualProducts)): ?>
    <section class="ec-home-ritual ec-home-shell" aria-labelledby="ec-ritual-title">
      <header class="ec-home-heading ec-home-heading--split ec-home-heading--ritual">
        <h2 id="ec-ritual-title">THE RITUAL EDIT</h2>
        <a href="shop.php#catalog" class="ec-home-arrow-link">SHOP THE EVENT <span aria-hidden="true">&rarr;</span></a>
      </header>
      <div class="ec-ritual-grid" aria-label="Products in the Ritual Edit">
        <?php
        $ritualData = [
            [
                'title' => 'NOURISH & RENEW RITUAL',
                'desc' => 'Deep nourishment for lasting glow.',
                'price' => '92',
            ],
            [
                'title' => 'CALM & BALANCE RITUAL',
                'desc' => 'Soothing care for sensitive skin.',
                'price' => '86',
            ],
            [
                'title' => 'PROTECT & GLOW RITUAL',
                'desc' => 'Daily defense with botanical SPF.',
                'price' => '88',
            ]
        ];
        $headerProductImgHelper = function ($image): string {
            $rawImage = trim((string) $image);
            $imagePath = rawurldecode((string) (parse_url($rawImage, PHP_URL_PATH) ?? ''));
            $imageFile = __DIR__ . '/' . ltrim(str_replace('\\', '/', $imagePath), '/');
            return $rawImage !== '' && is_file($imageFile)
                ? $rawImage
                : 'images/product-placeholder.svg';
        };
        for ($i = 0; $i < 3; $i++):
            if (isset($ritualProducts[$i])):
                $product = $ritualProducts[$i];
                $pimage = $headerProductImgHelper($product['image'] ?? '');
                $pid = htmlspecialchars((string)$product['id']);
                $pname = htmlspecialchars((string)$product['name']);
                $customRitual = $ritualData[$i];
        ?>
            <div class="ec-ritual-card">
              <div class="ec-ritual-card__image-wrapper">
                <a href="product.php?id=<?php echo urlencode($product['id']); ?>">
                  <img src="<?php echo htmlspecialchars($pimage); ?>" alt="<?php echo htmlspecialchars($pname); ?>" loading="lazy" decoding="async">
                </a>
              </div>
              <div class="ec-ritual-card__content">
                <h3><?php echo $customRitual['title']; ?></h3>
                <p class="ec-ritual-card__desc"><?php echo $customRitual['desc']; ?></p>
                <div class="ec-ritual-card__action-row">
                  <p class="ec-ritual-card__price">$<?php echo $customRitual['price']; ?></p>
                  <button
                    type="button"
                    data-action="add-cart"
                    data-id="<?php echo $pid; ?>"
                    data-name="<?php echo htmlspecialchars($customRitual['title']); ?>"
                    data-price="<?php echo htmlspecialchars($customRitual['price']); ?>"
                    data-image="<?php echo htmlspecialchars($pimage); ?>"
                    class="ec-ritual-card__btn"
                  >
                    ADD TO BAG
                  </button>
                </div>
              </div>
            </div>
        <?php
            endif;
        endfor;
        ?>
      </div>
    </section>
  <?php endif; ?>

  <section class="ec-home-ritual-guide ec-home-shell" aria-labelledby="ec-ritual-guide-title">
    <!-- YOUR RITUAL, MADE SIMPLE -->
    <header class="ec-home-heading ec-home-heading--center">
      <h2 id="ec-ritual-guide-title" data-original-title="YOUR RITUAL, MADE SIMPLE">THE RITUAL</h2>
    </header>
    <div class="ec-home-ritual-guide__grid ec-ritual-three-cols">
      <article class="ec-ritual-step">
        <div class="ec-ritual-step__media">
          <svg class="ec-ritual-svg" viewBox="0 0 100 120" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round">
            <!-- Tall pump bottle -->
            <path d="M28,45 L48,45 A4,4 0 0,1 52,49 L52,102 A4,4 0 0,1 48,106 L28,106 A4,4 0 0,1 24,102 L24,49 A4,4 0 0,1 28,45 Z" />
            <path d="M33,45 L33,39 L43,39 L43,45" />
            <rect x="31" y="35" width="14" height="4" rx="0.5" />
            <path d="M38,35 L38,24 L46,24 C48,24 49,25 49,27" />
            <path d="M38,28 L30,28 A2,2 0 0,0 28,30" />
            
            <!-- Smaller dropper bottle in front/right -->
            <path d="M58,68 L74,68 A3,3 0 0,1 77,71 L77,103 A3,3 0 0,1 74,106 L58,106 A3,3 0 0,1 55,103 L55,71 A3,3 0 0,1 58,68 Z" fill="var(--home-paper, #fffdf8)" />
            <path d="M61,68 L61,63 L71,63 L71,68" />
            <rect x="59" y="58" width="18" height="5" rx="0.5" fill="var(--home-paper, #fffdf8)" />
            <path d="M63,58 C63,51 73,51 73,58 Z" />
          </svg>
        </div>
        <div class="ec-ritual-step__content">
          <span class="ec-ritual-step__num">01</span>
          <h3 class="ec-ritual-step__title">CLEANSE</h3>
          <p class="ec-ritual-step__desc">Purify and prep with intention.</p>
        </div>
      </article>
      
      <article class="ec-ritual-step">
        <div class="ec-ritual-step__media">
          <svg class="ec-ritual-svg" viewBox="0 0 100 120" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round">
            <!-- Dropper tilted at 35 degrees -->
            <g transform="translate(52, 45) rotate(35)">
              <path d="M-8,-26 C-8,-38 8,-38 8,-26 C8,-22 -8,-22 -8,-26 Z" />
              <rect x="-10" y="-22" width="20" height="7" rx="1" fill="var(--home-paper, #fffdf8)" />
              <path d="M-6,-15 L-6,28 C-6,32 -3,35 0,37 C3,35 6,32 6,28 L6,-15" fill="var(--home-paper, #fffdf8)" />
              <line x1="-3" y1="-5" x2="-3" y2="20" stroke-dasharray="1 3" />
              <line x1="3" y1="-5" x2="3" y2="20" stroke-dasharray="1 3" />
            </g>
            <!-- Falling droplet -->
            <path d="M22,90 C22,90 18,95 18,99 C18,103 21,106 25,106 C29,106 32,103 32,99 C32,95 28,90 28,90 Z" />
          </svg>
        </div>
        <div class="ec-ritual-step__content">
          <span class="ec-ritual-step__num">02</span>
          <h3 class="ec-ritual-step__title">TREAT</h3>
          <p class="ec-ritual-step__desc">Deliver botanicals where skin needs it.</p>
        </div>
      </article>
      
      <article class="ec-ritual-step">
        <div class="ec-ritual-step__media">
          <svg class="ec-ritual-svg" viewBox="0 0 100 120" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round">
            <!-- Cream jar -->
            <path d="M22,66 L78,66 A5,5 0 0,1 83,71 L83,96 A10,10 0 0,1 73,106 L27,106 A10,10 0 0,1 17,96 L17,71 A5,5 0 0,1 22,66 Z" />
            <path d="M22,48 L78,48 A4,4 0 0,1 82,52 L82,62 A2,2 0 0,1 80,64 L20,64 A2,2 0 0,1 18,62 L18,52 A4,4 0 0,1 22,48 Z" fill="var(--home-paper, #fffdf8)" />
            <rect x="27" y="76" width="46" height="20" rx="2" stroke-dasharray="2 3" />
          </svg>
        </div>
        <div class="ec-ritual-step__content">
          <span class="ec-ritual-step__num">03</span>
          <h3 class="ec-ritual-step__title">MOISTURIZE</h3>
          <p class="ec-ritual-step__desc">Seal in nourishment and protect.</p>
        </div>
      </article>
    </div>
  </section>

  <section class="ec-home-community ec-home-shell" aria-labelledby="ec-community-title">
    <header class="ec-home-heading ec-home-heading--center">
      <h2 id="ec-community-title">LOVED BY OUR COMMUNITY</h2>
    </header>
    <div class="ec-home-community__grid">
      <article>
        <div class="ec-home-community__stars" aria-label="5 out of 5 stars">★★★★★</div>
        <blockquote>&ldquo;The textures are beautiful, the ingredients are clean, and my skin has never looked more balanced.&rdquo;</blockquote>
        <cite>&mdash; AVA L.</cite>
      </article>
      <article>
        <div class="ec-home-community__stars" aria-label="5 out of 5 stars">★★★★★</div>
        <blockquote>&ldquo;Lumenora makes it easy to discover products that truly work. My new go-to for conscious skincare.&rdquo;</blockquote>
        <cite>&mdash; MIA R.</cite>
      </article>
      <article>
        <div class="ec-home-community__stars" aria-label="5 out of 5 stars">★★★★★</div>
        <blockquote>&ldquo;Every product feels so intentional. It&rsquo;s luxury, but rooted in nature.&rdquo;</blockquote>
        <cite>&mdash; SOPHIE T.</cite>
      </article>
      <div class="ec-home-community__badges-col">
        <div class="ec-community-badge">
          <i class="fa-solid fa-leaf"></i>
          <span>CLEAN<br>INGREDIENTS</span>
        </div>
        <div class="ec-community-badge">
          <i class="fa-solid fa-flask"></i>
          <span>CLINICALLY<br>THOUGHTFUL</span>
        </div>
        <div class="ec-community-badge">
          <i class="fa-solid fa-globe"></i>
          <span>CONSCIOUS<br>BY CHOICE</span>
        </div>
      </div>
    </div>
  </section>

  <section class="ec-home-newsletter" aria-labelledby="ec-newsletter-title">
    <div class="ec-home-newsletter__inner">
      <div class="ec-home-newsletter__copy">
        <h2 id="ec-newsletter-title">BE THE FIRST TO KNOW</h2>
        <p>Early access to new arrivals, exclusive offers, and more.</p>
      </div>
      <div class="ec-home-newsletter__form-wrap">
        <form action="subscribe.php" method="post" class="ec-home-newsletter__form-mockup">
          <label class="visually-hidden" for="ec-home-email">Email address</label>
          <input id="ec-home-email" name="email" type="email" autocomplete="email" placeholder="Enter your email" required>
          <button type="submit">SUBSCRIBE</button>
        </form>
        <p class="ec-home-newsletter__status" role="status" aria-live="polite"><?php echo ecHomeEsc($newsletterStatus); ?></p>
      </div>
    </div>
  </section>
</main>

<?php require_once 'footer.php'; ?>
