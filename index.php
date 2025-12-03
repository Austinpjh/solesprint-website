<?php
require_once 'php/db_connect.php';
require_once 'php/functions.php';

$pageTitle = 'SoleSprint - Premium Running Shoes';
$pageDescription = 'Shop the latest high-end running shoes from ASICS, Saucony, HOKA, New Balance, and On Running.';

// Get featured products
$newArrivalsStmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 6");
$newArrivals = $newArrivalsStmt->fetchAll();

$popularStmt = $pdo->query("SELECT * FROM products WHERE is_popular = 1 LIMIT 4");
$popularProducts = $popularStmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>

<main class="homepage">
    <!-- Hero Section -->
    <section class="hero-section section-block">
        <div class="hero-visual">
            <video id="heroPreviewVideo" src="videos/hero_banner_video.mp4" autoplay loop muted playsinline preload="auto">
                <source src="videos/hero_banner_video.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            <div class="hero-overlay">
                <p class="eyebrow">SINGAPORE · RUN CLUB</p>
                <h1>Ignite the human spirit through movement.</h1>
                <p>Precision-fit running shoes engineered for daily miles, tempo work, and race-day efforts. Discover elite models from ASICS, Saucony, HOKA, New Balance, and On.</p>
                <div class="hero-cta">
                    <a href="men.php" class="btn btn-primary">Shop Men's Shoes</a>
                    <a href="women.php" class="btn btn-secondary">Shop Women's Shoes</a>
                </div>
            </div>
        </div>
        <div class="hero-meta">
            <span>ON x SoleSprint · Cloudmonster 2</span>
            <span>Limited release · Run-only collection</span>
        </div>
    </section>

    <!-- Featured Categories -->
    <section class="featured-categories container section-block">
        <div class="section-header">
            <h2 class="section-title">Shop the Type of Shoes</h2>
            <p>Every pair is tuned for performance—choose the stride that fits your miles.</p>
        </div>
        <div class="category-grid">
            <a href="men.php" class="category-card category-shoes">
                <div class="category-meta">
                    <p>Men</p>
                    <h3>Everyday trainers</h3>
                </div>
            </a>
            <a href="women.php" class="category-card category-apparel">
                <div class="category-meta">
                    <p>Women</p>
                    <h3>Responsive cushion</h3>
                </div>
            </a>
            <a href="brands.php" class="category-card category-accessories">
                <div class="category-meta">
                    <p>Race day</p>
                    <h3>Carbon-plated speed</h3>
                </div>
            </a>
        </div>
    </section>

    <!-- New Arrivals -->
    <?php if (!empty($newArrivals)): ?>
    <section class="new-arrivals container section-block">
        <div class="section-header">
            <h2 class="section-title">New Arrivals</h2>
            <a href="brands.php" class="link-inline">View all brands →</a>
        </div>
        <div class="product-carousel new-arrivals-carousel">
            <?php foreach ($newArrivals as $product): ?>
            <?php $productImage = getPrimaryProductImage($product['name'], $product['image_url']); ?>
            <article class="product-card compact-card">
                <span class="meta-label">NEW</span>
                <a href="product.php?id=<?php echo $product['id']; ?>" class="product-link">
                    <div class="product-brand"><?php echo htmlspecialchars($product['brand']); ?></div>
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($productImage); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" loading="lazy">
                    </div>
                    <div class="product-info">
                        <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>
                        <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="product-price"><?php echo formatPrice($product['price']); ?></p>
                        <?php if ($product['stock'] > 0): ?>
                        <span class="stock-badge">● In stock</span>
                        <?php else: ?>
                        <span class="stock-badge out-of-stock">Out of stock</span>
                        <?php endif; ?>
                    </div>
                </a>
            </article>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Popular Capsules -->
    <?php if (!empty($popularProducts)): ?>
    <section class="popular-products container section-block">
        <div class="section-header">
            <h2 class="section-title">Run club favorites</h2>
            <p>Tested on Singapore's pavements and park connectors.</p>
        </div>
        <div class="product-carousel favorites-carousel">
            <?php foreach ($popularProducts as $product): ?>
            <?php $productImage = getPrimaryProductImage($product['name'], $product['image_url']); ?>
            <article class="product-card compact-card">
                <span class="popular-badge">✓ Popular choice</span>
                <a href="product.php?id=<?php echo $product['id']; ?>" class="product-link">
                    <div class="product-brand"><?php echo htmlspecialchars($product['brand']); ?></div>
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($productImage); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" loading="lazy">
                    </div>
                    <div class="product-info">
                        <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>
                        <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="product-price"><?php echo formatPrice($product['price']); ?></p>
                        <?php if ($product['stock'] > 0): ?>
                        <span class="stock-badge">● In stock</span>
                        <?php else: ?>
                        <span class="stock-badge out-of-stock">Out of stock</span>
                        <?php endif; ?>
                    </div>
                </a>
            </article>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Brand Partners -->
    <section class="brand-partners container section-block">
        <div class="section-header">
            <h2 class="section-title">Featured Brands</h2>
            <p>Trusted performance partners we lace up with daily.</p>
        </div>
        <div class="brand-grid">
            <figure class="brand-logo">
                <img src="images/Brands Logo/asics_logo.png" alt="ASICS" loading="lazy">
            </figure>
            <figure class="brand-logo">
                <img src="images/Brands Logo/saucony_logo.png" alt="Saucony" loading="lazy">
            </figure>
            <figure class="brand-logo">
                <img src="images/Brands Logo/hoka_logo.png" alt="HOKA" loading="lazy">
            </figure>
            <figure class="brand-logo">
                <img src="images/Brands Logo/newbalance_logo.png" alt="New Balance" loading="lazy">
            </figure>
            <figure class="brand-logo">
                <img src="images/Brands Logo/on_logo.png" alt="On" loading="lazy">
            </figure>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
