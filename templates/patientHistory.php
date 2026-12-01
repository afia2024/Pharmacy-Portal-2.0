
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Patient History | Pharmacy Portal 2.0</title>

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
        <a href="index.php?action=viewPrescription" class="active">Prescriptions</a>
        <a href="index.php?action=viewInventory">Inventory</a>
        <a href="index.php?action=processSale" class="nav-button">Process Sale</a>
    </nav>

</header>

<section class="page-banner">

    <span>PATIENT RECORDS</span>

    <h2>Patient Prescription History</h2>

    <p>Search and review individual patient prescription records.</p>

</section>

<main class="page-container">

    <div class="page-actions">

        <a href="index.php?action=viewPrescription" class="btn btn-primary">
            All Prescriptions
        </a>

        <a href="index.php?action=addPrescription" class="btn btn-outline">
            + Add Prescription
        </a>

    </div>

    <div class="filter-card">

        <h3>Search Patient Records</h3>

        <p>Enter a patient ID to retrieve prescription history.</p>

        <form method="GET"
              action="index.php"
              class="filter-form">

            <input type="hidden"
                   name="action"
                   value="patientHistory">

            <div class="form-group">

                <label for="patient_id">Patient ID</label>

                <input type="number"
                       id="patient_id"
                       name="patient_id"
                       min="1"
                       placeholder="Enter patient ID"
                       value="<?= htmlspecialchars((string)($patientId ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                       required>

            </div>

            <button type="submit" class="submit-button">
                <i class="fa-solid fa-magnifying-glass"></i>
                Search Patient
            </button>

        </form>

    </div>

    <?php if (!empty($errorMessage)): ?>

        <div class="error-message">
            <?= htmlspecialchars((string)$errorMessage, ENT_QUOTES, 'UTF-8') ?>
        </div>

    <?php endif; ?>

    <div class="table-card">

        <h3>Prescription History</h3>

        <p>Review medication details, prescribed dates and quantities.</p>

        <table>

            <thead>

                <tr>
                    <th>Prescription ID</th>
                    <th>Patient ID</th>
                    <th>Username</th>
                    <th>Medication</th>
                    <th>Dosage</th>
                    <th>Date</th>
                    <th>Instructions</th>
                    <th>Quantity</th>
                    <th>Refills</th>
                </tr>

            </thead>

            <tbody>

            <?php foreach (($history ?? []) as $row): ?>

                <tr>

                    <td><?= htmlspecialchars((string)$row['prescriptionId']) ?></td>

                    <td><?= htmlspecialchars((string)$row['userId']) ?></td>

                    <td><?= htmlspecialchars((string)$row['userName']) ?></td>

                    <td><?= htmlspecialchars((string)$row['medicationName']) ?></td>

                    <td><?= htmlspecialchars((string)$row['dosage']) ?></td>

                    <td><?= htmlspecialchars((string)$row['prescribedDate']) ?></td>

                    <td><?= htmlspecialchars((string)$row['dosageInstructions']) ?></td>

                    <td><?= htmlspecialchars((string)$row['quantity']) ?></td>

                    <td><?= htmlspecialchars((string)$row['refillCount']) ?></td>

                </tr>

            <?php endforeach; ?>

            <?php if (empty($history)): ?>

                <tr>
                    <td colspan="9" class="empty-state">

                        <?php if (!empty($patientId)): ?>

                            No prescription records found for this patient.

                        <?php else: ?>

                            Enter a patient ID to display prescription history.

                        <?php endif; ?>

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

        <p>Educational purposes only. All patient information is fictional.</p>

    </div>

</footer>

</body>
</html>
