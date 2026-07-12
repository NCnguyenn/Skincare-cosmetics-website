<?php
require_once 'db.php';
require_once 'header.php';

$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Editorial Blog']
];
require __DIR__ . '/partials/breadcrumb.php';

// Load blogs
$blogs = getBlogPosts();

if (empty($blogs)) {
    echo '<div class="container py-5 text-center"><h2>No articles found.</h2></div>';
    require_once 'footer.php';
    exit;
}

$featuredBlog = $blogs[0];
$gridBlogs = array_slice($blogs, 1);
?>

<style>
/* Editorial Magazine Style for Blog Page */
.blog-hero {
    position: relative;
    width: 100%;
    height: 70vh;
    min-height: 500px;
    background-color: var(--color-charcoal);
    overflow: hidden;
}
.blog-hero-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.7;
    transition: transform 1.5s ease;
}
.blog-hero:hover .blog-hero-img {
    transform: scale(1.05);
}
.blog-hero-content {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    padding: 10% 5%;
    background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0) 100%);
    color: white;
}
.editorial-grid {
    display: grid;
    grid-template-columns: repeat(12, 1fr);
    gap: 30px;
    margin-top: 50px;
    margin-bottom: 80px;
}
.editorial-item {
    position: relative;
    display: flex;
    flex-direction: column;
    group;
}
.editorial-item-img-wrap {
    overflow: hidden;
    margin-bottom: 20px;
}
.editorial-item-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.8s ease;
}
.editorial-item:hover .editorial-item-img {
    transform: scale(1.03);
}

/* Specific Grid Placements for a magazine look */
.item-1 { grid-column: span 12; }
@media (min-width: 768px) {
    .item-1 { grid-column: span 7; }
    .item-1 .editorial-item-img-wrap { aspect-ratio: 4/3; }
    
    .item-2 { grid-column: span 5; }
    .item-2 .editorial-item-img-wrap { aspect-ratio: 3/4; }
    
    .item-3 { grid-column: span 4; }
    .item-3 .editorial-item-img-wrap { aspect-ratio: 1/1; }
    
    .item-4 { grid-column: span 4; }
    .item-4 .editorial-item-img-wrap { aspect-ratio: 1/1; }
    
    .item-5 { grid-column: span 4; }
    .item-5 .editorial-item-img-wrap { aspect-ratio: 1/1; }
    
    .item-6 { grid-column: span 6; }
    .item-6 .editorial-item-img-wrap { aspect-ratio: 16/9; }
    
    .item-7 { grid-column: span 6; }
    .item-7 .editorial-item-img-wrap { aspect-ratio: 16/9; }
}

.blog-category-badge {
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.15em;
    font-weight: bold;
    color: var(--color-secondary-custom);
    margin-bottom: 10px;
    display: block;
}
.blog-title {
    font-family: var(--font-serif);
    color: var(--color-charcoal);
    line-height: 1.2;
    margin-bottom: 10px;
    transition: color 0.3s ease;
}
.editorial-item:hover .blog-title {
    color: var(--color-secondary-custom);
}
.blog-meta {
    font-size: 11px;
    color: var(--color-charcoal-50);
    text-transform: uppercase;
    letter-spacing: 0.1em;
}
</style>

<!-- Hero Featured Article -->
<a href="article.php?id=<?= $featuredBlog['id'] ?>" class="text-decoration-none d-block">
    <div class="blog-hero">
        <img src="<?= $featuredBlog['image'] ?>" alt="<?= htmlspecialchars($featuredBlog['title']) ?>" class="blog-hero-img">
        <div class="blog-hero-content container-xxl mx-auto">
            <div style="max-width: 800px;">
                <span class="text-xs uppercase tracking-widest font-bold mb-3 d-inline-block px-3 py-1 bg-white text-charcoal">
                    Featured &mdash; <?= $featuredBlog['category'] ?>
                </span>
                <h1 class="font-serif mb-3 leading-tight" style="font-size: clamp(2rem, 5vw, 4rem);"><?= $featuredBlog['title'] ?></h1>
                <p class="text-white-50 mb-0 font-sans tracking-widest text-xs uppercase">
                    By <?= $featuredBlog['author'] ?> &nbsp;|&nbsp; <?= date('F j, Y', strtotime($featuredBlog['date'])) ?>
                </p>
            </div>
        </div>
    </div>
</a>

<!-- Editorial Grid -->
<div class="container-xxl px-4">
    <div class="d-flex align-items-center justify-content-between mt-5 pt-4 mb-4 border-bottom border-charcoal-10 pb-3">
        <h2 class="font-serif text-charcoal m-0 fs-3">Latest Editorials</h2>
        <span class="text-xs uppercase tracking-widest text-charcoal-50 font-bold">Lumenora Beauty</span>
    </div>

    <div class="editorial-grid">
        <?php foreach ($gridBlogs as $index => $blog): ?>
            <a href="article.php?id=<?= $blog['id'] ?>" class="editorial-item item-<?= $index + 1 ?> text-decoration-none">
                <div class="editorial-item-img-wrap bg-background">
                    <img src="<?= $blog['image'] ?>" alt="<?= htmlspecialchars($blog['title']) ?>" class="editorial-item-img" loading="lazy">
                </div>
                <div class="editorial-item-content">
                    <span class="blog-category-badge"><?= $blog['category'] ?></span>
                    <h3 class="blog-title fs-4"><?= $blog['title'] ?></h3>
                    <p class="blog-meta mt-3">
                        By <?= $blog['author'] ?> &nbsp;&bull;&nbsp; <?= date('M j, Y', strtotime($blog['date'])) ?>
                    </p>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once 'footer.php'; ?>
