<?php
require_once 'db_connect.php';
require_once 'functions.php';

// Handle AJAX cart actions
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'add':
        $productId = (int)$_POST['product_id'];
        $size = cleanInput($_POST['size']);
        $quantity = (int)($_POST['quantity'] ?? 1);
        
        // Get product details
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();
        
        if ($product) {
            $cartKey = $productId . '_' . $size;
            
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }
            
            if (isset($_SESSION['cart'][$cartKey])) {
                $_SESSION['cart'][$cartKey]['quantity'] += $quantity;
            } else {
                $_SESSION['cart'][$cartKey] = [
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'brand' => $product['brand'],
                    'price' => $product['price'],
                    'image_url' => getPrimaryProductImage($product['name'], $product['image_url']),
                    'size' => $size,
                    'quantity' => $quantity
                ];
            }
            
            $itemResponse = [
                'name' => $product['name'],
                'brand' => $product['brand'],
                'size' => $size,
                'quantity' => $_SESSION['cart'][$cartKey]['quantity'],
                'price' => (float)$product['price'],
                'formatted_price' => formatPrice($product['price']),
                'subtotal' => formatPrice($product['price'] * $_SESSION['cart'][$cartKey]['quantity']),
                'image_url' => $product['image_url']
            ];
            
            echo json_encode([
                'success' => true,
                'message' => 'Product added to cart',
                'cart_count' => getCartCount(),
                'item' => $itemResponse
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Product not found']);
        }
        break;
        
    case 'update':
        $cartKey = $_POST['cart_key'];
        $quantity = (int)$_POST['quantity'];
        
        if (isset($_SESSION['cart'][$cartKey])) {
            if ($quantity > 0) {
                $_SESSION['cart'][$cartKey]['quantity'] = $quantity;
            } else {
                unset($_SESSION['cart'][$cartKey]);
            }
            
            echo json_encode([
                'success' => true,
                'cart_count' => getCartCount(),
                'cart_total' => getCartTotal()
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Item not found']);
        }
        break;
        
    case 'remove':
        $cartKey = $_POST['cart_key'];
        
        if (isset($_SESSION['cart'][$cartKey])) {
            unset($_SESSION['cart'][$cartKey]);
            
            echo json_encode([
                'success' => true,
                'cart_count' => getCartCount(),
                'cart_total' => getCartTotal()
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Item not found']);
        }
        break;
        
    case 'clear':
        $_SESSION['cart'] = [];
        echo json_encode(['success' => true]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
