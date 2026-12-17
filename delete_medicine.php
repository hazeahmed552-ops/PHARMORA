
<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "pharmacy") {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: dashboard.php");
    exit;
}

$inventory_id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$inventory_id) {
    die("Invalid medicine ID.");
}

$stmt = $conn->prepare(
    "SELECT id FROM pharmacies WHERE user_id = ? LIMIT 1"
);
$stmt->execute([$_SESSION["user_id"]]);
$pharmacy = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pharmacy) {
    die("Pharmacy not found.");
}

$delete = $conn->prepare(
    "DELETE FROM pharmacy_inventory
     WHERE id = ? AND pharmacy_id = ?"
);

$delete->execute([
    $inventory_id,
    $pharmacy["id"]
]);

header("Location: dashboard.php");
exit;
