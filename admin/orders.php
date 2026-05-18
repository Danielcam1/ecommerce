<?php
include '../includes/header.php'; 


// ✅ Restrict access to admins only
requireAdmin();

$messageText = null;
$messageClass = null;

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $order_id = intval($_POST['order_id']);
    $status   = $_POST['status'];

    $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $order_id);

    if ($stmt->execute()) {
        $messageText = '✅ Order updated successfully!';
        $messageClass = 'success';
    } else {
        $messageText = '❌ Error updating order: ' . htmlspecialchars($stmt->error);
        $messageClass = 'error';
    }
}

// Fetch all orders
$result = $conn->query("
    SELECT o.id, u.username, o.total, o.status, o.created_at
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
");
?>
<section class="admin-panel">
    <div class="admin-card">
        <header class="admin-card-header">
            <h2>Manage Orders</h2>
            <p class="text-muted">Review and update order statuses for customer firearm purchases.</p>
        </header>
        <?php if ($messageText): ?>
            <div class="admin-message <?php echo $messageClass; ?>">
                <?php echo $messageText; ?>
            </div>
        <?php endif; ?>
        <div class="admin-table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
        <?php while ($order = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $order['id']; ?></td>
            <td><?php echo htmlspecialchars($order['username']); ?></td>
            <td><?php echo formatCurrency($order['total']); ?></td>
            <td><?php echo ucfirst($order['status']); ?></td>
            <td><?php echo $order['created_at']; ?></td>
            <td>
                <form method="post" action="orders.php" style="display:inline;">
                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                    <select name="status">
                        <option value="pending"   <?php if ($order['status']=='pending') echo 'selected'; ?>>Pending</option>
                        <option value="paid"      <?php if ($order['status']=='paid') echo 'selected'; ?>>Paid</option>
                        <option value="shipped"   <?php if ($order['status']=='shipped') echo 'selected'; ?>>Shipped</option>
                        <option value="completed" <?php if ($order['status']=='completed') echo 'selected'; ?>>Completed</option>
                        <option value="cancelled" <?php if ($order['status']=='cancelled') echo 'selected'; ?>>Cancelled</option>
                    </select>
                    <button type="submit">Update</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php include '../includes/footer.php'; ?>
