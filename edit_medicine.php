
<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "pharmacy") {
    header("Location: login.php");
    exit;
}

// Get the logged-in pharmacy
$stmt = $conn->prepare(
    "SELECT id FROM pharmacies WHERE user_id = ? LIMIT 1"
);
$stmt->execute([$_SESSION["user_id"]]);
$pharmacy = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pharmacy) {
    die("Pharmacy not found.");
}

$inventory_id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$inventory_id) {
    die("Invalid medicine ID.");
}

// Make sure this medicine belongs to this pharmacy
$stmt = $conn->prepare(
    "SELECT pi.id, pi.price, pi.quantity, m.name
     FROM pharmacy_inventory pi
     JOIN medicines m ON m.id = pi.medicine_id
     WHERE pi.id = ? AND pi.pharmacy_id = ?"
);
$stmt->execute([$inventory_id, $pharmacy["id"]]);
$medicine = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$medicine) {
    die("Medicine not found in your inventory.");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $price = filter_input(INPUT_POST, "price", FILTER_VALIDATE_FLOAT);
    $quantity = filter_input(INPUT_POST, "quantity", FILTER_VALIDATE_INT);

    if ($price === false || $price === null || $price < 0 ||
        $quantity === false || $quantity === null || $quantity < 0) {
        $error = "Please enter a valid price and quantity.";
    } else {
        $update = $conn->prepare(
            "UPDATE pharmacy_inventory
             SET price = ?, quantity = ?
             WHERE id = ? AND pharmacy_id = ?"
        );

        $update->execute([
            $price,
            $quantity,
            $inventory_id,
            $pharmacy["id"]
        ]);

        header("Location: dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Medicine | PHARMORA</title>
    <link rel="stylesheet" href="add_medicine.css">
</head>
<body>

<div class="form-container">

    <h1>Edit Medicine</h1>

    <p>
        Medicine:
        <?= htmlspecialchars($medicine["name"]) ?>
    </p>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Price (EGP)</label>
        <input
            type="number"
            name="price"
            min="0"
            step="0.01"
            value="<?= htmlspecialchars((string)$medicine["price"]) ?>"
            required
        >

        <label>Quantity</label>
        <input
            type="number"
            name="quantity"
            min="0"
            step="1"
            value="<?= htmlspecialchars((string)$medicine["quantity"]) ?>"
            required
        >

        <button type="submit">Update Medicine</button>

    </form>

    <a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>
