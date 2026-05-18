<?php
include '../includes/header.php'; 

// ✅ Restrict access to logged-in clients
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'client') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];

// Fetch orders for this user
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>
<section class="admin-panel">
    <div class="admin-card">
        <header class="admin-card-header">
            <h2>My Orders</h2>
            <p class="text-muted">Track your firearm orders and view order details.</p>
        </header>

        <?php if ($orders->num_rows > 0) { ?>
            <div class="admin-table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Items</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $orders->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $order['id']; ?></td>
                            <td><?php echo formatCurrency($order['total']); ?></td>
                            <td><?php echo ucfirst($order['status']); ?></td>
                            <td><?php echo htmlspecialchars($order['created_at']); ?></td>
                            <td>
                                <?php
                                $stmt_items = $conn->prepare("SELECT oi.product_id, oi.quantity, oi.price, p.name
                                                              FROM order_items oi
                                                              JOIN products p ON oi.product_id = p.id
                                                              WHERE oi.order_id=?");
                                $stmt_items->bind_param("i", $order['id']);
                                $stmt_items->execute();
                                $items = $stmt_items->get_result();

                                $groupedItems = [];
                                while ($item = $items->fetch_assoc()) {
                                    $productId = intval($item['product_id']);
                                    if (isset($groupedItems[$productId])) {
                                        $groupedItems[$productId]['quantity'] += intval($item['quantity']);
                                    } else {
                                        $groupedItems[$productId] = [
                                            'name'     => $item['name'],
                                            'price'    => $item['price'],
                                            'quantity' => intval($item['quantity']),
                                        ];
                                    }
                                }

                                foreach ($groupedItems as $item) {
                                    echo htmlspecialchars($item['name']) . " (" . intval($item['quantity']) . " × " . formatCurrency($item['price']) . ")<br>";
                                }
                                ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } else { ?>
            <div class="admin-message error">
                No orders found.
            </div>
        <?php } ?>

        <div class="form-actions" style="justify-content:flex-start; padding: 0 32px 32px;">
            <a class="btn secondary" href="../public/index.php">⬅ Back to Products</a>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>