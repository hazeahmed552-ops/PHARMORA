
<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "pharmacy") {
    header("Location: login.php");
    exit;
}

$stmt = $conn->prepare(
    "SELECT id FROM pharmacies WHERE user_id = ? LIMIT 1"
);
$stmt->execute([$_SESSION["user_id"]]);
$pharmacy = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pharmacy) {
    die("Pharmacy not found.");
}

$medicines = $conn->query(
    "SELECT id, name, strength, dosage_form
     FROM medicines
     ORDER BY name"
)->fetchAll(PDO::FETCH_ASSOC);

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $medicine_id = filter_input(INPUT_POST, "medicine_id", FILTER_VALIDATE_INT);
    $price = filter_input(INPUT_POST, "price", FILTER_VALIDATE_FLOAT);
    $quantity = filter_input(INPUT_POST, "quantity", FILTER_VALIDATE_INT);

    if (!$medicine_id || $price === false || $price === null ||
        $price < 0 || $quantity === false || $quantity === null ||
        $quantity < 0) {
        $message = "Please enter valid medicine, price and quantity.";
    } else {
        $check = $conn->prepare(
            "SELECT id FROM medicines WHERE id = ?"
        );
        $check->execute([$medicine_id]);

        if (!$check->fetch()) {
            $message = "Medicine not found.";
        } else {
            $insert = $conn->prepare(
                "INSERT INTO pharmacy_inventory
                 (pharmacy_id, medicine_id, price, quantity)
                 VALUES (?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE
                 price = VALUES(price),
                 quantity = VALUES(quantity)"
            );

            $insert->execute([
                $pharmacy["id"],
                $medicine_id,
                $price,
                $quantity
            ]);

            header("Location: dashboard.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Medicine | PHARMORA</title>
    <link rel="stylesheet" href="add_medicine.css">
</head>
<body>

<div class="form-container">
    <h1>Add Medicine</h1>
    <p>Add a medicine to your pharmacy inventory.</p>

    <?php if ($message): ?>
        <p class="error"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Choose Medicine</label>
        <select name="medicine_id" required>
            <option value="">Select a medicine</option>
            <?php foreach ($medicines as $medicine): ?>
                <option value="<?= $medicine["id"] ?>">
                    <?= htmlspecialchars($medicine["name"]) ?>
                    <?= htmlspecialchars($medicine["strength"] ?? "") ?>
                    <?= htmlspecialchars($medicine["dosage_form"] ?? "") ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Price (EGP)</label>
        <input type="number" name="price" min="0" step="0.01" required>

        <label>Quantity</label>
        <input type="number" name="quantity" min="0" step="1" required>

        <button type="submit">Save Medicine</button>
    </form>

    <a href="dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>
