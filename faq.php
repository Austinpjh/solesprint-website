<?php
require_once 'php/db_connect.php';
require_once 'php/functions.php';

$pageTitle = 'Frequently Asked Questions - SoleSprint';
$pageDescription = 'Find answers to common questions about SoleSprint products, shipping, returns, and more.';
?>

<?php include 'includes/header.php'; ?>

<main class="faq-page">
    <div class="container">
        <section class="faq-hero section-block">
            <p class="eyebrow">Help Center</p>
            <h1>Frequently Asked Questions</h1>
            <p>Need a quick answer? Browse the topics below or reach out to our run specialists for personalized guidance.</p>
        </section>
        
        <div class="faq-grid section-block">
            <section class="faq-card">
                <h2>Ordering & Payment</h2>
                
                <div class="faq-item">
                    <button class="faq-question">
                        <span>How do I place an order?</span>
                        <span class="toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Simply browse our collection, select your desired shoe and size, add to cart, and proceed to checkout. Follow the prompts to enter your shipping and payment information.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <button class="faq-question">
                        <span>What payment methods do you accept?</span>
                        <span class="toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>We accept all major credit cards (Visa, Mastercard, American Express), PayPal, and Google Pay for your convenience.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <button class="faq-question">
                        <span>Is my payment information secure?</span>
                        <span class="toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Yes, all transactions are encrypted and secure. We use industry-standard SSL encryption to protect your information.</p>
                    </div>
                </div>
            </section>
            
            <section class="faq-card">
                <h2>Shipping & Delivery</h2>
                
                <div class="faq-item">
                    <button class="faq-question">
                        <span>How long does shipping take?</span>
                        <span class="toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Orders within Singapore typically arrive within 2-3 business days. We'll send you tracking information once your order ships.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <button class="faq-question">
                        <span>Do you offer free shipping?</span>
                        <span class="toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Yes! We offer free standard shipping on all orders within Singapore.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <button class="faq-question">
                        <span>Can I track my order?</span>
                        <span class="toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Absolutely! Once your order ships, you'll receive an email with tracking information so you can monitor your delivery.</p>
                    </div>
                </div>
            </section>
            
            <section class="faq-card">
                <h2>Returns & Exchanges</h2>
                
                <div class="faq-item">
                    <button class="faq-question">
                        <span>What is your return policy?</span>
                        <span class="toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>We offer a 30-day return policy on all unworn shoes in original packaging. Simply contact us to initiate a return.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <button class="faq-question">
                        <span>How do I exchange for a different size?</span>
                        <span class="toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Contact our customer service team, and we'll arrange an exchange for you. Make sure the shoes are unworn and in original condition.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <button class="faq-question">
                        <span>When will I receive my refund?</span>
                        <span class="toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Refunds are typically processed within 5-7 business days after we receive your returned item.</p>
                    </div>
                </div>
            </section>
            
            <section class="faq-card">
                <h2>Products & Sizing</h2>
                
                <div class="faq-item">
                    <button class="faq-question">
                        <span>How do I know my size?</span>
                        <span class="toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Each product page includes size guides specific to that brand. We recommend measuring your foot and comparing to the size chart for the best fit.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <button class="faq-question">
                        <span>Are your products authentic?</span>
                        <span class="toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Yes! All our products are 100% authentic and sourced directly from authorized brand distributors.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <button class="faq-question">
                        <span>What if a product is out of stock?</span>
                        <span class="toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>You can sign up for restock notifications on product pages. We'll email you when the item is back in stock.</p>
                    </div>
                </div>
            </section>
        </div>
        
        <div class="faq-contact section-block">
            <h2>Still Have Questions?</h2>
            <p>Can't find the answer you're looking for? Our customer service team is here to help.</p>
            <a href="contact.php" class="btn btn-primary">Contact Us</a>
        </div>
    </div>
</main>

<script>
document.querySelectorAll('.faq-question').forEach(button => {
    button.addEventListener('click', () => {
        const faqItem = button.parentElement;
        const answer = faqItem.querySelector('.faq-answer');
        const toggle = button.querySelector('.toggle');
        
        faqItem.classList.toggle('active');
        
        if (faqItem.classList.contains('active')) {
            answer.style.display = 'block';
            toggle.textContent = '-';
        } else {
            answer.style.display = 'none';
            toggle.textContent = '+';
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>
