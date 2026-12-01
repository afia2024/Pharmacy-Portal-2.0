
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Prescription | Pharmacy Portal 2.0</title>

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
    <span>PRESCRIPTION MANAGEMENT</span>

    <h2>Create a New Prescription</h2>

    <p>Register and manage patient prescriptions efficiently.</p>
</section>

<main class="page-container">

    <div class="page-actions">
        <a href="index.php?action=viewPrescription" class="btn btn-primary">
            View Prescriptions
        </a>

        <a href="index.php?action=patientHistory" class="btn btn-outline">
            Patient History
        </a>
    </div>

    <div class="form-card">

        <div class="card-icon">
            <i class="fa-solid fa-file-prescription"></i>
        </div>

        <h3>Prescription Information</h3>

        <p>Complete the following information to create a prescription.</p>

        <?php if (!empty($message)): ?>
            <div class="success-message">
                <?= htmlspecialchars((string)$message, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errorMessage)): ?>
            <div class="error-message">
                <?= htmlspecialchars((string)$errorMessage, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?action=addPrescription">

            <div class="form-group">

                <label for="patient_username">
                    Patient Username
                </label>

                <input type="text"
                       id="patient_username"
                       name="patient_username"
                       placeholder="Enter patient username"
                       required>

            </div>

            <div class="form-group">

                <label for="medication_id">
                    Medication ID
                </label>

                <input type="number"
                       id="medication_id"
                       name="medication_id"
                       placeholder="Enter medication ID"
                       min="1"
                       required>

            </div>

            <div class="form-group">

                <label for="quantity">
                    Quantity
                </label>

                <input type="number"
                       id="quantity"
                       name="quantity"
                       placeholder="Enter prescribed quantity"
                       min="1"
                       required>

            </div>

            <div class="form-group">

                <label for="dosage_instructions">
                    Dosage Instructions
                </label>

                <textarea id="dosage_instructions"
                          name="dosage_instructions"
                          placeholder="Enter dosage instructions"
                          required></textarea>

            </div>

            <button type="submit" class="submit-button">
                <i class="fa-solid fa-plus"></i>
                Create Prescription
            </button>

        </form>

        <div class="sale-notice">

            <i class="fa-solid fa-circle-info"></i>

            <div>
                <strong>Prescription Information</strong>

                <p>
                    The patient and medication must already exist.
                    Inventory is updated when a sale is processed,
                    not when a prescription is created.
                </p>
            </div>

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
