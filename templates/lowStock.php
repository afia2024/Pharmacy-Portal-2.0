
<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Low Stock | Pharmacy Portal 2.0</title>

    <link rel="stylesheet" href="style.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<header>

    <a href="index.php" class="logo">

        <div class="logo-icon">
            <i class="fa-solid fa-prescription-bottle-medical"></i>
        </div>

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

    <span>INVENTORY MONITORING</span>

    <h2>Low Stock Medications</h2>

    <p>Identify medications that require inventory replenishment.</p>

</section>

<main class="page-container">

    <div class="page-actions">

        <a href="index.php?action=viewInventory" class="btn btn-primary">
            View Full Inventory
        </a>

        <a href="index.php?action=processSale" class="btn btn-outline">
            Process Sale
        </a>

    </div>

    <div class="stats-grid">

        <div class="stat-card">

            <p>Low Stock Medications</p>

            <h3><?= count($medications ?? []) ?></h3>

        </div>

        <div class="stat-card">

            <p>Current Stock Threshold</p>

            <h3><?= (int)($threshold ?? 10) ?></h3>

        </div>

        <div class="stat-card">

            <p>Inventory Monitoring</p>

            <h3>
                <i class="fa-solid fa-boxes-stacked"></i>
            </h3>

        </div>

    </div>

    <div class="filter-card">

        <h3>Filter Medication Stock</h3>

        <p>Display medications with quantities at or below the selected threshold.</p>

        <form method="GET"
              action="index.php"
              class="filter-form">

            <input type="hidden"
                   name="action"
                   value="lowStock">

            <div class="form-group">

                <label for="threshold">Stock Threshold</label>

                <input type="number"
                       id="threshold"
                       name="threshold"
                       min="0"
                       value="<?= (int)($threshold ?? 10) ?>"
                       required>

            </div>

            <button type="submit" class="submit-button">

                <i class="fa-solid fa-filter"></i>

                Filter Medications

            </button>

        </form>

    </div>

    <?php if (!empty($errorMessage)): ?>

        <div class="error-message">

            <?= htmlspecialchars((string)$errorMessage, ENT_QUOTES, 'UTF-8') ?>

        </div>

    <?php endif; ?>

    <div class="table-card">

        <h3>Medications Requiring Attention</h3>

        <p>Monitor medication quantities and identify low inventory.</p>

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

            <?php foreach (($medications ?? []) as $item): ?>

                <?php

                    $quantity = (int)$item['quantityAvailable'];

                    if ($quantity === 0) {
                        $status = 'Out of Stock';
                        $statusClass = 'out-of-stock';
                    } else {
                        $status = 'Low Stock';
                        $statusClass = 'low-stock';
                    }

                ?>

                <tr>

                    <td><?= htmlspecialchars((string)$item['medicationId']) ?></td>

                    <td><?= htmlspecialchars((string)$item['medicationName']) ?></td>

                    <td><?= htmlspecialchars((string)$item['dosage']) ?></td>

                    <td><?= htmlspecialchars((string)$item['manufacturer']) ?></td>

                    <td><?= $quantity ?></td>

                    <td>

                        <span class="status <?= $statusClass ?>">

                            <?= $status ?>

                        </span>

                    </td>

                </tr>

            <?php endforeach; ?>

            <?php if (empty($medications)): ?>

                <tr>

                    <td colspan="6" class="empty-state">

                        No medications found at or below this threshold.

                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

    <div class="sale-notice">

        <i class="fa-solid fa-circle-info"></i>

        <div>

            <strong>Inventory Reminder</strong>

            <p>
                Regularly monitor medication quantities to maintain
                sufficient inventory and avoid stock shortages.
            </p>

        </div>

    </div>

</main>

<footer>

    <div class="footer-bottom">

        <p>&copy; 2026 Pharmacy Portal 2.0 | CIS 344 Final Project</p>

        <p>Educational purposes only. All patient information is fictional.</p>

    </div>

</footer>

</body>
</html>
