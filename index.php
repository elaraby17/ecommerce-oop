<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config.php';
use EcommerceOop\EcommerceOop\Database;

$db = Database::getInstance($config)->getConnection();

require_once __DIR__ . '/views/layout/header.php';
require_once __DIR__ . '/views/layout/nav.php';
$page = $_GET['page'] ?? 'home';

$pageTitle = match ($page) {
    'home' => 'Home',
    'login' => 'Login',
    'register' => 'Register',
    'forget-password' => 'Forget Password',
    'product' => 'Product Details',
    'about' => 'About Us',
    'contact' => 'Contact Us',
    'privacy-policy' => 'Privacy Policy',
    'faq' => 'FAQ',
    '404' => 'Page Not Found',
    'cart' => 'Shopping Cart',
    'tracking' => 'Order Tracking',
    'checkout' => 'Checkout',
    'blog' => 'Blog',
    'blog-details' => 'Blog Details',
    default => 'EcommerceOop',
};

switch ($page) {
    case 'home':
        require_once __DIR__ . '/views/home.php';
        break;
    case 'login':
        require_once __DIR__ . '/views/auth/login.php';
        break;
    case 'register':
        require_once __DIR__ . '/views/auth/register.php';
        break;
    case 'forget-password':
        require_once __DIR__ . '/views/auth/forget-password.php';
        break;
    case 'product':
        require_once __DIR__ . '/views/product/product-details.php';
        break;
    case 'about':
        require_once __DIR__ . '/views/about/about.php';
        break;
    case 'contact':
        require_once __DIR__ . '/views/contact/contact.php';
        break;
    case 'privacy-policy':
        require_once __DIR__ . '/views/privacy-policy/privacy-policy.php';
        break;
    case 'faq':
        require_once __DIR__ . '/views/faq/faq.php';
        break;
    case '404':
        require_once __DIR__ . '/views/error/404.php';
        break;
    case 'cart':
        require_once __DIR__ . '/views/cart/cart.php';
        break;
    case 'tracking':
        require_once __DIR__ . '/views/tracking/tracking.php';
        break;
    case 'checkout':
        require_once __DIR__ . '/views/checkout/checkout.php';
        break;
    case 'blog':
        require_once __DIR__ . '/views/blog/blog.php';
        break;
    case 'blog-details':
        require_once __DIR__ . '/views/blog/blog-details.php';
        break;
    default:
        require_once __DIR__ . '/views/home.php';
        break;
}
require_once __DIR__ . '/views/layout/footer.php';