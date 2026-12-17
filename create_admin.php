
<?php
require_once "db.php";

$username = "admin";
$password = "Admin@12345";

// Check if admin already exists
$check = $conn->prepare(
    "SELECT id FROM users WHERE username = ?"
);
$check->execute([$username]);

if ($check->fetch()) {
    die("Admin account already exists!");
}

// Hash password securely
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Create admin account
$sql = "INSERT INTO users (username, password, role)
        VALUES (?, ?, 'admin')";

$stmt = $conn->prepare($sql);
$stmt->execute([$username, $hashedPassword]);

echo "Admin account created successfully!";
?>
