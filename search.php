
<?php
require_once __DIR__ . "/db.php";

// Get medicine name from search form
$medicine = trim($_GET['medicine'] ?? '');

$results = [];
$error = '';

if ($medicine !== '') {
    try {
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
            FROM pharmacy_inventory
            INNER JOIN medicines
                ON pharmacy_inventory.medicine_id = medicines.id
            INNER JOIN pharmacies
                ON pharmacy_inventory.pharmacy_id = pharmacies.id
            WHERE medicines.name LIKE :medicine
              AND pharmacy_inventory.quantity > 0
            ORDER BY pharmacy_inventory.price ASC
        ";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':medicine' => '%' . $medicine . '%'
        ]);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        $error = "Something went wrong while searching.";
    }
}
$mapLocations = [];

foreach ($results as $row) {
    if (
        is_numeric($row['latitude']) &&
        is_numeric($row['longitude'])
    ) {
        $mapLocations[] = [
            'name' => $row['pharmacy_name'],
            'address' => $row['address'],
            'latitude' => (float)$row['latitude'],
            'longitude' => (float)$row['longitude']
        ];
    }
}
function clean($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Search Results | MediFind</title>
<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f8fb;
            color: #183044;
        }

        header {
            background: #102f43;
            color: white;
            padding: 22px 8%;
            font-size: 25px;
            font-weight: bold;
        }

        header span {
            color: #26c6a0;
        }

        .container {
            max-width: 950px;
            margin: 50px auto;
            padding: 20px;
        }

        h1 {
            margin-bottom: 12px;
        }

        .searched {
            color: #607786;
            margin-bottom: 30px;
        }

        .result-card {
            background: white;
            padding: 25px;
            margin-bottom: 18px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        .result-card h2 {
            color: #087f75;
            margin-bottom: 12px;
        }

        .result-card p {
            margin: 9px 0;
            color: #526775;
        }

        .price {
            color: #087f75 !important;
            font-size: 20px;
            font-weight: bold;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 20px;
            background: #087f75;
            color: white;
            text-decoration: none;
            border-radius: 7px;
        }

        .message {
            background: white;
            padding: 22px;
            border-radius: 10px;
            color: #526775;
        }
    .map-btn {
    display: inline-block;
    margin-top: 15px;
    padding: 12px 20px;
    background: #4285F4;
    color: white;
    text-decoration: none;
    border-radius: 7px;
    font-weight: bold;
}

.map-btn:hover {
    background: #2865c7;
}
#pharmacy-map {
    width: 100%;
    height: 400px;
    margin: 25px 0;
    border-radius: 12px;
    border: 1px solid #ddd;
    z-index: 1;
}
    
    </style>
</head>

<body>

<header>
    Medi<span>Find</span>
</header>

<div class="container">

    <h1>Medicine Search Results</h1>

    <p class="searched">
        Search results for:
        <strong><?= clean($medicine) ?></strong>
    </p>

    <?php if ($error !== ''): ?>

        <div class="message">
            <?= clean($error) ?>
        </div>

    <?php elseif ($medicine === ''): ?>

        <div class="message">
            Please enter a medicine name.
        </div>

    <?php elseif (count($results) > 0): ?>
        <div id="pharmacy-map"></div>

        <p class="searched">
            Found <?= count($results) ?> available result(s).
        </p>

        <?php foreach ($results as $row): ?>

            <div class="result-card">

                <h2><?= clean($row['pharmacy_name']) ?></h2>

                <p>
                    <strong>Medicine:</strong>
                    <?= clean($row['medicine_name']) ?>
                </p>

                <p>
                    <strong>Address:</strong>
                    <?= clean($row['address']) ?>
                </p>

                <p>
                    <strong>Phone:</strong>
                    <?= clean($row['phone'] ?? 'Not available') ?>
                </p>

                <p>
                    <strong>Available Quantity:</strong>
                    <?= clean($row['quantity']) ?>
                </p>

                <p class="price">
                    Price: <?= number_format((float)$row['price'], 2) ?>
                </p>
<?php if ($row['latitude'] !== null && $row['longitude'] !== null): ?>

    <a
        href="https://www.google.com/maps/dir/?api=1&destination=<?= urlencode($row['latitude'] . ',' . $row['longitude']) ?>"
        target="_blank"
        rel="noopener noreferrer"
        class="map-btn"
    >
        View on Map
    </a>

<?php else: ?>

    <p>Location not available.</p>

<?php endif; ?>
            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="message">
            No pharmacies currently have this medicine in stock.
            Try another medicine name.
        </div>

    <?php endif; ?>

    <a href="index.php" class="back">
        Back to Home
    </a>

</div>


<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const mapElement = document.getElementById("pharmacy-map");

    if (!mapElement || typeof L === "undefined") {
        return;
    }

    const locations = <?= json_encode(
        $mapLocations,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
    ) ?>;

    console.log("Map locations:", locations);

    if (locations.length === 0) {
        mapElement.innerHTML = "No pharmacy locations available.";
        return;
    }

    const firstLocation = locations[0];

    const map = L.map("pharmacy-map").setView(
        [firstLocation.latitude, firstLocation.longitude],
        13
    );

    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const bounds = [];

    locations.forEach(function (pharmacy) {

        const position = [
            pharmacy.latitude,
            pharmacy.longitude
        ];

        const popup = document.createElement("div");
        const title = document.createElement("strong");

        title.textContent = pharmacy.name;
        popup.appendChild(title);
        popup.appendChild(document.createElement("br"));
        popup.appendChild(document.createTextNode(pharmacy.address));

        L.marker(position)
            .addTo(map)
            .bindPopup(popup);

        bounds.push(position);
    });

    if (bounds.length > 1) {
        map.fitBounds(bounds, { padding: [30, 30] });
    }

});
</script>

</body>
</html>
