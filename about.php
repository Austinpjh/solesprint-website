<?php
require_once 'php/db_connect.php';
require_once 'php/functions.php';

$pageTitle = 'About Us - SoleSprint';
$pageDescription = 'Learn about SoleSprint, Singapore\'s premier destination for high-end running shoes.';
?>

<?php include 'includes/header.php'; ?>

<main class="about-page">
    <div class="container">
        <section class="about-hero-visual section-block">
            <img src="images/Banners/running-hero-banner.png" alt="SoleSprint runners lacing up">
            <div class="about-hero-overlay">
                <p class="eyebrow">Singapore · Run Club</p>
                <h1>About SoleSprint</h1>
                <p>Singapore's premier destination for high-end running shoes.</p>
            </div>
        </section>
        
        <section class="about-content section-block">
            <div class="content-section">
                <h2>Our Story</h2>
                <p>At Sole Sprint Singapore, we're all about helping you find the perfect running shoes for your performance. Whether you're training for a marathon or hitting the pavement for the first time, we've got every runner and stride that has ever run the track covered.</p>
                <p>Founded with a passion for running and a commitment to excellence, we curate only the finest running shoes from the world's leading brands including ASICS, Saucony, HOKA, New Balance, and On Running.</p>
            </div>
            
            <div class="content-section">
                <h2>Our Mission</h2>
                <p>To empower runners of all levels by providing access to premium footwear that enhances performance, comfort, and the joy of running. We believe that the right pair of shoes can transform your running experience.</p>
            </div>
            
            <div class="content-section">
                <h2>Why Choose Us</h2>
                <ul class="features-list">
                    <li><strong>Curated Selection:</strong> Only the best running shoes from top brands</li>
                    <li><strong>Expert Advice:</strong> Our team knows running shoes inside and out</li>
                    <li><strong>Authentic Products:</strong> 100% genuine products directly from brands</li>
                    <li><strong>Fast Shipping:</strong> Quick delivery across Singapore</li>
                    <li><strong>Easy Returns:</strong> 30-day return policy for unworn shoes</li>
                </ul>
            </div>
            
            <div class="content-section">
                <h2>Our Brands</h2>
                <div class="brand-showcase">
                    <div class="brand-item">
                        <h3>ASICS</h3>
                        <p>Japanese innovation meets running excellence</p>
                    </div>
                    <div class="brand-item">
                        <h3>Saucony</h3>
                        <p>American heritage, runner-focused design</p>
                    </div>
                    <div class="brand-item">
                        <h3>HOKA</h3>
                        <p>Maximalist cushioning for ultimate comfort</p>
                    </div>
                    <div class="brand-item">
                        <h3>New Balance</h3>
                        <p>Performance and style in perfect harmony</p>
                    </div>
                    <div class="brand-item">
                        <h3>On Running</h3>
                        <p>Swiss engineering, revolutionary ride</p>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="cta-section section-block">
            <h2>Ready to Find Your Perfect Stride?</h2>
            <div class="cta-buttons">
                <a href="men.php" class="btn btn-primary">Shop Men's Shoes</a>
                <a href="women.php" class="btn btn-primary">Shop Women's Shoes</a>
                <a href="contact.php" class="btn btn-secondary">Contact Us</a>
            </div>
        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
