<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'SoleSprint - High-End Running Shoes'; ?></title>
    <meta name="description" content="<?php echo $pageDescription ?? 'Premium running shoes from top brands like ASICS, Saucony, HOKA, New Balance, and On Running.'; ?>">
    <link rel="stylesheet" href="css/style.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: '#111827',
                        accent: '#0ea5e9',
                        muted: '#6b7280'
                    },
                    boxShadow: {
                        elevation: '0 25px 60px rgba(0,0,0,0.07)'
                    }
                }
            }
        };
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
    <script src="https://unpkg.com/htm@3.1.1/dist/htm.umd.js"></script>
</head>
<body>
    <header class="site-header transition-colors duration-300">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="index.php" aria-label="SoleSprint home">
                        <img src="images/Logo/logo.svg" alt="SoleSprint logo">
                        <span class="sr-only">SoleSprint</span>
                    </a>
                </div>
                
                <div class="search-bar">
                    <select class="search-category">
                        <option>All</option>
                        <option>Men</option>
                        <option>Women</option>
                    </select>
                    <input type="text" placeholder="HOKA Mach X 2" class="search-input">
                    <button class="search-btn">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M9 17A8 8 0 1 0 9 1a8 8 0 0 0 0 16zM19 19l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>
                
                <div class="header-actions">
                    <button id="themeToggle" class="icon-btn theme-toggle" type="button" aria-label="Toggle color mode">
                        <span id="themeToggleIcon">🌙</span>
                    </button>
                    <a href="#" class="icon-btn">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </a>
                    <a href="cart.php" class="icon-btn cart-btn">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M9 2L7 6M17 2l2 4M3 6h18M19 6l-1.5 12a2 2 0 0 1-2 1.8H8.5a2 2 0 0 1-2-1.8L5 6" stroke="currentColor" stroke-width="2"/>
                        </svg>
                        <?php if (getCartCount() > 0): ?>
                            <span class="cart-count"><?php echo getCartCount(); ?></span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
            
            <nav class="main-nav">
                <ul>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="men.php">Men</a></li>
                    <li><a href="women.php">Women</a></li>
                    <li><a href="brands.php">Brands</a></li>
                    <li><a href="faq.php">FAQ</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>
