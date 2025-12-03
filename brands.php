<?php
require_once 'php/db_connect.php';
require_once 'php/functions.php';

$pageTitle = 'Browse by Brand - SoleSprint';
$pageDescription = 'Shop running shoes from ASICS, Saucony, HOKA, New Balance, and On Running.';

// Get selected brand
$selectedBrand = $_GET['brand'] ?? '';

// Get all brands with product counts
$brandsStmt = $pdo->query("
    SELECT brand, COUNT(*) as product_count 
    FROM products 
    GROUP BY brand 
    ORDER BY brand
");
$brands = $brandsStmt->fetchAll();

// Get products for selected brand or all if none selected
if ($selectedBrand) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE brand = ? ORDER BY is_popular DESC, name ASC");
    $stmt->execute([$selectedBrand]);
} else {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY brand, is_popular DESC, name ASC");
}
$products = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>

<main class="brands-page">
    <div class="container">
        <section class="brands-hero section-block">
            <h1>Shop by Brand</h1>
            <p>Explore our curated collection from the world's leading running shoe brands</p>
        </section>
        
        <!-- Brand Filters -->
        <div class="brand-filter-bar">
            <span class="brand-filter-summary"><?php echo $selectedBrand ? 'Showing ' . htmlspecialchars($selectedBrand) : 'All brands'; ?></span>
        </div>
        <div class="brand-filters" id="brandFilterList">
            <a href="brands.php" class="brand-filter <?php echo !$selectedBrand ? 'active' : ''; ?>">
                All Brands
            </a>
            <?php foreach ($brands as $brand): ?>
            <a href="brands.php?brand=<?php echo urlencode($brand['brand']); ?>" 
               class="brand-filter <?php echo $selectedBrand === $brand['brand'] ? 'active' : ''; ?>">
                <?php echo htmlspecialchars($brand['brand']); ?> 
                <span class="count">(<?php echo $brand['product_count']; ?>)</span>
            </a>
            <?php endforeach; ?>
        </div>
        
        <!-- Brand Information -->
        <?php if ($selectedBrand): ?>
        <div class="brand-info">
            <?php
            $brandDescriptions = [
                'ASICS' => [
                    'title' => 'ASICS - Anima Sana In Corpore Sano',
                    'description' => 'A sound mind in a sound body. ASICS has been pioneering running shoe technology since 1949, combining Japanese craftsmanship with cutting-edge innovation. Known for their GEL cushioning technology and precision engineering.',
                    'highlight' => 'Perfect for: Stability seekers and long-distance runners'
                ],
                'Saucony' => [
                    'title' => 'Saucony - Run Your World',
                    'description' => 'With over 120 years of heritage, Saucony delivers performance-driven running shoes with a focus on fit and feel. Their PWRRUN cushioning and Carbon-fiber plates in racing shoes make them a favorite among competitive runners.',
                    'highlight' => 'Perfect for: Speed work and racing'
                ],
                'HOKA' => [
                    'title' => 'HOKA - Time to Fly',
                    'description' => 'Revolutionary maximalist cushioning that doesn\'t compromise on weight. HOKA\'s oversized midsoles and Meta-Rocker technology provide a smooth, efficient ride that feels like floating on clouds.',
                    'highlight' => 'Perfect for: Ultra runners and comfort enthusiasts'
                ],
                'New Balance' => [
                    'title' => 'New Balance - Always in Beta',
                    'description' => 'Blending performance with style, New Balance brings FuelCell technology and Fresh Foam cushioning to create shoes that excel on both the track and the streets. Known for their wide-width options and commitment to quality.',
                    'highlight' => 'Perfect for: Everyday training and versatile runners'
                ],
                'On' => [
                    'title' => 'On Running - Engineered in Switzerland',
                    'description' => 'Swiss precision meets innovative design with On\'s CloudTec® technology. Each pod compresses individually for a soft landing, then locks firm for powerful take-offs. Engineered for performance, designed for style.',
                    'highlight' => 'Perfect for: Performance runners seeking innovation'
                ]
            ];
            
            $info = $brandDescriptions[$selectedBrand] ?? null;
            if ($info):
            ?>
            <div class="brand-detail">
                <h2><?php echo $info['title']; ?></h2>
                <p class="brand-description"><?php echo $info['description']; ?></p>
                <p class="brand-highlight"><?php echo $info['highlight']; ?></p>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <!-- Products Grid -->
        <div class="products-section section-block">
            <div class="section-header">
                <h2><?php echo $selectedBrand ? htmlspecialchars($selectedBrand) . ' Shoes' : 'All Brands'; ?></h2>
                <p><?php echo count($products); ?> products</p>
            </div>
            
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
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
