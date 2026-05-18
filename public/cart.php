<?php
include '../includes/header.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
} else {
    $_SESSION['cart'] = normalizeCartItems($_SESSION['cart']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_product_id'])) {
        $updateId = intval($_POST['update_product_id']);
        $quantity = max(1, intval($_POST['quantity'] ?? 1));
        updateCartItem($_SESSION['cart'], $updateId, $quantity);
        echo '<p>✅ Item quantity updated.</p>';
    }
    if (isset($_POST['remove_product_id'])) {
        $removeId = intval($_POST['remove_product_id']);
        removeFromCart($_SESSION['cart'], $removeId);
        echo '<p>✅ Item removed from your cart.</p>';
    }
}
?>
<section class="admin-panel">
    <div class="admin-card">
        <header class="admin-card-header">
            <h2>Shopping Cart</h2>
            <p class="text-muted">Review your selected firearm items before checkout.</p>
        </header>

        <?php if (!empty($_SESSION['cart'])): ?>
            <div class="admin-table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total = 0;
                        foreach ($_SESSION['cart'] as $item):
                            $subtotal = $item['price'] * $item['quantity'];
                            $total += $subtotal;
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo formatCurrency($item['price']); ?></td>
                            <td>
                                <form method="post" style="display:flex;gap:8px;align-items:center;margin:0;">
                                    <input type="hidden" name="update_product_id" value="<?php echo intval($item['id']); ?>">
                                    <input class="quantity-input" type="number" name="quantity" value="<?php echo intval($item['quantity']); ?>" min="1" max="999">
                                    <button type="submit" class="btn compact">Update</button>
                                </form>
                            </td>
                            <td><?php echo formatCurrency($subtotal); ?></td>
                            <td>
                                <form method="post" style="margin:0;">
                                    <input type="hidden" name="remove_product_id" value="<?php echo intval($item['id']); ?>">
                                    <button type="submit" class="btn secondary">Remove</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="admin-card-footer" style="justify-content: space-between; align-items: center;">
                <div class="order-summary">
                    <strong>Total:</strong>
                    <span><?php echo formatCurrency($total); ?></span>
                </div>
                <div class="form-actions" style="margin:0;">
                    <a class="btn secondary" href="index.php">Continue Shopping</a>
                    <a class="btn" href="checkout.php">Proceed to Checkout</a>
                </div>
            </div>
        <?php else: ?>
            <div class="admin-message error">
                Your cart is empty. Add some precision gear first.
            </div>
            <div class="form-actions" style="justify-content:flex-start; padding: 0 32px 32px;">
                <a class="btn secondary" href="index.php">Back to Products</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>