<?php
require_once 'php/db_connect.php';
require_once 'php/functions.php';

$orderNumber = $_GET['order'] ?? '';

if (!$orderNumber) {
    header('Location: index.php');
    exit;
}

// Get order details
$stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = ?");
$stmt->execute([$orderNumber]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: index.php');
    exit;
}

// Get order items
$stmt = $pdo->prepare("
    SELECT oi.*, p.name, p.brand, p.image_url 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$order['id']]);
$orderItems = $stmt->fetchAll();

$message = '';
$success = false;
$statusLabel = formatStatusLabel($order['status']);
$itemCount = array_reduce($orderItems, fn($carry, $item) => $carry + (int)$item['quantity'], 0);
$formattedAddress = implode('<br>', array_map('htmlspecialchars', array_filter(array_map('trim', preg_split('/,/', $order['address'])))));
$primaryItem = $orderItems[0] ?? null;
$heroImage = $primaryItem ? getPrimaryProductImage($primaryItem['name'], $primaryItem['image_url']) : '';
$statusPillClass = 'status-pill status-' . preg_replace('/[^a-z0-9-]/', '', strtolower($order['status']));
$statusCopy = [
    'pending' => [
        'title' => 'Awaiting confirmation',
        'copy' => 'Your order is awaiting final confirmation. We will move it to production once this review is complete.'
    ],
    'confirmed' => [
        'title' => 'Order confirmed',
        'copy' => 'Your kit has been locked in. We will email tracking the moment it leaves our studio.'
    ],
    'revise_requested' => [
        'title' => 'Revision requested',
        'copy' => 'Our designers are reworking your mock-up with the notes you provided. Expect an updated preview soon.'
    ],
];
$statusCard = $statusCopy[$order['status']] ?? [
    'title' => ucfirst($order['status']),
    'copy' => 'We have received your submission and will keep you posted on every milestone.'
];

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'confirm') {
        // Update order status to confirmed
        $stmt = $pdo->prepare("UPDATE orders SET status = 'confirmed' WHERE id = ?");
        $stmt->execute([$order['id']]);
        
        // Send confirmation email
        $emailSubject = "Order Confirmed - #$orderNumber";
        $emailBody = "<h1>Your order has been confirmed!</h1><p>Order number: $orderNumber</p><p>We'll process your order and send it soon.</p>";
        sendEmail($order['customer_email'], $emailSubject, $emailBody);
        
        $success = true;
        $message = 'Order confirmed! We will process your order shortly.';
        $order['status'] = 'confirmed';
        $statusLabel = formatStatusLabel($order['status']);
        
    } elseif ($action === 'request_change') {
        $changeMessage = cleanInput($_POST['change_message'] ?? '');
        
        if (!empty($changeMessage)) {
            // Save change request
        $stmt = $pdo->prepare("UPDATE orders SET mockup_message = ?, status = 'revise_requested' WHERE id = ?");
        $stmt->execute([$changeMessage, $order['id']]);
            
            // Send notification email
            $emailSubject = "Change Request for Order #$orderNumber";
            $emailBody = "<h1>Change Request Received</h1><p>Order: $orderNumber</p><p>Message: $changeMessage</p>";
            sendEmail('support@solesprint.com', $emailSubject, $emailBody);
            
            $success = true;
            $message = 'Change request submitted. We will contact you shortly.';
            $order['status'] = 'revise_requested';
            $order['mockup_message'] = $changeMessage;
            $statusLabel = formatStatusLabel($order['status']);
        } else {
            $message = 'Please enter a message describing the changes you need.';
        }
    } elseif ($action === 'repeat_order') {
        $_SESSION['cart'] = [];
        foreach ($orderItems as $item) {
            $cartKey = $item['product_id'] . '_' . $item['size_selected'];
            $_SESSION['cart'][$cartKey] = [
                'id' => $item['product_id'],
                'name' => $item['name'],
                'brand' => $item['brand'],
                'price' => $item['price'],
                'image_url' => getPrimaryProductImage($item['name'], $item['image_url']),
                'size' => $item['size_selected'],
                'quantity' => (int)$item['quantity']
            ];
        }
        header('Location: cart.php');
        exit;
    }
}

$pageTitle = 'Review Order - SoleSprint';
?>

<?php include 'includes/header.php'; ?>

<main class="mockup-review-page">
    <div class="container">
        <section class="review-hero-card">
            <div class="hero-text">
                <p class="eyebrow">Order Review</p>
                <h1>Let’s lock in your SoleSprint order</h1>
                <p class="hero-copy">Hi <?php echo htmlspecialchars(explode(' ', $order['customer_name'])[0] ?? $order['customer_name']); ?>, confirm the details below or leave us change notes so we can perfect your gear.</p>
                <span class="<?php echo $statusPillClass; ?>"><?php echo $statusLabel; ?></span>
            </div>
            <div class="hero-meta">
                <div class="meta-card">
                    <span>Order number</span>
                    <strong>#<?php echo htmlspecialchars($orderNumber); ?></strong>
                </div>
                <div class="meta-card">
                    <span>Total</span>
                    <strong><?php echo formatPrice($order['total_amount']); ?></strong>
                    <p><?php echo $itemCount; ?> <?php echo $itemCount === 1 ? 'item' : 'items'; ?></p>
                </div>
                <div class="meta-card">
                    <span>Customer</span>
                    <strong><?php echo htmlspecialchars($order['customer_name']); ?></strong>
                    <p><?php echo htmlspecialchars($order['customer_email']); ?></p>
                </div>
            </div>
        </section>

        <?php if ($message): ?>
        <div class="review-alert <?php echo $success ? 'success' : 'error'; ?>">
            <?php echo $message; ?>
        </div>
        <?php endif; ?>

        <section class="review-summary-grid">
            <article class="review-card">
                <div class="card-header">
                    <p class="eyebrow">Shipping to</p>
                    <span class="status-chip"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></span>
                </div>
                <div class="address-block"><?php echo $formattedAddress ?: nl2br(htmlspecialchars($order['address'])); ?></div>
                <p class="contact-line">Phone: <?php echo htmlspecialchars($order['phone']); ?></p>
            </article>

            <article class="review-card">
                <div class="card-header">
                    <p class="eyebrow">Payment & status</p>
                </div>
                <ul class="detail-list">
                    <li><span>Status</span><strong><?php echo $statusLabel; ?></strong></li>
                    <li><span>Payment</span><strong><?php echo formatPrice($order['total_amount']); ?></strong></li>
                    <li><span>Order placed</span><strong><?php echo date('D, M j · g:ia', strtotime($order['created_at'])); ?></strong></li>
                </ul>
                <?php if (!empty($order['mockup_message'])): ?>
                <div class="note-pill">
                    <p class="eyebrow">Latest note</p>
                    <p><?php echo htmlspecialchars($order['mockup_message']); ?></p>
                </div>
                <?php endif; ?>
            </article>
        </section>

        <section class="review-items-section">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Order items</p>
                    <h2><?php echo $itemCount === 1 ? '1 item' : $itemCount . ' items'; ?> ready for review</h2>
                </div>
                <button type="submit" form="repeatBuildForm" class="repeat-build-btn">Repeat this build</button>
            </div>
            <form method="POST" class="review-item-grid" id="repeatBuildForm">
                <input type="hidden" name="action" value="repeat_order">
                <?php foreach ($orderItems as $item): ?>
                <?php $itemImage = getPrimaryProductImage($item['name'], $item['image_url']); ?>
                <article class="review-item-card">
                    <div class="item-media">
                        <img src="<?php echo htmlspecialchars($itemImage); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                    </div>
                    <div class="item-body">
                        <div>
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p class="brand-line"><?php echo htmlspecialchars($item['brand']); ?></p>
                        </div>
                        <div class="item-meta">
                            <span>Size <?php echo htmlspecialchars($item['size_selected']); ?></span>
                            <span>Qty <?php echo (int)$item['quantity']; ?></span>
                        </div>
                    </div>
                    <div class="item-price">
                        <?php echo formatPrice($item['price'] * $item['quantity']); ?>
                    </div>
                </article>
                <?php endforeach; ?>
            </form>
        </section>

        <section class="review-actions-grid">
            <article class="action-card status-card">
                <p class="eyebrow">Order state</p>
                <h2><?php echo htmlspecialchars($statusCard['title']); ?></h2>
                <p class="lead"><?php echo htmlspecialchars($statusCard['copy']); ?></p>
                <div class="status-meta">
                    <span>Placed <?php echo date('M d, Y · g:i a', strtotime($order['created_at'])); ?></span>
                    <span>Total <?php echo formatPrice($order['total_amount']); ?></span>
                </div>
            </article>
            <article class="action-card">
                <p class="eyebrow">Need tweaks?</p>
                <h2>Request adjustments</h2>
                <p class="lead">Tell us exactly what to change. A designer will respond within 24 hours.</p>
                <form method="POST" class="change-form">
                    <input type="hidden" name="action" value="request_change">
                    <textarea name="change_message" rows="4" placeholder="Describe the materials, sizing, or color edits you need..." required><?php echo htmlspecialchars($_POST['change_message'] ?? ''); ?></textarea>
                    <button type="submit" class="btn btn-secondary">Submit change request</button>
                </form>
            </article>
        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
