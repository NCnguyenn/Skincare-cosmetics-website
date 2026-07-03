<?php
require_once 'db.php';

$blog_id = isset($_GET['id']) ? trim($_GET['id']) : '';
if (!empty($blog_id)) {
    $post = getBlogPostById($blog_id);
    if (!$post) {
        header("Location: blog.php");
        exit();
    }
    require_once 'header.php';
    ?>
    <div class="w-100 bg-background py-5">
      <div class="container px-4 py-5 my-3">
        <div class="row justify-content-center">
          <div class="col-lg-8 col-md-10">
            <a href="blog.php" class="text-decoration-none text-charcoal-50 hover-text-charcoal text-xs text-uppercase tracking-wider fw-bold mb-4 d-inline-flex align-items-center gap-2" style="font-size: 11px; letter-spacing: 0.15em;">
              <i class="fa-solid fa-arrow-left"></i> Back to Blog
            </a>
            <div class="d-flex align-items-center text-xs text-charcoal-50 mb-3 text-uppercase tracking-wider fw-bold mt-4" style="font-size: 10px; letter-spacing: 0.15em;">
               <span class="text-primary-custom fw-bold"><?php echo htmlspecialchars($post['category']); ?></span>
               <span class="mx-3">•</span>
               <span><?php echo htmlspecialchars($post['date']); ?></span>
            </div>
            <h1 class="font-serif text-charcoal mb-4" style="line-height: 1.25; font-size: clamp(2rem, 5vw, 2.75rem);"><?php echo htmlspecialchars($post['title']); ?></h1>
            <p class="lead text-charcoal-80 mb-5 font-serif border-start border-primary-custom ps-4 py-2 shadow-sm bg-white-50" style="font-size: 1.2rem; font-style: italic; border-width: 3px !important; line-height: 1.6;">
              <?php echo htmlspecialchars($post['summary']); ?>
            </p>
            <div class="mb-5 overflow-hidden border border-charcoal-10" style="aspect-ratio: 16/9;">
              <img src="<?php echo htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="w-100 h-100 object-fit-cover" />
            </div>
            <div class="blog-content text-charcoal-80 leading-relaxed font-serif" style="font-size: 16px; line-height: 1.8;">
              <?php echo $post['content']; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php
    require_once 'footer.php';
    exit();
}

require_once 'header.php';

$selected_category = isset($_GET['category']) ? trim($_GET['category']) : '';
$blog_posts = getBlogPosts();

if (!empty($selected_category)) {
    $blog_posts = array_filter($blog_posts, function($post) use ($selected_category) {
        return strtolower($post['category']) === strtolower($selected_category);
    });
}

$categories = [
    'routine' => 'Routines',
    'ingredients' => 'Ingredients',
    'seasonal' => 'Seasonal'
];
?>

<div class="w-100">
  <!-- Blog header -->
  <section class="text-white text-center" style="background-color: var(--color-charcoal) !important; padding: 5rem 0;">
    <div class="container px-4">
      <span class="text-secondary-custom fw-bold tracking-wider text-uppercase text-xs mb-3 d-block" style="letter-spacing: 0.2em !important; font-size: 11px;">Education</span>
      <h1 class="display-5 font-serif mb-4">Skincare Guide</h1>
      <p class="text-white-50 small max-w-lg mx-auto mb-0" style="max-width: 500px;">Expert advice, ingredient deep-dives, and guides to achieving your healthiest glow.</p>
    </div>
  </section>

  <!-- Categories Filter -->
  <div class="bg-background border-bottom border-charcoal-10 sticky-top" style="top: 70px; z-index: 1000;">
    <div class="container px-4">
      <div class="d-flex gap-4 overflow-x-auto py-3 text-xs fw-bold text-uppercase tracking-wider hide-scrollbar" style="font-size: 11px; letter-spacing: 0.15em !important;">
        <a href="blog.php" class="text-decoration-none whitespace-nowrap <?php echo $selected_category === '' ? 'text-charcoal border-bottom border-charcoal pb-1' : 'text-charcoal-50 hover:text-charcoal transition-colors'; ?>">All Articles</a>
        <?php foreach ($categories as $key => $name): ?>
          <a href="blog.php?category=<?php echo $key; ?>" class="text-decoration-none whitespace-nowrap <?php echo strtolower($selected_category) === $key ? 'text-charcoal border-bottom border-charcoal pb-1' : 'text-charcoal-50 hover:text-charcoal transition-colors'; ?>"><?php echo $name; ?></a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Main Blog Grid -->
  <section class="py-5 bg-background">
    <div class="container px-4">
      


      <!-- Regular Posts Grid -->
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 reveal-stagger">
        <?php foreach ($blog_posts as $post): ?>
          <div class="col h-100">
            <article class="group d-flex flex-column h-100 bg-transparent border border-charcoal-10 hover:border-charcoal-30 transition-colors pb-4 reveal">
              <a href="blog.php?id=<?php echo $post['id']; ?>" class="overflow-hidden mb-4 border-bottom border-charcoal-10 d-block" style="aspect-ratio: 4/3;" aria-label="Read article: <?php echo htmlspecialchars($post['title']); ?>">
                 <img src="<?php echo $post['image']; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" width="400" height="300" loading="lazy" class="w-100 h-100 object-fit-cover transition-transform duration-700" style="transition: transform 0.7s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'" />
              </a>
              <div class="px-4 d-flex flex-column flex-grow-1">
                <div class="d-flex align-items-center text-charcoal-50 mb-2 text-uppercase tracking-wider fw-bold" style="font-size: 10px; letter-spacing: 0.1em !important;">
                  <span class="text-charcoal-60"><?php echo htmlspecialchars($post['category']); ?></span>
                  <span class="mx-2">•</span>
                  <span><?php echo htmlspecialchars($post['date']); ?></span>
                </div>
                <a href="blog.php?id=<?php echo $post['id']; ?>" class="text-decoration-none"><h3 class="font-serif text-charcoal mb-2 fs-5 group-hover-opacity" style="line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;"><?php echo htmlspecialchars($post['title']); ?></h3></a>
                <p class="text-charcoal-60 mb-4" style="font-size: 12px; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;"><?php echo htmlspecialchars($post['summary']); ?></p>
                
                <a href="blog.php?id=<?php echo $post['id']; ?>" class="mt-auto pt-3 border-top border-charcoal-10 text-uppercase tracking-wider text-charcoal-70 fw-bold d-flex align-items-center text-decoration-none" style="font-size: 10px; letter-spacing: 0.15em !important;" aria-label="Read more about <?php echo htmlspecialchars($post['title']); ?>">
                  Read More <i class="fa-solid fa-arrow-right ms-2 transition-transform" style="font-size: 10px;"></i>
                </a>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="mt-5 text-center">
        <button onclick="this.outerHTML='<p class=\'text-charcoal-50 text-xs text-uppercase tracking-widest fw-bold mt-3\'>All articles loaded</p>'" class="btn border border-charcoal-20 text-charcoal px-5 py-3 text-xs fw-bold text-uppercase tracking-wider bg-transparent" style="letter-spacing: 0.15em;">
          Load More Articles
        </button>
      </div>

    </div>
  </section>
</div>

<?php
require_once 'footer.php';
?>
