<?php
 include '../includes/header.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = 'client';

    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $email, $password, $role);

   try {
        if ($stmt->execute()) {
            echo '<div class="success-message">✅ Registration successful! You can now log in.</div>';
        } else {
            // Handle duplicate entry error
            if ($conn->errno == 1062) { 
                // 1062 = MySQL duplicate entry error code
                if (strpos($conn->error, 'username') !== false) {
                    echo '<div class="error-message">⚠️ Username already taken. Please choose another.</div>';
                } elseif (strpos($conn->error, 'email') !== false) {
                    echo '<div class="error-message">⚠️ Email already registered. Try logging in instead.</div>';
                } else {
                    echo '<div class="error-message">⚠️ Duplicate entry detected. Please try again.</div>';
                }
            } else {
                echo '<div class="error-message">❌ Something went wrong. Please try again later.</div>';
            }
        }
    } catch (Exception $e) {
        echo '<div class="error-message">❌ Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
}
?>
<div class="auth-container">
     <h2>Register</h2>
<form method="post">
   <label>Username</label>
  <input type="text" name="username" placeholder="Username" required>
  <label>Email</label>
  <input type="email" name="email" placeholder="Email" required>
  <label>Password</label>
  <input type="password" name="password" placeholder="Password" required>
  <button type="submit">Register</button>
</form>
</div>

<?php include '../includes/footer.php'; ?>