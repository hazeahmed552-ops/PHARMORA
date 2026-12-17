
<?php
session_start();

require_once "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "pharmacy") {
    header("Location: login.php");
    exit;
}

$stmt = $conn->prepare(
    "SELECT id, name, address, phone
     FROM pharmacies
     WHERE user_id = :user_id
     LIMIT 1"
);

$stmt->execute(["user_id" => $_SESSION["user_id"]]);
$pharmacy = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pharmacy) {
    die("Pharmacy account not found.");
}

$inventoryStmt = $conn->prepare(
"SELECT
    pharmacy_inventory.id AS inventory_id,
    medicines.id AS medicine_id,
        medicines.name,
        medicines.strength,
        medicines.dosage_form,
        pharmacy_inventory.price,
        pharmacy_inventory.quantity
     FROM pharmacy_inventory
     JOIN medicines ON medicines.id = pharmacy_inventory.medicine_id
     WHERE pharmacy_inventory.pharmacy_id = :pharmacy_id
     ORDER BY medicines.name"
);

$inventoryStmt->execute(["pharmacy_id" => $pharmacy["id"]]);
$medicines = $inventoryStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy Dashboard | PHARMORA</title>

<a href="logout.php" class="logout-btn">Logout</a>

    <link rel="stylesheet" href="dashboard.css">
</head>
<body>

<header>
    <h1>PHARMORA</h1>
    <a href="logout.php">Logout</a>
</header>

<main>
    <h2>Welcome, <?= htmlspecialchars($pharmacy["name"]) ?></h2>

    <div class="pharmacy-info">
        <p><strong>Address:</strong> <?= htmlspecialchars($pharmacy["address"]) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($pharmacy["phone"] ?? "") ?></p>
    </div>

    <div class="inventory-header">
        <h2>My Medicine Inventory</h2>
        <a href="add_medicine.php" class="add-button">+ Add Medicine</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Medicine</th>
                    <th>Strength</th>
                    <th>Form</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($medicines as $medicine): ?>
                <tr>
                    <td><?= htmlspecialchars($medicine["name"]) ?></td>
                    <td><?= htmlspecialchars($medicine["strength"] ?? "") ?></td>
                    <td><?= htmlspecialchars($medicine["dosage_form"] ?? "") ?></td>
                    <td><?= htmlspecialchars($medicine["price"]) ?> EGP</td>
                    <td><?= htmlspecialchars($medicine["quantity"]) ?></td>
                    <td>
    <a href="edit_medicine.php?id=<?= $medicine['inventory_id'] ?>">
        Edit
    </a>

    <form action="delete_medicine.php" method="POST"
          onsubmit="return confirm('Are you sure you want to delete this medicine?');"
          style="display:inline;">

        <input type="hidden" name="id"
               value="<?= $medicine['inventory_id'] ?>">

        <button type="submit" class="delete-btn">Delete</button>
    </form>
</td>
                    <td>
    <a href="edit_medicine.php?id=<?= $medicine['inventory_id'] ?>">
        Edit
    </a>
</td>
                </tr>
                <?php endforeach; ?>

                <?php if (empty($medicines)): ?>
                <tr>
                    <td colspan="6">No medicines in your inventory.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>
