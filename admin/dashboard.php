<?php
include '../includes/header.php'; 

// ✅ Restrict access to admins only
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../public/login.php");
    exit();
}

// Fetch stats
$total_users    = $conn->query("SELECT COUNT(*) AS count FROM users")->fetch_assoc()['count'];
$total_orders   = $conn->query("SELECT COUNT(*) AS count FROM orders")->fetch_assoc()['count'];
$pending_orders = $conn->query("SELECT COUNT(*) AS count FROM orders WHERE status='pending'")->fetch_assoc()['count'];
?>
<section class="admin-panel">
    <div class="admin-card">
        <header class="admin-card-header">
            <h2>Admin Dashboard</h2>
            <p class="text-muted">Quick overview of store activity and pending firearm orders.</p>
        </header>
        <div class="admin-grid">
            <div class="admin-stat-card">
                <h3>👤 Users</h3>
                <p><?php echo $total_users; ?></p>
            </div>
            <div class="admin-stat-card">
                <h3>🛒 Orders</h3>
                <p><?php echo $total_orders; ?></p>
            </div>
            <div class="admin-stat-card">
                <h3>⏳ Pending Orders</h3>
                <p><?php echo $pending_orders; ?></p>
            </div>
        </div>
    </div>
</section>
<?php include '../includes/footer.php'; ?>
