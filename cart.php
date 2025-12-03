<?php
require_once 'php/db_connect.php';
require_once 'php/functions.php';

$pageTitle = 'Shopping Cart - SoleSprint';
$cart = $_SESSION['cart'] ?? [];
$cartTotal = getCartTotal();
$cartItemsData = [];
foreach ($cart as $key => $item) {
    $cartItemsData[] = [
        'key' => $key,
        'id' => (int)$item['id'],
        'name' => $item['name'],
        'brand' => $item['brand'],
        'image' => $item['image_url'],
        'size' => $item['size'],
        'price' => (float)$item['price'],
        'priceFormatted' => formatPrice($item['price']),
        'quantity' => (int)$item['quantity'],
    ];
}
?>

<?php include 'includes/header.php'; ?>

<main class="cart-page">
    <div class="container">
        <h1>Shopping Cart</h1>
        
        <?php if (empty($cart)): ?>
        <div class="empty-cart">
            <p>Your cart is empty</p>
            <a href="index.php" class="btn btn-primary">Continue Shopping</a>
        </div>
        <?php else: ?>
        <!-- // --- Additional Version Enhancements Start --- // -->
        <div
            id="cartApp"
            class="mt-10"
            data-items="<?php echo htmlspecialchars(json_encode($cartItemsData), ENT_QUOTES, 'UTF-8'); ?>"
        ></div>
        <!-- // --- Additional Version Enhancements End --- // -->
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
