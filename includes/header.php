<?php

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}
require_once "../includes/functions.php";
require_once '../config/db.php';


// Fetch site settings
$settings = $conn->query("SELECT * FROM settings LIMIT 1")->fetch_assoc();
$settings['site_name'] = 'Precision Point';
$settings['tagline'] = 'Precision. Safety. Trust.';
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $settings['site_name']; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/script.js" defer></script>
</head>
<body>
    <header class="site-banner">
        <div class="container site-brand">
            <img class="brand-logo" src="../assets/images/logo.png" alt="<?php echo htmlspecialchars($settings['site_name']); ?>" onerror="this.onerror=null; this.src='../assets/images/logo.svg';">
            <div>
                <h1><?php echo htmlspecialchars($settings['site_name']); ?></h1>
                <p class="text-muted"><?php echo htmlspecialchars($settings['tagline']); ?></p>
            </div>
        </div>
    </header>

    <nav>
        <div class="container nav-inner">
            <div class="nav-left">
                <?php if (isLoggedIn() && isAdmin()): ?>
                    <a href="../admin/dashboard.php">Dashboard</a>
                    <a href="../admin/products.php">Products</a>
                    <a href="../admin/orders.php">Orders</a>
                    <a href="../admin/settings.php">Settings</a>
                <?php else: ?>
                    <a href="../public/index.php">Home</a>
                    <?php if (isLoggedIn() && isClient()): ?>
                        <a href="../public/cart.php">Cart</a>
                        <a href="../public/orders.php">My Orders</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            <div class="nav-right">
                <?php if (isLoggedIn()): ?>
                    <a href="../public/logout.php">Logout</a>
                <?php else: ?>
                    <a href="../public/login.php">Login</a>
                    <a href="../public/register.php">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
