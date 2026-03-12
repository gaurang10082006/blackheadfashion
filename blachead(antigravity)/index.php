<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Simple Router
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Handle common actions before routing
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    // Handle logout
    if ($action == 'logout') {
        session_unset();
        session_destroy();
        header("Location: index.php");
        exit;
    }
}

// Map page names to file paths
$pages = [
    'home'             => 'pages/home.php',
    'products'         => 'pages/products.php',
    'product'          => 'pages/product_detail.php',
    'cart'             => 'pages/cart.php',
    'checkout'         => 'pages/checkout.php',
    'order_success'    => 'pages/order_success.php',
    'login'            => 'pages/login.php',
    'register'         => 'pages/register.php',
    'account'          => 'pages/account.php',
    'wishlist'         => 'pages/wishlist.php',
    'order_history'    => 'pages/order_history.php',
    'order_detail'     => 'pages/order_detail.php',
    'contact'          => 'pages/contact.php',
    'about'            => 'pages/about.php',
    'privacy'          => 'pages/privacy.php',
    'terms'            => 'pages/terms.php',
    'shipping'         => 'pages/shipping.php',
    'size-guide'       => 'pages/size_guide.php',
    'faqs'             => 'pages/faqs.php',
    'careers'          => 'pages/careers.php',
    'profile'          => 'pages/profile.php',
    'address_book'     => 'pages/address_book.php',
    'payment'          => 'pages/payment.php',
    'phone_login'      => 'pages/phone_login.php',
    'verify_otp'       => 'pages/verify_otp.php',
    'social_auth'      => 'includes/social_auth_handler.php',
];

// Check if page exists
if (array_key_exists($page, $pages)) {
    $page_file = $pages[$page];
} else {
    $page_file = 'pages/404.php';
}

// Start Output Buffering for layout support
ob_start();
include $page_file;
$content = ob_get_clean();

// Basic Layout wrapper
include 'includes/header.php';
echo $content;
include 'includes/footer.php';
?>
