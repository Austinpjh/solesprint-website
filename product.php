<?php
require_once 'php/db_connect.php';
require_once 'php/functions.php';

$productId = (int)($_GET['id'] ?? 0);

if (!$productId) {
    header('Location: index.php');
    exit;
}

// Get product details
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: index.php');
    exit;
}

$pageTitle = $product['name'] . ' - SoleSprint';
$pageDescription = $product['description'];
$collectionPage = 'brands.php';
if (strcasecmp($product['gender'], 'Men') === 0) {
    $collectionPage = 'men.php';
} elseif (strcasecmp($product['gender'], 'Women') === 0) {
    $collectionPage = 'women.php';
}

$subtitleParts = array_filter([
    strtoupper($product['brand']),
    $product['category'] ? ucfirst(strtolower($product['category'])) : null
]);
$productSubtitle = implode(' · ', $subtitleParts);

// Get similar products
$similarStmt = $pdo->prepare("SELECT * FROM products WHERE brand = ? AND id != ? LIMIT 4");
$similarStmt->execute([$product['brand'], $productId]);
$similarProducts = $similarStmt->fetchAll();

$sizes = array_filter(array_map('trim', explode(',', $product['size_available'])));
$sizeLabel = $product['gender'] === 'Women' ? "EU Women's" : "EU Men's";
$productImages = getProductImages($product['name']);
if (empty($productImages) && !empty($product['image_url'])) {
    $productImages = [$product['image_url']];
}
$primaryImage = $productImages[0] ?? $product['image_url'];
?>

<?php include 'includes/header.php'; ?>

<main class="product-page">
    <div class="container">
        <!-- Breadcrumb -->
        <nav class="breadcrumb">
            <a href="index.php">Home</a> > 
            <a href="<?php echo $collectionPage; ?>"><?php echo htmlspecialchars(ucfirst(strtolower($product['gender']))); ?></a> > 
            <span><?php echo htmlspecialchars($product['brand']); ?></span>
        </nav>
        
        <div class="product-detail">
            <!-- Product Images -->
            <div class="product-gallery">
                <?php if (!empty($productImages)): ?>
                <div class="gallery-track" role="list">
                    <?php foreach ($productImages as $index => $imagePath): ?>
                    <figure class="gallery-slide" role="listitem">
                        <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="<?php echo htmlspecialchars($product['name']); ?> view <?php echo $index + 1; ?>">
                    </figure>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <figure class="gallery-slide">
                    <img src="<?php echo htmlspecialchars($primaryImage); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                </figure>
                <?php endif; ?>
            </div>
            
            <!-- Product Info -->
            <div class="product-detail-info">
                <div class="product-header">
                    <div>
                        <nav class="product-breadcrumb">
                            <a href="<?php echo $collectionPage; ?>"><?php echo htmlspecialchars($product['brand']); ?></a> >
                            <span><?php echo htmlspecialchars($product['category']); ?></span>
                        </nav>
                        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                        <?php if ($productSubtitle): ?>
                        <p class="product-subtitle"><?php echo htmlspecialchars($productSubtitle); ?></p>
                        <?php endif; ?>
                    </div>
                    <button class="wishlist-btn" aria-label="Add to wishlist">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                        </svg>
                    </button>
                </div>

                <div class="product-meta">
                    <p class="product-price"><?php echo formatPrice($product['price']); ?></p>
                    <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                </div>

                <div class="size-selector">
                    <div class="size-selector-header">
                        <h3><?php echo $sizeLabel; ?> sizes</h3>
                        <button type="button" class="link-inline">Size guide</button>
                    </div>
                    <form class="add-to-cart-form" id="addToCartForm" onsubmit="return false;">
                        <div class="size-select-grid">
                            <?php foreach ($sizes as $sizeValue): ?>
                            <label class="size-pill">
                                <input type="radio" name="selected_size" value="<?php echo htmlspecialchars($sizeValue); ?>">
                                <span><?php echo htmlspecialchars($sizeValue); ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                        <p class="size-helper" id="sizeHelperText" aria-live="polite"></p>
                        <button type="button" class="btn btn-primary btn-block" id="addToBagBtn">Add to bag</button>
                    </form>
                </div>

                <p class="availability-note">If you found your perfect fit with the original Cloudmonster, we recommend taking a size down for the Cloudmonster 2.</p>

                <!-- Product Features -->
                <div class="product-facts">
                    <?php
                    $productFacts = array_filter([
                        'Category' => $product['category'] ?? '',
                        'Gender' => ucfirst(strtolower($product['gender'] ?? '')),
                        'Brand' => $product['brand'] ?? '',
                        'In stock' => isset($product['stock']) ? $product['stock'] . ' pairs' : ''
                    ]);
                    ?>
                    <?php if (!empty($productFacts)): ?>
                    <h3>Product details</h3>
                    <ul>
                        <?php foreach ($productFacts as $label => $value): ?>
                        <li><strong><?php echo htmlspecialchars($label); ?>:</strong> <?php echo htmlspecialchars($value); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Viewed Together -->
        <?php if (!empty($similarProducts)): ?>
        <section class="viewed-together">
            <h2>Viewed together</h2>
            <div class="product-carousel">
                <?php foreach ($similarProducts as $similar): ?>
                <?php $similarImage = getPrimaryProductImage($similar['name'], $similar['image_url']); ?>
                <div class="product-card">
                    <a href="product.php?id=<?php echo $similar['id']; ?>">
                        <div class="product-image">
                            <img src="<?php echo htmlspecialchars($similarImage); ?>" alt="<?php echo htmlspecialchars($similar['name']); ?>" loading="lazy">
                        </div>
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($similar['name']); ?></h3>
                            <p><?php echo htmlspecialchars($similar['description']); ?></p>
                            <p class="price"><?php echo formatPrice($similar['price']); ?></p>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
    </div>
</main>

<!-- Mini Cart Drawer -->
<div class="mini-cart-overlay" id="miniCartOverlay" aria-hidden="true">
    <div class="mini-cart-panel" role="dialog" aria-modal="true" aria-label="Mini cart">
        <button class="mini-cart-close" id="miniCartClose" aria-label="Close mini cart">&times;</button>
        <p class="mini-cart-title">Added to your bag</p>
        <div class="mini-cart-item">
            <div class="mini-cart-thumb">
                <img src="<?php echo htmlspecialchars($primaryImage); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" id="miniCartImage">
            </div>
            <div class="mini-cart-copy">
                <h3 id="miniCartName"><?php echo htmlspecialchars($product['name']); ?></h3>
                <p id="miniCartMeta">Size — pending selection</p>
            </div>
            <div class="mini-cart-price" id="miniCartPrice"><?php echo formatPrice($product['price']); ?></div>
        </div>
        <div class="mini-cart-actions">
            <a href="checkout.php" class="btn btn-primary">Checkout</a>
            <a href="cart.php" class="btn btn-secondary">View cart</a>
        </div>
    </div>
</div>

<script>
window.productData = <?php echo json_encode($product); ?>;
</script>

<?php include 'includes/footer.php'; ?>
