<?php
require_once 'db.php';

// Get blog ID from URL
$blogId = isset($_GET['id']) ? $_GET['id'] : '';

// Load blog
$currentBlog = getBlogPostBySlug($blogId);

if (!$currentBlog) {
    // Redirect to blog if not found
    header("Location: blog.php");
    exit;
}

// Get related products
$allProducts = getProducts();
$relatedProducts = [];
foreach ($allProducts as $product) {
    if (in_array($product['id'], $currentBlog['relatedProducts'])) {
        $relatedProducts[] = $product;
    }
}

require_once 'header.php';

$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Editorial Blog', 'url' => 'blog.php'],
    ['label' => $currentBlog['title'] ?? 'Article']
];
require __DIR__ . '/partials/breadcrumb.php';
?>

<style>
.article-header {
    text-align: center;
    max-width: 800px;
    margin: 0 auto;
    padding: 60px 20px 40px;
}
.article-cover {
    width: 100%;
    max-height: 600px;
    object-fit: cover;
    margin-bottom: 50px;
}
.article-content {
    max-width: 700px;
    margin: 0 auto;
    font-size: 1.15rem;
    line-height: 1.8;
    color: var(--color-charcoal-80);
}
.article-content h3 {
    font-family: var(--font-serif);
    color: var(--color-charcoal);
    font-size: 1.8rem;
    margin-top: 40px;
    margin-bottom: 20px;
}
.article-content p {
    margin-bottom: 25px;
}
.external-links-box {
    background-color: var(--color-background);
    border: 1px solid rgba(232, 180, 184, 0.3);
    padding: 30px;
    margin: 50px 0;
    border-radius: 4px;
}
.shop-section {
    background-color: rgba(248,245,242,1);
    padding: 80px 0;
    margin-top: 80px;
}
.product-card {
    background: white;
    padding: 20px;
    border: 1px solid var(--color-charcoal-10);
    transition: transform 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
}
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px -10px rgba(0,0,0,0.05);
}
</style>

<!-- Header -->
<div class="article-header">
    <span class="text-xs uppercase tracking-widest font-bold text-secondary-custom mb-3 d-block">
        <?= $currentBlog['category'] ?>
    </span>
    <h1 class="font-serif text-charcoal mb-4" style="font-size: clamp(2.2rem, 4vw, 3.5rem); line-height: 1.2;">
        <?= $currentBlog['title'] ?>
    </h1>
    <div class="text-xs uppercase tracking-widest font-bold text-charcoal-50 d-flex align-items-center justify-content-center gap-3">
        <span>By <?= $currentBlog['author'] ?></span>
        <span>&bull;</span>
        <span><?= date('F j, Y', strtotime($currentBlog['date'])) ?></span>
    </div>
</div>

<!-- Cover Image -->
<div class="container-xxl px-4">
    <img src="<?= $currentBlog['image'] ?>" alt="<?= htmlspecialchars($currentBlog['title']) ?>" class="article-cover rounded">
</div>

<!-- Content -->
<div class="container-xxl px-4 pb-5">
    <div class="article-content">
        
        <?= $currentBlog['content'] ?>

        <!-- External References -->
        <?php if (!empty($currentBlog['externalLinks'])): ?>
            <div class="external-links-box">
                <h4 class="font-serif fs-5 mb-3 text-charcoal">Read More From Experts:</h4>
                <ul class="list-unstyled mb-0 d-flex flex-column gap-2">
                    <?php foreach ($currentBlog['externalLinks'] as $link): ?>
                        <li>
                            <a href="<?= $link['url'] ?>" target="_blank" rel="noopener noreferrer" class="text-secondary-custom text-decoration-none hover-text-charcoal transition-colors">
                                <i class="fa-solid fa-arrow-up-right-from-square me-2" style="font-size: 12px;"></i>
                                <?= $link['text'] ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

    </div>
</div>

<!-- Shop The Article -->
<?php if (!empty($relatedProducts)): ?>
<div class="shop-section">
    <div class="container-xxl px-4" style="max-width: 1000px;">
        <div class="text-center mb-5">
            <span class="text-xs uppercase font-bold tracking-[0.2em] text-secondary-custom d-block mb-2">Featured</span>
            <h2 class="font-serif text-charcoal">Shop This Article</h2>
        </div>
        
        <div class="row row-cols-1 row-cols-md-<?= count($relatedProducts) > 2 ? '3' : '2' ?> g-4 justify-content-center">
            <?php foreach ($relatedProducts as $product): ?>
                <div class="col">
                    <div class="product-card">
                        <a href="product.php?id=<?= $product['id'] ?>" class="position-relative text-decoration-none d-block mb-3 bg-background" style="aspect-ratio: 1/1;">
                            <img src="<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="w-100 h-100 object-fit-contain mix-blend-multiply p-3">
                            <?php include __DIR__ . '/partials/product-tag.php'; ?>
                        </a>
                        <div class="d-flex flex-column flex-grow-1">
                            <h3 class="font-serif text-charcoal fs-5 mb-2" style="line-height: 1.3;">
                                <a href="product.php?id=<?= $product['id'] ?>" class="text-decoration-none text-charcoal"><?= $product['name'] ?></a>
                            </h3>
                            <p class="text-xs uppercase tracking-widest font-bold text-charcoal-50 mb-4">$<?= number_format($product['price'], 2) ?></p>
                            
                            <button onclick="addToCart('<?= $product['id'] ?>', '<?= addslashes($product['name']) ?>', <?= $product['price'] ?>, '<?= $product['image'] ?>')" class="btn btn-outline-dark mt-auto w-100 rounded-0 text-xs uppercase tracking-widest font-bold py-2">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once 'footer.php'; ?>
