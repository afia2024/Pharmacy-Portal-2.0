
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Users | Pharmacy Portal 2.0</title>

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

        <a href="index.php?action=addUser"
           class="active">Users</a>

        <a href="index.php?action=viewPrescription">
            Prescriptions
        </a>

        <a href="index.php?action=viewInventory">
            Inventory
        </a>

        <a href="index.php?action=processSale"
           class="nav-button">Process Sale</a>
    </nav>
</header>

<section class="page-banner">
    <span>USER MANAGEMENT</span>

    <h2>Register a New User</h2>

    <p>
        Manage patients and pharmacy professionals
        in one place.
    </p>
</section>

<main class="page-container">

    <div class="form-card">

        <h3>Personal Information</h3>

        <p>
            Complete the information below
            to register a new user.
        </p>

        <?php if (!empty($message)): ?>

            <div class="success-message">
                <?= htmlspecialchars($message) ?>
            </div>

        <?php endif; ?>

        <form method="POST"
              action="index.php?action=addUser">

            <div class="form-group">

                <label for="username">
                    Username
                </label>

                <input type="text"
                       id="username"
                       name="username"
                       placeholder="Enter username"
                       required>

            </div>

            <div class="form-group">

                <label for="contact_info">
                    Contact Information
                </label>

                <input type="text"
                       id="contact_info"
                       name="contact_info"
                       placeholder="Enter email or phone number"
                       required>

            </div>

            <div class="form-group">

                <label for="user_type">
                    User Type
                </label>

                <select id="user_type"
                        name="user_type"
                        required>

                    <option value="">
                        Select user type
                    </option>

                    <option value="patient">
                        Patient
                    </option>

                    <option value="pharmacist">
                        Pharmacist
                    </option>

                </select>

            </div>

            <button type="submit"
                    class="submit-button">

                + Register User

            </button>

        </form>

    </div>

</main>

<footer>
    <div class="footer-bottom">
        <p>
            &copy; 2026 Pharmacy Portal 2.0 |
            CIS 344 Final Project
        </p>
    </div>
</footer>

</body>
</html>
