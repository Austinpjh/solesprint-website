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

$previewImage = '';
if (!empty($orderItems)) {
    $previewImage = getPrimaryProductImage($orderItems[0]['name'], $orderItems[0]['image_url']);
}

$deliveryDate = date('D, M d', strtotime('+4 days', strtotime($order['created_at'])));
$addressSegments = array_filter(array_map('trim', preg_split('/,/', $order['address'])));
$formattedAddress = implode('<br>', array_map('htmlspecialchars', $addressSegments));
$orderTotal = formatPrice($order['total_amount']);
$itemCount = 0;
foreach ($orderItems as $item) {
    $itemCount += (int)($item['quantity'] ?? 0);
}
$faqEntries = [
    [
        'question' => 'When will I receive shipping updates?',
        'answer' => 'Tracking details will be emailed once your parcel departs our warehouse—typically within 24 hours.'
    ],
    [
        'question' => 'Can I change my delivery address?',
        'answer' => 'Yes. Reply to your confirmation email within 2 hours of purchase and our concierge team will update the address for you.'
    ],
    [
        'question' => 'What is the SoleSprint return policy?',
        'answer' => 'You have 30 days to return unworn gear. Repack the items, attach the prepaid label in your email, and drop it off at any SingPost location.'
    ]
];
$pageTitle = 'Order Confirmation - SoleSprint';
?>

<?php include 'includes/header.php'; ?>

<main class="confirmation-page">
    <div class="container">
        <section class="confirmation-hero-card">
            <p class="eyebrow">Order confirmed</p>
            <h1>You're all set.</h1>
            <p class="hero-copy">We'll send confirmation and delivery updates to <strong><?php echo htmlspecialchars($order['customer_email']); ?></strong></p>
            <a class="order-link" href="mockup-review.php?order=<?php echo $orderNumber; ?>">Order #<?php echo htmlspecialchars($orderNumber); ?></a>
            <div class="hero-metrics">
                <div class="metric-card">
                    <span>Arrives</span>
                    <strong><?php echo $deliveryDate; ?></strong>
                    <p>Tracked courier shipping</p>
                </div>
                <div class="metric-card">
                    <span>Total paid</span>
                    <strong><?php echo $orderTotal; ?></strong>
                    <p><?php echo $itemCount; ?> <?php echo $itemCount === 1 ? 'item' : 'items'; ?> in this order</p>
                </div>
            </div>
        </section>

        <section class="confirmation-panels">
            <article class="confirmation-card">
                <div class="card-header">
                    <p class="eyebrow">Shipping to</p>
                    <span class="status-pill">Preparing</span>
                </div>
                <div class="address-block"><?php echo $formattedAddress; ?></div>
                <p class="contact-line">Contact: <?php echo htmlspecialchars($order['phone']); ?></p>
            </article>

            <article class="confirmation-card">
                <div class="card-header">
                    <p class="eyebrow">Order summary</p>
                </div>
                <?php if (!empty($orderItems)): ?>
                <ul class="order-line-items">
                    <?php foreach ($orderItems as $item): ?>
                    <li>
                        <div>
                            <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                            <p><?php echo htmlspecialchars($item['brand']); ?> · Size <?php echo htmlspecialchars($item['size_selected']); ?> · Qty <?php echo (int)$item['quantity']; ?></p>
                        </div>
                        <span><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php else: ?>
                <p class="muted">Items will appear here once processed.</p>
                <?php endif; ?>
                <div class="order-total-row">
                    <span>Total</span>
                    <strong><?php echo $orderTotal; ?></strong>
                </div>
            </article>
        </section>

        <section class="delivery-highlight">
            <div class="delivery-copy">
                <p class="eyebrow">Delivering soon</p>
                <h2>Delivers <?php echo $deliveryDate; ?></h2>
                <p>Expect a notification once your parcel is scanned by the courier. Need to make a change? Let us know within 2 hours.</p>
                <?php if (!empty($orderItems)): ?>
                <ul>
                    <?php foreach ($orderItems as $item): ?>
                    <li><?php echo htmlspecialchars($item['name']); ?> · Size <?php echo htmlspecialchars($item['size_selected']); ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
                <div class="delivery-actions">
                    <a class="link-inline" href="mockup-review.php?order=<?php echo $orderNumber; ?>">Review order</a>
                    <span class="divider-dot" aria-hidden="true"></span>
                    <a class="link-inline" href="contact.php">Need support?</a>
                </div>
            </div>
            <div class="delivery-art">
                <?php if ($previewImage): ?>
                <img src="<?php echo htmlspecialchars($previewImage); ?>" alt="<?php echo htmlspecialchars($orderItems[0]['name'] ?? 'SoleSprint product'); ?>">
                <?php else: ?>
                <div class="image-placeholder">SoleSprint</div>
                <?php endif; ?>
            </div>
        </section>

        <section class="community-banner">
            <div class="community-overlay">
                <p class="eyebrow">Community</p>
                <h3>Join our run club today.</h3>
                <p>Weekly coached sessions, early product drops, and coffee after every long run.</p>
                <a href="#" class="btn btn-secondary" onclick="return false;">See activities</a>
            </div>
        </section>

        <section class="confirmation-faq">
            <h2>Frequently asked questions</h2>
            <div class="faq-list">
                <?php foreach ($faqEntries as $index => $faq): ?>
                <article class="faq-entry">
                    <button class="faq-question" type="button" data-faq-toggle aria-expanded="false">
                        <span><?php echo htmlspecialchars($faq['question']); ?></span>
                        <span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer" hidden>
                        <p><?php echo htmlspecialchars($faq['answer']); ?></p>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </section>

        <div class="confirmation-actions">
            <a href="index.php" class="btn btn-primary">Continue shopping</a>
            <a href="mockup-review.php?order=<?php echo $orderNumber; ?>" class="btn btn-secondary">View order details</a>
        </div>
    </div>
</main>

<script>
document.querySelectorAll('[data-faq-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const expanded = btn.getAttribute('aria-expanded') === 'true';
        const answer = btn.nextElementSibling;
        const entry = btn.closest('.faq-entry');
        btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
        btn.querySelector('.faq-icon').textContent = expanded ? '+' : '-';
        if (answer) {
            answer.hidden = expanded;
        }
        if (entry) {
            entry.classList.toggle('is-open', !expanded);
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>
