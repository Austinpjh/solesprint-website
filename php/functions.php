<?php
/**
 * Helper functions for SoleSprint
 */

// Format price in SGD
function formatPrice($price) {
    return '$' . number_format($price, 2) . ' SGD';
}

// Sanitize input
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Validate email
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Basic phone validation (numbers, spaces, dashes, optional leading plus)
function isValidPhone($phone) {
    $normalized = preg_replace('/[\s-]/', '', $phone);
    return (bool)preg_match('/^\+?[0-9]{8,15}$/', $normalized);
}

// Human readable status label
function formatStatusLabel($status) {
    $status = strtolower(str_replace('_', ' ', $status));
    return ucwords($status);
}

// Generate unique order number
function generateOrderNumber() {
    return 'W' . date('Y') . rand(10000, 99999);
}

// Helpers for local product imagery
function normalizeProductImageKey($value) {
    $value = strtolower($value);
    $value = preg_replace('/[^a-z0-9]+/', '', $value);
    return $value;
}

function getProductImageLibrary() {
    static $library = null;
    if ($library !== null) {
        return $library;
    }
    $library = [];
    $projectRoot = dirname(__DIR__);
    $baseDir = realpath($projectRoot . '/images/Product Images');
    if (!$baseDir) {
        return $library;
    }
    $directories = glob($baseDir . '/*', GLOB_ONLYDIR);
    if (!$directories) {
        return $library;
    }
    foreach ($directories as $dir) {
        $files = glob($dir . '/*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE);
        if (empty($files)) {
            continue;
        }
        sort($files, SORT_NATURAL);
        $relativeFiles = array_map(function ($file) use ($projectRoot) {
            $relative = str_replace($projectRoot . DIRECTORY_SEPARATOR, '', $file);
            return str_replace(DIRECTORY_SEPARATOR, '/', $relative);
        }, $files);
        $baseName = basename($dir);
        $primaryName = trim(preg_split('/[-–]/', $baseName)[0]);
        $library[] = [
            'name' => $baseName,
            'primary_key' => normalizeProductImageKey($primaryName ?: $baseName),
            'full_key' => normalizeProductImageKey($baseName),
            'images' => $relativeFiles
        ];
    }
    return $library;
}

function getProductImages($productName) {
    $candidates = [$productName];
    $parts = preg_split('/[-–]/', $productName);
    if (count($parts) > 1) {
        $candidates[] = trim($parts[0]);
    }
    if (stripos($productName, 'Women') !== false) {
        $candidates[] = str_ireplace('Women', 'Men', $productName);
    }
    if (stripos($productName, 'Unisex') !== false) {
        $candidates[] = str_ireplace('Unisex', 'Men', $productName);
    }
    $expanded = [];
    foreach ($candidates as $candidate) {
        $expanded[] = $candidate;
        $candidateParts = preg_split('/[-–]/', $candidate);
        if (count($candidateParts) > 1) {
            $expanded[] = trim($candidateParts[0]);
        }
    }
    $candidates = array_values(array_unique(array_filter($expanded)));

    $library = getProductImageLibrary();
    foreach ($candidates as $candidate) {
        $key = normalizeProductImageKey($candidate);
        foreach ($library as $entry) {
            if ($key === $entry['primary_key'] || $key === $entry['full_key']) {
                return $entry['images'];
            }
        }
        foreach ($library as $entry) {
            if (stripos($entry['name'], $candidate) === 0) {
                return $entry['images'];
            }
        }
    }
    return [];
}

function getPrimaryProductImage($productName, $fallback = '') {
    $images = getProductImages($productName);
    if (!empty($images)) {
        return $images[0];
    }
    return $fallback;
}

// Get cart total
function getCartTotal() {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return 0;
    }
    
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

// Get cart count
function getCartCount() {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return 0;
    }
    
    $count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

// Send email (basic implementation)
function sendEmail($to, $subject, $message) {
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= 'From: SoleSprint <noreply@solesprint.com>' . "\r\n";
    
    return mail($to, $subject, $message, $headers);
}
?>
