
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Process Sale | Pharmacy Portal 2.0</title>

    <link rel="stylesheet" href="style.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>

<!-- NAVIGATION -->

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

        <a href="index.php?action=viewPrescription">
            Prescriptions
        </a>

        <a href="index.php?action=viewInventory">
            Inventory
        </a>

        <a href="index.php?action=processSale"
           class="nav-button">
            Process Sale
        </a>
    </nav>

</header>


<!-- PAGE BANNER -->

<section class="page-banner">

    <span>PHARMACY SALES MANAGEMENT</span>

    <h2>Process Medication Sale</h2>

    <p>
        Record medication sales and automatically
        update your pharmacy inventory.
    </p>

</section>


<!-- MAIN CONTENT -->

<main class="page-container">

    <div class="page-actions">

        <a href="index.php?action=viewPrescription"
           class="btn btn-primary">

            <i class="fa-solid fa-clipboard-list"></i>
            View Prescriptions

        </a>

        <a href="index.php?action=viewInventory"
           class="btn btn-outline">

            <i class="fa-solid fa-pills"></i>
            View Inventory

        </a>

    </div>


    <div class="form-card">

        <div class="card-icon">
            <i class="fa-solid fa-cash-register"></i>
        </div>

        <h3>Record a New Sale</h3>

        <p>
            Enter the prescription ID and quantity
            of medication being sold.
        </p>


        <!-- SUCCESS MESSAGE -->

        <?php if (!empty($message)): ?>

            <div class="success-message" role="status">

                <i class="fa-solid fa-circle-check"></i>

                <?= htmlspecialchars((string)$message, ENT_QUOTES, 'UTF-8') ?>

            </div>

        <?php endif; ?>


        <!-- ERROR MESSAGE -->

        <?php if (!empty($errorMessage)): ?>

            <div class="error-message" role="alert">

                <i class="fa-solid fa-circle-exclamation"></i>

                <?= htmlspecialchars((string)$errorMessage, ENT_QUOTES, 'UTF-8') ?>

            </div>

        <?php endif; ?>


        <!-- SALE FORM -->

        <form method="POST"
              action="index.php?action=processSale">

            <div class="form-group">

                <label for="prescription_id">
                    Prescription ID
                </label>

                <input type="number"
                       id="prescription_id"
                       name="prescription_id"
                       placeholder="Enter prescription ID"
                       min="1"
                       required>

            </div>


            <div class="form-group">

                <label for="quantity_sold">
                    Quantity Sold
                </label>

                <input type="number"
                       id="quantity_sold"
                       name="quantity_sold"
                       placeholder="Enter medication quantity"
                       min="1"
                       required>

            </div>


            <button type="submit"
                    class="submit-button">

                <i class="fa-solid fa-cart-shopping"></i>
                Complete Transaction

            </button>

        </form>


        <div class="sale-notice">

            <i class="fa-solid fa-circle-info"></i>

            <div>
                <strong>Automatic Inventory Update</strong>

                <p>
                    Inventory will be updated automatically
                    after a successful sale. Transactions
                    with insufficient stock will be rejected.
                </p>
            </div>

        </div>

    </div>

</main>


<!-- FOOTER -->

<footer>

    <div class="footer-bottom">

        <p>
            &copy; 2026 Pharmacy Portal 2.0 |
            CIS 344 Final Project
        </p>

        <p>
            Educational purposes only.
            All patient information is fictional.
        </p>

    </div>

</footer>

</body>
</html>
