<?php

include '../includes/header.php';

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
} else {
    $_SESSION['cart'] = normalizeCartItems($_SESSION['cart']);
}

// Handle Add to Cart
if (isset($_POST['product_id'])) {
    if (!isLoggedIn()) {
        $redirect = urlencode('index.php');
        header("Location: login.php?redirect={$redirect}");
        exit();
    }

    $product_id = intval($_POST['product_id']);
    $quantity   = max(1, intval($_POST['quantity'] ?? 1));

    $stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if ($product) {
        addToCart($_SESSION['cart'], $product, $quantity);
        $_SESSION['cart'] = normalizeCartItems($_SESSION['cart']);
        echo "<p>✅ Added {$product['name']} to cart!</p>";
    }
}

$result = $conn->query("SELECT * FROM products");
?>

<div class="container">
    <h1>Product Catalog</h1>

    <div class="product-grid">
    <?php while ($row = $result->fetch_assoc()) { ?>
        <div class="product-card">
            <?php if (!empty($row['image'])): ?>
                <img src="../public/images/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
            <?php endif; ?>
            <div class="product-card-content">
                <h2><?php echo htmlspecialchars($row['name']); ?></h2>
                <p><?php echo htmlspecialchars($row['description']); ?></p>

                <div class="product-meta">
                    <strong><?php echo formatCurrency($row['price']); ?></strong>
                    <form method="post" style="display:flex;gap:8px;align-items:center;margin:0;">
                        <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                        <input class="quantity-input" type="number" name="quantity" value="1" min="1" max="<?php echo $row['stock']; ?>">
                        <button class="btn" type="submit">Add</button>
                    </form>
                </div>
            </div>
        </div>
    <?php } ?>
    </div>
</div>

<hr>
<?php if (isClient()): ?>
    <a class="btn compact" href="cart.php">🛒 Cart</a>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
