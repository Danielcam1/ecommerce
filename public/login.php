<?php include '../includes/header.php'; ?>
<div class="auth-container">
    <h2>🔑 Login</h2>
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT * FROM users WHERE username=? OR email=? LIMIT 1");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            $requested = isset($_GET['redirect']) ? $_GET['redirect'] : '';
            $requested = str_replace(["\0", "\r", "\n"], '', $requested);
            $redirect = '';

            if (!empty($requested)) {
                // Only allow internal redirects.
                if (strpos($requested, '/') === 0 || strpos($requested, '../') === 0 || strpos($requested, 'admin/') === 0 || strpos($requested, 'public/') === 0) {
                    $redirect = $requested;
                }
            }

            if (empty($redirect)) {
                if ($user['role'] === 'admin') {
                    $redirect = '../admin/dashboard.php';
                } else {
                    $redirect = 'index.php';
                }
            }

            header("Location: " . $redirect);
            exit();
        } else {
            echo '<div class="error-message">❌ Invalid credentials</div>';
        }
    }
    ?>
    <form method="post" action="./login.php<?php echo isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : ''; ?>">
        <label>Username or Email</label>
        <input type="text" name="username" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Login</button>
    </form>
    <a class="switch-link" href="register.php">📝 Don’t have an account? Register</a>
</div>
<?php include '../includes/footer.php'; ?>
