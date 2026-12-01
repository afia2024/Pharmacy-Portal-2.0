
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Pharmacy Portal 2.0</title>

    <link rel="stylesheet" href="style.css?v=5">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<!-- HEADER -->

<header class="site-header">

    <div class="header-container">

        <a href="index.php" class="brand">

            <div class="logo-icon">
                <i class="fa-solid fa-prescription-bottle-medical"></i>
            </div>

            <div class="brand-text">
                <h1>Pharmacy Portal 2.0</h1>
                <small>CARE • HEALTH • MANAGEMENT</small>
            </div>

        </a>

        <nav>

            <a href="index.php">Home</a>

            <a href="index.php?action=addUser">
                Users
            </a>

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

    </div>

</header>


<main>

<!-- HERO SECTION -->

<section class="hero-section">

    <div class="hero-content">

        <span class="hero-label">
            <i class="fa-solid fa-heart-pulse"></i>
            PHARMACY MANAGEMENT SYSTEM
        </span>

        <h2>
            Better Care.<br>
            Smarter Management.
        </h2>

        <p>
            Welcome to Pharmacy Portal 2.0.
            A simple and efficient platform for managing
            patients, prescriptions, medication inventory
            and pharmacy sales.
        </p>

        <div class="hero-buttons">

            <a href="index.php?action=addPrescription"
               class="btn-primary">

                <i class="fa-solid fa-plus"></i>
                Add Prescription

            </a>

            <a href="index.php?action=viewInventory"
               class="btn-outline">

                View Inventory
                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>

    </div>

    <div class="hero-image">

        <img src="Images/pharmacy.jpg"
             alt="Healthcare professional organizing medications">

    </div>

</section>


<!-- MANAGEMENT DASHBOARD -->

<section class="portal-dashboard">

    <div class="dashboard-title">

        <span>YOUR WORKSPACE</span>

        <h2>Management Dashboard</h2>

        <p>
            Everything you need to manage your pharmacy,
            all in one place.
        </p>

    </div>


    <div class="portal-grid">

        <!-- ADD USER -->

        <a href="index.php?action=addUser"
           class="portal-card">

            <div class="portal-icon">
                <i class="fa-solid fa-user-plus"></i>
            </div>

            <h3>Add User</h3>

            <p>
                Register new patients and pharmacists
                in the system.
            </p>

            <span class="portal-link">
                Register User &rarr;
            </span>

        </a>


        <!-- ADD PRESCRIPTION -->

        <a href="index.php?action=addPrescription"
           class="portal-card">

            <div class="portal-icon">
                <i class="fa-solid fa-file-medical"></i>
            </div>

            <h3>Add Prescription</h3>

            <p>
                Create and manage new patient prescriptions.
            </p>

            <span class="portal-link">
                Create Prescription &rarr;
            </span>

        </a>


        <!-- VIEW PRESCRIPTIONS -->

        <a href="index.php?action=viewPrescription"
           class="portal-card">

            <div class="portal-icon">
                <i class="fa-solid fa-clipboard-list"></i>
            </div>

            <h3>View Prescriptions</h3>

            <p>
                Access and review all stored
                prescription records.
            </p>

            <span class="portal-link">
                View Records &rarr;
            </span>

        </a>


        <!-- MEDICATION INVENTORY -->

        <a href="index.php?action=viewInventory"
           class="portal-card">

            <div class="portal-icon">
                <i class="fa-solid fa-pills"></i>
            </div>

            <h3>Medication Inventory</h3>

            <p>
                Monitor available medications,
                dosages and stock quantities.
            </p>

            <span class="portal-link">
                View Inventory &rarr;
            </span>

        </a>


        <!-- PATIENT HISTORY -->

        <a href="index.php?action=patientHistory"
           class="portal-card">

            <div class="portal-icon">
                <i class="fa-solid fa-folder-open"></i>
            </div>

            <h3>Patient History</h3>

            <p>
                Search and review previous
                patient prescriptions.
            </p>

            <span class="portal-link">
                Search History &rarr;
            </span>

        </a>


        <!-- LOW STOCK -->

        <a href="index.php?action=lowStock"
           class="portal-card">

            <div class="portal-icon">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>

            <h3>Low Stock</h3>

            <p>
                Identify medications that are running
                low and require restocking.
            </p>

            <span class="portal-link">
                Check Stock &rarr;
            </span>

        </a>


        <!-- PROCESS SALE -->

        <a href="index.php?action=processSale"
           class="portal-card portal-sale">

            <div class="portal-icon">
                <i class="fa-solid fa-cash-register"></i>
            </div>

            <h3>Process Sale</h3>

            <p>
                Record medication sales and
                automatically update inventory.
            </p>

            <span class="portal-link">
                Record Sale &rarr;
            </span>

        </a>

    </div>

</section>


<!-- PHARMACY SERVICE SECTION -->

<section class="service-section">

    <div class="service-image">

        <img src="Images/pharmacy-service.jpg"
             alt="Pharmacist assisting a customer">

    </div>

    <div class="service-content">

        <span class="section-label">
            OUR PURPOSE
        </span>

        <h2>
            Supporting Better<br>
            Pharmacy Management.
        </h2>

        <p>
            Pharmacy Portal 2.0 brings essential pharmacy
            operations together in one organized platform.
        </p>

        <p>
            From registering patients and managing
            prescriptions to monitoring medication
            availability and recording sales, our system
            helps simplify everyday pharmacy operations.
        </p>

        <div class="service-features">

            <div>
                <i class="fa-solid fa-circle-check"></i>
                Organized patient records
            </div>

            <div>
                <i class="fa-solid fa-circle-check"></i>
                Efficient prescription management
            </div>

            <div>
                <i class="fa-solid fa-circle-check"></i>
                Medication inventory monitoring
            </div>

            <div>
                <i class="fa-solid fa-circle-check"></i>
                Transaction-based sales processing
            </div>

        </div>

        <a href="index.php?action=viewInventory"
           class="btn-primary">

            Explore Inventory &rarr;

        </a>

    </div>

</section>


<!-- BOTTOM BANNER -->

<section class="bottom-banner">

    <i class="fa-solid fa-heart-pulse"></i>

    <h2>Better Organization. Better Care.</h2>

    <p>
        One platform for essential pharmacy operations.
    </p>

    <a href="index.php?action=addUser"
       class="banner-button">

        Get Started &rarr;

    </a>

</section>

</main>


<!-- FOOTER -->

<footer class="site-footer">

    <div class="footer-grid">

        <div>

            <h2>Pharmacy Portal 2.0</h2>

            <p>
                A pharmacy management system developed
                using PHP and MySQL.
            </p>

            <p>
                CIS 344 — Database Design & Programming
            </p>

        </div>


        <div>

            <h3>Quick Links</h3>

            <ul>

                <li>
                    <a href="index.php">Home</a>
                </li>

                <li>
                    <a href="index.php?action=addUser">
                        Users
                    </a>
                </li>

                <li>
                    <a href="index.php?action=viewPrescription">
                        Prescriptions
                    </a>
                </li>

                <li>
                    <a href="index.php?action=viewInventory">
                        Inventory
                    </a>
                </li>

            </ul>

        </div>


        <div>

            <h3>Management</h3>

            <ul>

                <li>
                    <a href="index.php?action=patientHistory">
                        Patient History
                    </a>
                </li>

                <li>
                    <a href="index.php?action=lowStock">
                        Low Stock
                    </a>
                </li>

                <li>
                    <a href="index.php?action=processSale">
                        Process Sale
                    </a>
                </li>

            </ul>

        </div>

    </div>


    <div class="footer-bottom">

        <p>
            &copy; 2026 Pharmacy Portal 2.0 |
            CIS 344 Final Project
        </p>

        <p>
            Educational demonstration.
            Fictional patient information only.
        </p>

    </div>

</footer>

</body>

</html>
