
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescriptions | Pharmacy Portal 2.0</title>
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
        <a href="index.php?action=viewPrescription" class="active">Prescriptions</a>
        <a href="index.php?action=viewInventory">Inventory</a>
        <a href="index.php?action=processSale" class="nav-button">Process Sale</a>
    </nav>
</header>

<section class="page-banner">
    <span>PHARMACY MANAGEMENT SYSTEM</span>
    <h2>Prescription Management</h2>
    <p>View, create and manage patient prescriptions.</p>
</section>

<main class="page-container">

    <div class="page-actions">
        <a href="index.php?action=addPrescription" class="btn btn-primary">
            + Add Prescription
        </a>

        <a href="index.php?action=patientHistory" class="btn btn-outline">
            Patient History
        </a>
    </div>

    <div class="table-card">

        <h3>All Prescriptions</h3>
        <p>Manage and review registered prescriptions.</p>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Patient ID</th>
                    <th>Medication ID</th>
                    <th>Medication</th>
                    <th>Date</th>
                    <th>Instructions</th>
                    <th>Quantity</th>
                    <th>Refills</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($prescriptions as $row): ?>

                <tr>
                    <td><?= htmlspecialchars((string)$row['prescriptionId']) ?></td>

                    <td><?= htmlspecialchars((string)$row['userId']) ?></td>

                    <td><?= htmlspecialchars((string)$row['medicationId']) ?></td>

                    <td><?= htmlspecialchars($row['medicationName']) ?></td>

                    <td><?= htmlspecialchars($row['prescribedDate']) ?></td>

                    <td><?= htmlspecialchars($row['dosageInstructions']) ?></td>

                    <td><?= htmlspecialchars((string)$row['quantity']) ?></td>

                    <td><?= htmlspecialchars((string)$row['refillCount']) ?></td>
                </tr>

            <?php endforeach; ?>

            <?php if (empty($prescriptions)): ?>
                <tr>
                    <td colspan="8" class="empty-state">
                        No prescriptions found.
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
