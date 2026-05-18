<?php
function isLoggedIn() {
    return isset($_SESSION['user']);
}
function isAdmin() {
    return isLoggedIn() && $_SESSION['user']['role'] === 'admin';
}
function isClient() {
    return isLoggedIn() && $_SESSION['user']['role'] === 'client';
}
function requireLogin($redirect = "login.php") {
    if (!isLoggedIn()) {
        $requested = isset($_SERVER['REQUEST_URI']) ? preg_replace('/[\r\n]/', '', $_SERVER['REQUEST_URI']) : '';
        $loginUrl = $redirect;
        if ($requested !== '') {
            $loginUrl .= '?redirect=' . urlencode($requested);
        }
        header("Location: $loginUrl");
        exit();
    }
}
function requireAdmin($redirect = "../public/login.php") {
    if (!isAdmin()) {
        $requested = isset($_SERVER['REQUEST_URI']) ? preg_replace('/[\r\n]/', '', $_SERVER['REQUEST_URI']) : '';
        $loginUrl = $redirect;
        if ($requested !== '') {
            $loginUrl .= '?redirect=' . urlencode($requested);
        }
        header("Location: $loginUrl");
        exit();
    }
}
function formatCurrency($amount, $currency = "PHP") {
    return $currency . " " . number_format($amount, 2);
}
function normalizeCartItems(array $cart): array {
    $normalized = [];
    foreach ($cart as $item) {
        $productId = intval($item['id']);
        $quantity  = max(0, intval($item['quantity']));
        if ($quantity <= 0) {
            continue;
        }
        if (isset($normalized[$productId])) {
            $normalized[$productId]['quantity'] += $quantity;
        } else {
            $normalized[$productId] = [
                'id'       => $productId,
                'name'     => $item['name'],
                'price'    => $item['price'],
                'quantity' => $quantity,
            ];
        }
    }
    return array_values($normalized);
}
function addToCart(array &$cart, array $product, int $quantity): void {
    $quantity = max(1, $quantity);
    $productId = intval($product['id']);
    foreach ($cart as &$item) {
        if (intval($item['id']) === $productId) {
            $item['quantity'] += $quantity;
            return;
        }
    }
    unset($item);
    $cart[] = [
        'id'       => $productId,
        'name'     => $product['name'],
        'price'    => $product['price'],
        'quantity' => $quantity,
    ];
}
function removeFromCart(array &$cart, int $productId): void {
    foreach ($cart as $index => $item) {
        if (intval($item['id']) === $productId) {
            unset($cart[$index]);
        }
    }
    $cart = array_values($cart);
}

function updateCartItem(array &$cart, int $productId, int $quantity): void {
    if ($quantity <= 0) {
        removeFromCart($cart, $productId);
        return;
    }

    foreach ($cart as &$item) {
        if (intval($item['id']) === $productId) {
            $item['quantity'] = max(1, $quantity);
            return;
        }
    }
    unset($item);
}
?>
