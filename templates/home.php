
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Home | Pharmacy Portal 2.0</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Pharmacy Portal 2.0</h1>
        <nav><a href="index.php">Home</a> | <a href="index.php?action=addPrescription">Add Prescription</a> | <a
                href="index.php?action=viewPrescription">View Prescriptions</a> | <a
                href="index.php?action=viewInventory">Inventory</a></nav>
    </header>

    <main>

        <!-- CIS 344 student starter. Complete the TODO functionality in the database and controller classes. -->

        <section class="welcome-section">

            <p class="eyebrow">PHARMACY MANAGEMENT SYSTEM</p>

            <h2>Welcome to Pharmacy Portal 2.0</h2>

            <p>
                Manage patient records, prescriptions, medication inventory,
                and pharmacy sales through one centralized system.
            </p>

        </section>

        <section class="dashboard-section">

            <h2>Quick Actions</h2>

            <div class="dashboard-grid">

                <!-- Add User -->
                <a href="index.php?action=addUser" class="dashboard-card">
                    <span class="card-icon">👤</span>
                    <h3>Add User</h3>
                    <p>Register new patients and pharmacists.</p>
                </a>

                <!-- Add Prescription -->
                <a href="index.php?action=addPrescription" class="dashboard-card">
                    <span class="card-icon">📝</span>
                    <h3>Add Prescription</h3>
                    <p>Create new prescriptions for registered patients.</p>
                </a>

                <!-- View Prescriptions -->
                <a href="index.php?action=viewPrescription" class="dashboard-card">
                    <span class="card-icon">📋</span>
                    <h3>View Prescriptions</h3>
                    <p>Browse existing prescription records.</p>
                </a>

                <!-- View Inventory -->
                <a href="index.php?action=viewInventory" class="dashboard-card">
                    <span class="card-icon">💊</span>
                    <h3>Medication Inventory</h3>
                    <p>Monitor medications and available stock quantities.</p>
                </a>

                <!-- Patient History -->
                <a href="index.php?action=patientHistory" class="dashboard-card">
                    <span class="card-icon">📁</span>
                    <h3>Patient History</h3>
                    <p>Search and review patient prescription history.</p>
                </a>

                <!-- Low Stock -->
                <a href="index.php?action=lowStock" class="dashboard-card">
                    <span class="card-icon">⚠️</span>
                    <h3>Low Stock Report</h3>
                    <p>Identify medications running low or out of stock.</p>
                </a>

                <!-- Process Sale -->
                <a href="index.php?action=processSale" class="dashboard-card">
                    <span class="card-icon">🛒 </span>
                    <h3>Process Sale</h3>
                    <p>Record medication sales and automatically update inventory.</p>
                </a>

            </div>

        </section>

        <section class="about-system">

            <h2>About the System</h2>

            <p>
                Pharmacy Portal 2.0 is a database-driven web application
                developed using PHP, MariaDB, HTML, and CSS.
            </p>

            <p>
                The system uses relational database tables, prepared statements,
                stored procedures, views, triggers, and transactions to manage
                pharmacy operations and maintain data integrity.
            </p>

        </section>

    </main>

    <footer>
        <p>Pharmacy Portal 2.0 | CIS 344 — Database Design and Programming</p>
        <p>Lehman College | Fall 2026</p>
        <p>Educational demonstration using fictional data only.</p>
    </footer>

</body>

</html>
