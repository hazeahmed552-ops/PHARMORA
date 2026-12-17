
<?php
session_start();

require_once "db.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare(
        "SELECT id, username, password, role
         FROM users
         WHERE username = :username
         LIMIT 1"
    );

    $stmt->execute(["username" => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && $user["role"] === "pharmacy") {

        // Support the temporary test account's old plain password.
        $validPassword = password_verify($password, $user["password"]);

        if (!$validPassword && hash_equals($user["password"], $password)) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);

            $update = $conn->prepare(
                "UPDATE users SET password = :password WHERE id = :id"
            );

            $update->execute([
                "password" => $newHash,
                "id" => $user["id"]
            ]);

            $validPassword = true;
        }

        if ($validPassword) {
            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"] = $user["role"];

            header("Location: dashboard.php");
exit;
        } else {
            $error = "Incorrect username or password.";
        }

    } else {
        $error = "Incorrect username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy Login | PHARMORA</title>
    <link rel="stylesheet" href="login.css">
</head>

<body>

<div class="login-container">

    <h1>PHARMORA</h1>
    <p class="subtitle">Pharmacy Management Login</p>

    <?php if ($error): ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p class="success">
            <?= htmlspecialchars($success) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="">

        <label>Username</label>
        <input
            type="text"
            name="username"
            placeholder="Enter your username"
            required
        >

        <label>Password</label>
        <input
            type="password"
            name="password"
            placeholder="Enter your password"
            required
        >

        <button type="submit">Login</button>

    </form>

    <a href="index.php" class="back-link">Back to Home</a>

</div>

</body>
</html>
