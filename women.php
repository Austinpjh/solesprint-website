<?php
require_once 'php/db_connect.php';
require_once 'php/functions.php';

$pageTitle = "Women's Running Shoes - SoleSprint";
$pageDescription = "Shop the latest women's running shoes from top brands.";

// Get filter parameters
$brand = trim($_GET['brand'] ?? '');
$sort = $_GET['sort'] ?? '';
$size = trim($_GET['size'] ?? '');
$searchTerm = trim($_GET['q'] ?? '');
$priceMin = isset($_GET['price_min']) && $_GET['price_min'] !== '' ? (float)$_GET['price_min'] : null;
$priceMax = isset($_GET['price_max']) && $_GET['price_max'] !== '' ? (float)$_GET['price_max'] : null;

if ($priceMin !== null && $priceMax !== null && $priceMin > $priceMax) {
    [$priceMin, $priceMax] = [$priceMax, $priceMin];
}

// Build query - allow for inconsistent casing/labels in the gender column
$query = "SELECT * FROM products WHERE LOWER(gender) IN ('women', 'unisex')";
$params = [];

if ($brand !== '') {
    $query .= " AND brand = ?";
    $params[] = $brand;
}

if ($size !== '') {
    $query .= " AND FIND_IN_SET(?, size_available)";
    $params[] = $size;
}

if ($searchTerm !== '') {
    $query .= " AND name LIKE ?";
    $params[] = "%$searchTerm%";
}

if ($priceMin !== null) {
    $query .= " AND price >= ?";
    $params[] = $priceMin;
}

if ($priceMax !== null) {
    $query .= " AND price <= ?";
    $params[] = $priceMax;
}

// Sorting
if ($sort === 'price_low') {
    $query .= " ORDER BY price ASC";
} elseif ($sort === 'price_high') {
    $query .= " ORDER BY price DESC";
} else {
    $query .= " ORDER BY is_popular DESC, name ASC";
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get brands for filter
$brandsStmt = $pdo->query("SELECT DISTINCT brand FROM products WHERE LOWER(gender) IN ('women', 'unisex') ORDER BY brand");
$brands = $brandsStmt->fetchAll(PDO::FETCH_COLUMN);
$sizeOptions = ['36', '37', '37.5', '38', '38.5', '39', '40', '40.5', '41', '42', '42.5'];
$reactProducts = array_map(function ($product) {
    return [
        'id' => (int)$product['id'],
        'name' => $product['name'],
        'brand' => $product['brand'],
        'price' => (float)$product['price'],
        'priceFormatted' => formatPrice($product['price']),
        'category' => $product['category'] ?? 'Running',
        'description' => $product['description'] ?? '',
        'image' => getPrimaryProductImage($product['name'], $product['image_url']),
        'sizes' => array_values(array_filter(array_map('trim', explode(',', $product['size_available'])))),
        'isPopular' => (bool)$product['is_popular'],
        'stock' => (int)$product['stock'],
    ];
}, $products);
?>

<?php include 'includes/header.php'; ?>

<main class="category-page">
    <div class="container">
        <!-- Breadcrumb -->
        <nav class="breadcrumb">
            <a href="index.php">Home</a> > <span>Women's Footwear</span>
        </nav>
        
        <!-- Hero Banner -->
        <section class="category-hero women-hero section-block">
            <h1>WOMEN'S FOOTWEAR</h1>
            <p>Race-ready, trail-tough, or recovery built—shoes built for every step.</p>
        </section>
        
        <!-- // --- Additional Version Enhancements Start --- // -->
        <div
            id="productFilterApp"
            class="mt-12"
            data-products="<?php echo htmlspecialchars(json_encode($reactProducts), ENT_QUOTES, 'UTF-8'); ?>"
            data-brands="<?php echo htmlspecialchars(json_encode($brands), ENT_QUOTES, 'UTF-8'); ?>"
            data-sizes="<?php echo htmlspecialchars(json_encode($sizeOptions), ENT_QUOTES, 'UTF-8'); ?>"
            data-page-title="Women's Footwear"
            data-page-description="Race-ready, trail-tough, or recovery built—shoes built for every step."
        ></div>
        <!-- // --- Additional Version Enhancements End --- // -->

        <!-- Fallback server-rendered grid -->
        <div class="fallback-product-grid section-block">
            <div class="filter-bar">
                <button class="filter-toggle" type="button" data-filter-toggle="#fallbackFilterWomen" aria-controls="fallbackFilterWomen" aria-expanded="true">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M2 6h16M5 11h10M8 16h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    Filters
                </button>
                <div class="results-count"><?php echo count($products); ?> RESULTS</div>
            </div>
            <div class="category-content">
                <aside class="filter-sidebar" id="fallbackFilterWomen">
                    <form class="filter-form" method="GET">
                        <div class="filter-section">
                            <h3>SEARCH</h3>
                            <input type="text" name="q" value="<?php echo htmlspecialchars($searchTerm); ?>" placeholder="Search collection" class="filter-search">
                        </div>
                        <div class="filter-section">
                            <h3>Sort by</h3>
                            <label><input type="radio" name="sort" value="" <?php echo !$sort ? 'checked' : ''; ?>> Featured</label>
                            <label><input type="radio" name="sort" value="price_low" <?php echo $sort === 'price_low' ? 'checked' : ''; ?>> Price: low to high</label>
                            <label><input type="radio" name="sort" value="price_high" <?php echo $sort === 'price_high' ? 'checked' : ''; ?>> Price: high to low</label>
                        </div>
                        <div class="filter-section">
                            <h3>Brand</h3>
                            <label><input type="radio" name="brand" value="" <?php echo $brand === '' ? 'checked' : ''; ?>> All brands</label>
                            <?php foreach ($brands as $brandName): ?>
                            <label>
                                <input type="radio" name="brand" value="<?php echo htmlspecialchars($brandName); ?>" <?php echo $brand === $brandName ? 'checked' : ''; ?>>
                                <?php echo htmlspecialchars($brandName); ?>
                            </label>
                            <?php endforeach; ?>
                        </div>
                        <div class="filter-section">
                            <h3>EU Women's shoe size</h3>
                            <div class="size-grid">
                                <label><input type="radio" name="size" value="" <?php echo $size === '' ? 'checked' : ''; ?>> All</label>
                                <?php foreach ($sizeOptions as $s): ?>
                                <label>
                                    <input type="radio" name="size" value="<?php echo htmlspecialchars($s); ?>" <?php echo $size === $s ? 'checked' : ''; ?>>
                                    <?php echo htmlspecialchars($s); ?>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="filter-section">
                            <h3>Price (SGD)</h3>
                            <div class="price-range">
                                <input type="number" name="price_min" placeholder="Min" value="<?php echo htmlspecialchars($priceMin ?? ''); ?>" min="0" step="1">
                                <input type="number" name="price_max" placeholder="Max" value="<?php echo htmlspecialchars($priceMax ?? ''); ?>" min="0" step="1">
                            </div>
                        </div>
                        <div class="filter-actions">
                            <button type="submit" class="btn btn-primary btn-block">Apply filters</button>
                            <a href="women.php" class="reset-link">Reset filters</a>
                        </div>
                    </form>
                </aside>
                <div class="products-area">
                    <div class="product-grid">
                        <?php foreach ($products as $product): ?>
                        <?php $productImage = getPrimaryProductImage($product['name'], $product['image_url']); ?>
                        <div class="product-card">
                            <?php if ($product['is_popular']): ?>
                            <span class="popular-badge">✓ Popular choice</span>
                            <?php endif; ?>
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
                        </div>
                        <?php endforeach; ?>
                        <?php if (empty($products)): ?>
                        <p class="empty-state">No products match your filters right now. Clear filters to view the full collection.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
