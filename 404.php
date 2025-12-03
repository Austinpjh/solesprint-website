<?php
require_once 'php/db_connect.php';
require_once 'php/functions.php';

$pageTitle = '404 - Page Not Found | SoleSprint';
http_response_code(404);
?>

<?php include 'includes/header.php'; ?>

<main class="error-page">
    <div class="container">
        <div class="error-content">
            <h1>404</h1>
            <h2>Page Not Found</h2>
            <p>Sorry, we couldn't find the page you're looking for.</p>
            <div class="error-actions">
                <a href="index.php" class="btn btn-primary">Go Home</a>
                <a href="men.php" class="btn btn-secondary">Shop Men's</a>
                <a href="women.php" class="btn btn-secondary">Shop Women's</a>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
