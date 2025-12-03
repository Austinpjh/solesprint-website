<?php
require_once 'php/db_connect.php';
require_once 'php/functions.php';

$pageTitle = 'Checkout - SoleSprint';
$cart = $_SESSION['cart'] ?? [];
$cartTotal = getCartTotal();

if (empty($cart)) {
    header('Location: cart.php');
    exit;
}

$errors = [];
$success = false;
$selectedPayment = $_POST['payment_method'] ?? 'card';
$expressCheckoutPosted = $_POST['express_checkout'] ?? '0';

// Process checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate inputs
    $email = cleanInput($_POST['email'] ?? '');
    $firstName = cleanInput($_POST['first_name'] ?? '');
    $lastName = cleanInput($_POST['last_name'] ?? '');
    $address = cleanInput($_POST['address'] ?? '');
    $apartment = cleanInput($_POST['apartment'] ?? '');
    $postal = cleanInput($_POST['postal'] ?? '');
    $country = cleanInput($_POST['country'] ?? 'Singapore');
    $phone = cleanInput($_POST['phone'] ?? '');
    $paymentMethod = cleanInput($_POST['payment_method'] ?? 'card');
    $selectedPayment = $paymentMethod;
    $cardNumberRaw = preg_replace('/\D+/', '', $_POST['card_number'] ?? '');
    $cardNumber = cleanInput($cardNumberRaw);
    $expiry = cleanInput($_POST['expiry'] ?? '');
    $cvv = cleanInput($_POST['cvv'] ?? '');
    $cardName = cleanInput($_POST['card_name'] ?? '');
    
    if (empty($email) || !isValidEmail($email)) {
        $errors[] = 'Valid email is required';
    }
    if (empty($firstName)) {
        $errors[] = 'First name is required';
    }
    if (empty($lastName)) {
        $errors[] = 'Last name is required';
    }
    if (empty($address)) {
        $errors[] = 'Address is required';
    }
    if (empty($postal) || !preg_match('/^[0-9]{5,6}$/', $postal)) {
        $errors[] = 'Valid postal code is required';
    }
    if (empty($phone) || !isValidPhone($phone)) {
        $errors[] = 'Valid phone number is required';
    }
    if ($paymentMethod === 'card') {
        if (empty($cardNumber) || !preg_match('/^[0-9]{12,19}$/', $cardNumber)) {
            $errors[] = 'Valid card number is required';
        }
        if (empty($expiry) || !preg_match('/^(0[1-9]|1[0-2])\\s*\\/\\s*[0-9]{2}$/', $expiry)) {
            $errors[] = 'Valid expiration date is required';
        }
        if (empty($cvv) || !preg_match('/^[0-9]{3,4}$/', $cvv)) {
            $errors[] = 'Valid security code is required';
        }
        if (empty($cardName)) {
            $errors[] = 'Name on card is required';
        }
    }
    
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            
            // Generate order number
            $orderNumber = generateOrderNumber();
            $customerName = $firstName . ' ' . $lastName;
            $fullAddress = $address;
            if (!empty($apartment)) {
                $fullAddress .= ', ' . $apartment;
            }
            $fullAddress .= ', ' . $country . ' ' . $postal;
            
            // Insert order
            $stmt = $pdo->prepare("INSERT INTO orders (order_number, customer_name, customer_email, address, phone, total_amount, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
            $stmt->execute([$orderNumber, $customerName, $email, $fullAddress, $phone, $cartTotal]);
            $orderId = $pdo->lastInsertId();
            
            // Insert order items
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, size_selected, quantity, price) VALUES (?, ?, ?, ?, ?)");
            foreach ($cart as $item) {
                $stmt->execute([$orderId, $item['id'], $item['size'], $item['quantity'], $item['price']]);
            }
            
            $pdo->commit();
            
            // Send confirmation email
            $itemSummary = '<ul style="padding-left:18px;">';
            foreach ($cart as $item) {
                $lineTotal = $item['price'] * $item['quantity'];
                $itemSummary .= '<li>' . htmlspecialchars($item['name']) . ' · Size ' . htmlspecialchars($item['size']) . ' × ' . (int)$item['quantity'] . ' — ' . formatPrice($lineTotal) . '</li>';
            }
            $itemSummary .= '</ul>';

            $emailSubject = "Order Confirmation - #$orderNumber";
            $paymentLabel = 'Card';
            if ($paymentMethod === 'paypal') {
                $paymentLabel = 'PayPal';
            } elseif ($paymentMethod === 'gpay') {
                $paymentLabel = 'Google Pay';
            }

            $emailBody = "<h1>Thank you for your order!</h1>"
                . "<p>Order number: <strong>$orderNumber</strong></p>"
                . "<p>Total: " . formatPrice($cartTotal) . "</p>"
                . "<p>Payment method: $paymentLabel</p>"
                . "<h2 style=\"font-size:18px;margin-top:20px;\">Items</h2>$itemSummary"
                . "<p>We will deliver to: $fullAddress</p>";
            sendEmail($email, $emailSubject, $emailBody);
            sendEmail('orders@solesprint.com', "New SoleSprint Order - #$orderNumber", $emailBody);
            
            // Clear cart
            $_SESSION['cart'] = [];
            $_SESSION['last_order_id'] = $orderId;
            
            // Redirect to confirmation
            header('Location: order-confirmation.php?order=' . $orderNumber);
            exit;
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'Error processing order. Please try again.';
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<main class="checkout-page">
    <div class="container">
        <div class="checkout-layout">
            <!-- Left: Checkout Form -->
            <div class="checkout-form">
                <h1>Checkout</h1>
                
                <form method="POST" id="checkoutForm">
                    <input type="hidden" name="express_checkout" id="expressCheckoutFlag" value="<?php echo htmlspecialchars($expressCheckoutPosted === '1' ? '1' : '0'); ?>">
                    <!-- Express Checkout -->
                    <section class="express-checkout">
                        <p class="express-label">Express checkout</p>
                        <input type="radio" name="payment_method" value="gpay" id="paymentGpay" class="sr-only" aria-hidden="true" <?php echo ($selectedPayment === 'gpay') ? 'checked' : ''; ?>>
                        <button class="gpay-btn" type="submit" id="expressCheckoutBtn" name="checkout_action" value="gpay" aria-label="Checkout faster with Google Pay">
                            <span class="gpay-icon">G</span>
                            <span class="gpay-text">Pay</span>
                        </button>
                        <p class="divider"><span>OR</span></p>
                    </section>
                    
                    <?php if (!empty($errors)): ?>
                    <div class="error-messages">
                        <?php foreach ($errors as $error): ?>
                            <p class="error"><?php echo $error; ?></p>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Contact -->
                    <section class="form-section">
                        <div class="section-header">
                            <h2>Contact</h2>
                            <a href="#">Sign in</a>
                        </div>
                        <input type="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                        <label>
                            <input type="checkbox" name="newsletter" <?php echo isset($_POST['newsletter']) ? 'checked' : ''; ?>>
                            Subscribe to the On newsletter to receive email updates about new product releases, exclusive events and athlete stories. <a href="#">Read more</a>
                        </label>
                    </section>
                    
                    <!-- Delivery -->
                    <section class="form-section">
                        <h2>Delivery</h2>
                        <select name="country" required>
                            <option value="Singapore" <?php echo (($_POST['country'] ?? 'Singapore') === 'Singapore') ? 'selected' : ''; ?>>Singapore</option>
                        </select>
                        <div class="form-row">
                            <input type="text" name="first_name" placeholder="First name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>" required>
                            <input type="text" name="last_name" placeholder="Last name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>" required>
                        </div>
                        <input type="text" name="address" placeholder="Address" value="<?php echo htmlspecialchars($_POST['address'] ?? ''); ?>" required>
                        <input type="text" name="apartment" placeholder="Apartment, suite, etc. (optional)" value="<?php echo htmlspecialchars($_POST['apartment'] ?? ''); ?>">
                        <input type="text" name="postal" placeholder="Postal code" value="<?php echo htmlspecialchars($_POST['postal'] ?? ''); ?>" pattern="^[0-9]{5,6}$" inputmode="numeric" maxlength="6" required>
                        <input type="tel" name="phone" placeholder="Phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" pattern="^[0-9+\s-]{8,}$" inputmode="tel" required>
                        <label>
                            <input type="checkbox" name="save_info" <?php echo isset($_POST['save_info']) ? 'checked' : ''; ?>>
                            Save this information for next time
                        </label>
                    </section>
                    
                    <!-- Shipping Method -->
                    <section class="form-section">
                        <h2>Shipping method</h2>
                        <p class="info-text">Orders ship from Hong Kong and are considered international. Couriers may contact you for additional information, delivery can't proceed without this process.</p>
                        <p class="info-text">Enter your shipping address to view available shipping methods.</p>
                    </section>
                    
                    <!-- Payment -->
                    <section class="form-section">
                        <h2>Payment</h2>
                        <p class="info-text">All transactions are secure and encrypted.</p>
                        
                        <div class="payment-option">
                            <label>
                                <input type="radio" name="payment_method" value="card" <?php echo ($selectedPayment === 'card') ? 'checked' : ''; ?>>
                                <span>Credit card</span>
                                <div class="card-logos">
                                    <span>VISA</span>
                                    <span>MC</span>
                                    <span>Discover</span>
                                    <span>+7</span>
                                </div>
                            </label>
                            <div class="card-fields">
                                <div class="card-field">
                                    <input type="text" name="card_number" placeholder="Card number" value="<?php echo htmlspecialchars($_POST['card_number'] ?? ''); ?>" data-card-field inputmode="numeric" autocomplete="cc-number">
                                </div>
                                <div class="form-row">
                                    <div class="card-field">
                                        <input type="text" name="expiry" placeholder="Expiration date (MM / YY)" value="<?php echo htmlspecialchars($_POST['expiry'] ?? ''); ?>" data-card-field inputmode="numeric" autocomplete="cc-exp">
                                    </div>
                                    <div class="card-field">
                                        <input type="text" name="cvv" placeholder="Security code" value="<?php echo htmlspecialchars($_POST['cvv'] ?? ''); ?>" data-card-field inputmode="numeric" autocomplete="cc-csc">
                                    </div>
                                </div>
                                <div class="card-field">
                                    <input type="text" name="card_name" placeholder="Name on card" value="<?php echo htmlspecialchars($_POST['card_name'] ?? ''); ?>" data-card-field autocomplete="cc-name">
                                </div>
                                <label class="billing-checkbox">
                                    <input type="checkbox" name="billing_same" <?php echo (($_SERVER['REQUEST_METHOD'] !== 'POST') || isset($_POST['billing_same'])) ? 'checked' : ''; ?>>
                                    Use shipping address as billing address
                                </label>
                            </div>
                        </div>
                        
                        <div class="payment-option">
                            <label>
                                <input type="radio" name="payment_method" value="paypal" <?php echo ($selectedPayment === 'paypal') ? 'checked' : ''; ?>>
                                <span>PayPal</span>
                                <span class="paypal-logo">PayPal</span>
                            </label>
                        </div>
                    </section>
                    
                    <!-- Gift Card -->
                    <section class="form-section">
                        <h2>Gift card</h2>
                        <label>
                            <input type="checkbox" name="use_gift_card" <?php echo isset($_POST['use_gift_card']) ? 'checked' : ''; ?>>
                            Apply a gift card
                        </label>
                    </section>
                    
                    <button type="submit" class="btn btn-primary btn-block" id="payNowBtn" name="checkout_action" value="standard">Pay now</button>
                    
                    <div class="legal-links">
                        <a href="#">Terms & conditions</a>
                        <a href="#">Privacy policy</a>
                        <a href="#">Accessibility</a>
                        <a href="#">Imprint</a>
                    </div>
                </form>
            </div>
            
            <!-- Right: Order Summary -->
            <div class="order-summary">
                <div class="summary-items">
                    <?php foreach ($cart as $item): ?>
                    <div class="summary-item">
                        <div class="item-image">
                            <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <span class="item-qty"><?php echo $item['quantity']; ?></span>
                        </div>
                        <div class="item-info">
                            <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                            <p>Size: <?php echo htmlspecialchars($item['size']); ?></p>
                            <p>Color: <?php echo htmlspecialchars($item['brand']); ?></p>
                            <p>Gender: mens</p>
                        </div>
                        <div class="item-price"><?php echo formatPrice($item['price']); ?></div>
                    </div>
                    <?php endforeach; ?>
                    
                    <?php if (count($cart) > 3): ?>
                    <button class="show-more">Scroll for more items ↓</button>
                    <?php endif; ?>
                </div>
                
                <div class="discount-code">
                    <input type="text" placeholder="Discount code">
                    <button>Apply</button>
                </div>
                
                <div class="summary-totals">
                    <div class="summary-row">
                        <span>Subtotal · <?php echo getCartCount(); ?> items</span>
                        <span><?php echo formatPrice($cartTotal); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span class="link">Enter shipping address</span>
                    </div>
                    <div class="summary-total">
                        <span>Total</span>
                        <span class="currency">SGD <?php echo formatPrice($cartTotal); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
const checkoutForm = document.getElementById('checkoutForm');
const expressBtn = document.getElementById('expressCheckoutBtn');
const payNowBtn = document.getElementById('payNowBtn');
const expressFlag = document.getElementById('expressCheckoutFlag');
const gpayRadio = document.getElementById('paymentGpay');
const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
const cardRadio = document.querySelector('input[name="payment_method"][value="card"]');
const cardInputs = document.querySelectorAll('[data-card-field]');

function syncCardFields() {
    const selected = document.querySelector('input[name="payment_method"]:checked')?.value;
    const requireCard = selected === 'card';
    cardInputs.forEach((input) => {
        input.required = requireCard;
        input.closest('.card-field')?.classList.toggle('is-disabled', !requireCard);
    });
}

syncCardFields();

paymentRadios.forEach((radio) => {
    radio.addEventListener('change', () => {
        if (radio.value !== 'gpay' && expressFlag) {
            expressFlag.value = '0';
        }
        syncCardFields();
    });
});

expressBtn?.addEventListener('click', () => {
    if (expressFlag) expressFlag.value = '1';
    if (gpayRadio) gpayRadio.checked = true;
    syncCardFields();
});

payNowBtn?.addEventListener('click', () => {
    if (gpayRadio?.checked && cardRadio) {
        cardRadio.checked = true;
    }
    if (expressFlag) expressFlag.value = '0';
    syncCardFields();
});

checkoutForm?.addEventListener('submit', (event) => {
    if (!checkoutForm.checkValidity()) {
        event.preventDefault();
        checkoutForm.reportValidity();
    }
});
</script>

<?php include 'includes/footer.php'; ?>
