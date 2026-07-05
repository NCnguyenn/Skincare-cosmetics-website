<?php
require_once 'db.php';
require_once 'header.php';

$editorProductIds = [
  'Bamboo-Ultra-Hydrating-Toner',
  'Birch-Moisturizing-Soothing-Gel',
  'Rice-Water-Bright',
  'Mugwort-Calming-Cream',
];

$selectionProductIds = [
  'Green-Tea-Deep-Cleansing',
  'Volcanic-Sea-Clay-Detox-Masque',
  'Body-Lotion-Lavender-Patchouli',
];

$editorProducts = array_values(array_filter(array_map('getProductById', $editorProductIds)));
$selectionProducts = array_values(array_filter(array_map('getProductById', $selectionProductIds)));
$leadProduct = $editorProducts[0] ?? null;

$productNotes = [
  'Bamboo-Ultra-Hydrating-Toner' => 'A fluid veil for skin that wants water, not weight.',
  'Birch-Moisturizing-Soothing-Gel' => 'A cool seal of comfort for light-catching skin.',
  'Rice-Water-Bright' => 'A soft cleanse that leaves the surface calm and clear.',
  'Mugwort-Calming-Cream' => 'A quiet cream for days when the barrier asks for less.',
  'Green-Tea-Deep-Cleansing' => 'A fresh reset with a polished, never-stripped finish.',
  'Volcanic-Sea-Clay-Detox-Masque' => 'A clay edit for texture, pores, and Sunday stillness.',
  'Body-Lotion-Lavender-Patchouli' => 'Body care with the hush of linen and warm skin.',
];

$ritualSteps = [
  ['step' => '01', 'name' => 'Cleanse', 'copy' => 'Begin with a soft reset.', 'href' => 'shop.php?type=cleansers'],
  ['step' => '02', 'name' => 'Treat', 'copy' => 'Layer quiet actives with restraint.', 'href' => 'shop.php?type=serums'],
  ['step' => '03', 'name' => 'Seal', 'copy' => 'Hold moisture with a polished finish.', 'href' => 'shop.php?type=moisturizers'],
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
?>

<main class="qam-home">
  <section class="qam-hero" aria-labelledby="qam-hero-title">
    <div class="qam-hero-media reveal">
      <img
        src="images/Editorial/quiet-cover.png"
        alt="Lumenora quiet ritual model holding a minimal skincare bottle"
        width="1536"
        height="2048"
        class="qam-cover"
      />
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

  <section class="qam-objects" aria-labelledby="qam-objects-title">
    <div class="qam-section-head reveal">
      <span>Objects of Light</span>
      <h2 id="qam-objects-title">Skincare as quiet sculpture.</h2>
      <p>Four edited essentials, composed like objects on a beauty editor's desk.</p>
    </div>

    <div class="qam-object-grid">
      <figure class="qam-still-life reveal">
        <img
          src="images/Editorial/objects-of-light.png"
          alt="Minimal Lumenora skincare objects arranged on stone and silk"
          width="2048"
          height="1365"
          loading="lazy"
        />
        <figcaption>Frosted glass, warm stone, and formulas that leave room for skin.</figcaption>
      </figure>

      <div class="qam-product-stack reveal-stagger">
        <?php foreach ($editorProducts as $index => $product): ?>
          <article class="qam-product-frame reveal">
            <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="qam-product-image">
              <img
                src="<?php echo htmlspecialchars($product['image']); ?>"
                alt="<?php echo htmlspecialchars($product['name']); ?>"
                width="420"
                height="520"
                loading="lazy"
              />
            </a>

            <div class="qam-product-copy">
              <span><?php echo str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?> / <?php echo htmlspecialchars($product['category']); ?></span>
              <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="qam-product-name">
                <?php echo htmlspecialchars($product['name']); ?>
              </a>
              <p><?php echo htmlspecialchars(qamProductNote($product, $productNotes)); ?></p>
              <div class="qam-product-actions">
                <strong>$<?php echo number_format((float) $product['price'], 2); ?></strong>
                <button
                  data-action="add-cart"
                  data-id="<?php echo htmlspecialchars($product['id']); ?>"
                  data-name="<?php echo htmlspecialchars($product['name']); ?>"
                  data-price="<?php echo htmlspecialchars($product['price']); ?>"
                  data-image="<?php echo htmlspecialchars($product['image']); ?>"
                  class="qam-text-button"
                  type="button"
                >
                  Add
                </button>
                <button
                  data-wishlist-id="<?php echo htmlspecialchars($product['id']); ?>"
                  data-action="toggle-wish"
                  data-id="<?php echo htmlspecialchars($product['id']); ?>"
                  data-name="<?php echo htmlspecialchars($product['name']); ?>"
                  data-price="<?php echo htmlspecialchars($product['price']); ?>"
                  data-image="<?php echo htmlspecialchars($product['image']); ?>"
                  class="qam-icon-button wishlist-btn"
                  type="button"
                  aria-label="Add <?php echo htmlspecialchars($product['name']); ?> to wishlist"
                >
                  <i class="fa-regular fa-heart"></i>
                </button>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="qam-ritual" aria-labelledby="qam-ritual-title">
    <div class="qam-ritual-image reveal">
      <img
        src="images/Editorial/ritual-edit.png"
        alt="Lumenora morning skincare ritual with cream jar"
        width="1536"
        height="2048"
        loading="lazy"
      />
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
    </div>
  </section>

  <section class="qam-selection" aria-labelledby="qam-selection-title">
    <div class="qam-section-head qam-section-head-split reveal">
      <div>
        <span>Editor's Selection</span>
        <h2 id="qam-selection-title">Chosen for texture, finish, and restraint.</h2>
      </div>
      <a href="shop.php" class="qam-link-secondary">View All</a>
    </div>

    <?php if ($leadProduct): ?>
      <article class="qam-selection-lead reveal">
        <div class="qam-selection-image">
          <img
            src="<?php echo htmlspecialchars($leadProduct['image']); ?>"
            alt="<?php echo htmlspecialchars($leadProduct['name']); ?>"
            width="560"
            height="700"
            loading="lazy"
          />
        </div>
        <div class="qam-selection-copy">
          <span>Lead object</span>
          <h3><?php echo htmlspecialchars($leadProduct['name']); ?></h3>
          <p><?php echo htmlspecialchars(qamProductNote($leadProduct, $productNotes)); ?></p>
          <div class="qam-product-actions">
            <strong>$<?php echo number_format((float) $leadProduct['price'], 2); ?></strong>
            <a href="product.php?id=<?php echo urlencode($leadProduct['id']); ?>" class="qam-text-link">Read More</a>
            <button
              data-action="add-cart"
              data-id="<?php echo htmlspecialchars($leadProduct['id']); ?>"
              data-name="<?php echo htmlspecialchars($leadProduct['name']); ?>"
              data-price="<?php echo htmlspecialchars($leadProduct['price']); ?>"
              data-image="<?php echo htmlspecialchars($leadProduct['image']); ?>"
              class="qam-text-button"
              type="button"
            >
              Add
            </button>
          </div>
        </div>
      </article>
    <?php endif; ?>

    <div class="qam-selection-list reveal-stagger">
      <?php foreach ($selectionProducts as $product): ?>
        <article class="qam-selection-row reveal">
          <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="qam-selection-thumb">
            <img
              src="<?php echo htmlspecialchars($product['image']); ?>"
              alt="<?php echo htmlspecialchars($product['name']); ?>"
              width="180"
              height="220"
              loading="lazy"
            />
          </a>

          <div>
            <span><?php echo htmlspecialchars($product['type']); ?></span>
            <a href="product.php?id=<?php echo urlencode($product['id']); ?>" class="qam-product-name">
              <?php echo htmlspecialchars($product['name']); ?>
            </a>
            <p><?php echo htmlspecialchars(qamProductNote($product, $productNotes)); ?></p>
          </div>

          <div class="qam-row-actions">
            <strong>$<?php echo number_format((float) $product['price'], 2); ?></strong>
            <button
              data-action="add-cart"
              data-id="<?php echo htmlspecialchars($product['id']); ?>"
              data-name="<?php echo htmlspecialchars($product['name']); ?>"
              data-price="<?php echo htmlspecialchars($product['price']); ?>"
              data-image="<?php echo htmlspecialchars($product['image']); ?>"
              class="qam-icon-button"
              type="button"
              aria-label="Add <?php echo htmlspecialchars($product['name']); ?> to cart"
            >
              <i class="fa-solid fa-plus"></i>
            </button>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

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
</main>

<?php
require_once 'footer.php';
?>
