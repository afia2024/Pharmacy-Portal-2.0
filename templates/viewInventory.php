
<?php

$totalMedications = count($inventory);
$totalUnits = 0;
$lowStock = 0;

foreach ($inventory as $item) {

    $totalUnits += (int)$item['quantityAvailable'];

    if ((int)$item['quantityAvailable'] <= 10) {
        $lowStock++;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory | Pharmacy Portal 2.0</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <a href="index.php" class="logo">
        <div class="logo-icon">✚</div>
        <div>
            <h1>Pharmacy Portal <span>2.0</span></h1>
            <small>CARE • HEALTH • MANAGEMENT</small>
        </div>
    </a>

    <nav>
        <a href="index.php">Home</a>
        <a href="index.php?action=addUser">Users</a>
        <a href="index.php?action=viewPrescription">Prescriptions</a>
        <a href="index.php?action=viewInventory" class="active">Inventory</a>
        <a href="index.php?action=processSale" class="nav-button">Process Sale</a>
    </nav>
</header>

<section class="page-banner">

    <span>INVENTORY MANAGEMENT</span>

    <h2>Medication Inventory</h2>

    <p>Monitor medication availability and manage stock levels.</p>

</section>

<main class="page-container">

    <div class="stats-grid">

        <div class="stat-card">
            <p>Total Medications</p>
            <h3><?= $totalMedications ?></h3>
        </div>

        <div class="stat-card">
            <p>Available Units</p>
            <h3><?= $totalUnits ?></h3>
        </div>

        <div class="stat-card">
            <p>Low Stock Medications</p>
            <h3><?= $lowStock ?></h3>
        </div>

    </div>

    <div class="page-actions">

        <a href="index.php?action=lowStock" class="btn btn-primary">
            View Low Stock
        </a>

        <a href="index.php?action=processSale" class="btn btn-outline">
            Process Sale
        </a>

    </div>

    <div class="table-card">

        <h3>Available Medications</h3>

        <p>Current medication inventory and availability.</p>

        <table>

            <thead>
                <tr>
                    <th>Medication ID</th>
                    <th>Medication Name</th>
                    <th>Dosage</th>
                    <th>Manufacturer</th>
                    <th>Quantity Available</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($inventory as $item): ?>

                <?php
                    $quantity = (int)$item['quantityAvailable'];

                    if ($quantity === 0) {
                        $status = 'Out of Stock';
                        $statusClass = 'out-of-stock';
                    } elseif ($quantity <= 10) {
                        $status = 'Low Stock';
                        $statusClass = 'low-stock';
                    } else {
                        $status = 'In Stock';
                        $statusClass = 'in-stock';
                    }
                ?>

                <tr>

                    <td><?= htmlspecialchars((string)$item['medicationId']) ?></td>

                    <td><?= htmlspecialchars($item['medicationName']) ?></td>

                    <td><?= htmlspecialchars($item['dosage']) ?></td>

                    <td><?= htmlspecialchars($item['manufacturer']) ?></td>

                    <td><?= $quantity ?></td>

                    <td>
                        <span class="status <?= $statusClass ?>">
                            <?= $status ?>
                        </span>
                    </td>

                </tr>

            <?php endforeach; ?>

            <?php if (empty($inventory)): ?>
                <tr>
                    <td colspan="6" class="empty-state">
                        No medications found.
                    </td>
                </tr>
            <?php endif; ?>

            </tbody>

        </table>

    </div>

</main>

<footer>
    <div class="footer-bottom">
        <p>&copy; 2026 Pharmacy Portal 2.0 | CIS 344 Final Project</p>
    </div>
</footer>

</body>
</html>
