
<?php

require_once "config/db.php";

$medicine = trim($_GET['medicine'] ?? '');

$results = [];

if ($medicine !== '') {

    $sql = "
        SELECT
            medicines.name AS medicine_name,
            pharmacies.name AS pharmacy_name,
            pharmacies.address,
            pharmacies.phone,
            pharmacies.latitude,
            pharmacies.longitude,
            pharmacy_inventory.price,
            pharmacy_inventory.quantity

        FROM medicines

        INNER JOIN pharmacy_inventory
            ON medicines.id = pharmacy_inventory.medicine_id

        INNER JOIN pharmacies
            ON pharmacies.id = pharmacy_inventory.pharmacy_id

        WHERE medicines.name LIKE :medicine
        AND pharmacy_inventory.quantity > 0
    ";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':medicine' => "%$medicine%"
    ]);

    $results = $stmt->fetchAll();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Medicine Search | MediFind</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header class="navbar">
    <a href="index.php" class="logo">
        Medi<span>Find</span>
    </a>

    <nav>
        <a href="index.php">Home</a>
    </nav>
</header>

<section class="search-section">

    <div class="section-heading">

        <span class="small-title">SEARCH RESULTS</span>

        <h2>Available Pharmacies</h2>

        <p>
            Search results for:
            <strong><?= htmlspecialchars($medicine) ?></strong>
        </p>

    </div>

    <?php if ($medicine === ''): ?>

        <p>Please enter a medicine name.</p>

    <?php elseif (count($results) > 0): ?>

        <?php foreach ($results as $row): ?>

            <div class="step-card" style="margin:20px auto; max-width:700px;">

                <h3>
                    <?= htmlspecialchars($row['pharmacy_name']) ?>
                </h3>

                <p>
                    Medicine:
                    <?= htmlspecialchars($row['medicine_name']) ?>
                </p>

                <p>
                    Address:
                    <?= htmlspecialchars($row['address'] ?? '') ?>
                </p>

                <p>
                    Phone:
                    <?= htmlspecialchars($row['phone'] ?? '') ?>
                </p>

                <p>
                    Price:
                    <?= htmlspecialchars($row['price']) ?> EGP
                </p>

                <p>
                    Available Quantity:
                    <?= htmlspecialchars($row['quantity']) ?>
                </p>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <h3 style="text-align:center;">
            No pharmacies found with this medicine.
        </h3>

    <?php endif; ?>

</section>

</body>
</html>
