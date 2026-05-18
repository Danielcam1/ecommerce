<?php
// Example usage: run this script once to generate a password hash

// Choose your password
$password = "client123";

// Generate a secure hash using bcrypt
$hash = password_hash($password, PASSWORD_DEFAULT);

// Display results
echo "Plain password: " . $password . "<br>";
echo "Hashed password: " . $hash . "<br>";
?>
