<?php
include '../includes/header.php'; 


// ✅ Restrict access to admins only
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../public/login.php");
    exit();
}

$messageText = null;
$messageClass = null;

// Handle site settings update
if (isset($_POST['site_name']) && isset($_POST['currency']) && empty($_POST['new_password'])) {
    $site_name = $_POST['site_name'];
    $currency  = $_POST['currency'];

    $stmt = $conn->prepare("UPDATE settings SET site_name=?, currency=?, updated_at=NOW() WHERE id=1");
    $stmt->bind_param("ss", $site_name, $currency);
    if ($stmt->execute()) {
        $messageText = '✅ Site settings updated!';
        $messageClass = 'success';
    } else {
        $messageText = '❌ Could not update site settings.';
        $messageClass = 'error';
    }
}

// Handle password change
if (isset($_POST['new_password']) && !empty($_POST['new_password'])) {
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
    $stmt->bind_param("si", $new_password, $_SESSION['user']['id']);
    if ($stmt->execute()) {
        $messageText = '✅ Admin password changed!';
        $messageClass = 'success';
    } else {
        $messageText = '❌ Could not change admin password.';
        $messageClass = 'error';
    }
}

// Fetch current settings
$settings = $conn->query("SELECT * FROM settings WHERE id=1")->fetch_assoc();
?>




<section class="admin-panel">
    <div class="admin-card">
        <header class="admin-card-header">
            <h2>Admin Settings</h2>
            <p class="text-muted">Manage the store name, currency, and admin password for your shop.</p>
        </header>

        <?php if ($messageText): ?>
            <div class="admin-message <?php echo $messageClass; ?>">
                <?php echo $messageText; ?>
            </div>
        <?php endif; ?>

        <form method="post" class="admin-form">
            <div class="form-row">
                <label>Store Name</label>
                <input type="text" name="site_name" value="<?php echo htmlspecialchars($settings['site_name']); ?>" required>
            </div>
            <div class="form-row">
                <label>Currency Code</label>
                <input type="text" name="currency" value="<?php echo htmlspecialchars($settings['currency']); ?>" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn">Update Settings</button>
            </div>
        </form>

        <hr class="admin-divider">

        <form method="post" class="admin-form">
            <div class="form-row">
                <label>New Admin Password</label>
                <input type="password" name="new_password" placeholder="New Password">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn">Change Password</button>
            </div>
        </form>

        <div class="form-actions" style="justify-content:flex-start;">
            <a class="btn secondary" href="dashboard.php">⬅ Back to Dashboard</a>
        </div>
    </div>
</section>
</body>
</html>
