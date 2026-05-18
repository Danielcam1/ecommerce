<?php
include '../includes/header.php'; 

if (isset($_SESSION['user']) && isset($_SESSION['cart'])) {
    $_SESSION['cart'] = normalizeCartItems($_SESSION['cart']);
    $user_id = $_SESSION['user']['id'];
    $cart    = $_SESSION['cart'];

    // Calculate total
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    // Insert order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total, status) VALUES (?, ?, 'pending')");
    $stmt->bind_param("id", $user_id, $total);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // Insert order items
    foreach ($cart as $item) {
        $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt_item->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
        $stmt_item->execute();
    }

    echo "✅ Order placed successfully!";
    unset($_SESSION['cart']); // clear cart
} else {
    echo "❌ No user logged in or cart is empty.";
}
?>
<?php include '../includes/footer.php'; ?>