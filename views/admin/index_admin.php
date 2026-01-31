<?php
require_once __DIR__ . '/views/layout/header.php';
require_once __DIR__ . '/views/layout/asside.php';

$pageAdmin = $_GET['page'] ?? 'dashboard';
switch ($pageAdmin) {
    case 'dashboard':
        require_once __DIR__ . '/views/dashboard.php';
        break;
    case 'users':
        require_once __DIR__ . '/views/admin/users.php';
        break;
    case 'products':
        require_once __DIR__ . '/views/admin/products.php';
        break;
    case 'orders':
        require_once __DIR__ . '/views/admin/orders.php';
        break;
    case 'categories':
        require_once __DIR__ . '/views/admin/categories.php';
        break;
    case 'settings':
        require_once __DIR__ . '/views/admin/settings.php';
        break;
    default:
        require_once __DIR__ . '/views/error/404.php';
        break;
}

require_once __DIR__ . '/views/layout/footer.php';
?>