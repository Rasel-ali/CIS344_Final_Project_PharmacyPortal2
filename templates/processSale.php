
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Process Sale | Pharmacy Portal 2.0</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header>
        <h1>Process Sale</h1>
        <nav><a href="index.php">Home</a> | <a href="index.php?action=addPrescription">Add Prescription</a> | <a
                href="index.php?action=viewPrescription">View Prescriptions</a> | <a
                href="index.php?action=viewInventory">Inventory</a></nav>
    </header>

    <main>

        <h2>Process a Medication Sale</h2>

        <p>Enter a valid prescription ID and the quantity of medication being sold.</p>

        <!-- Display success message -->
        <?php if (!empty($successMessage)): ?>

            <p style="color: green;">
                <strong><?= htmlspecialchars($successMessage) ?></strong>
            </p>

        <?php endif; ?>

        <!-- Display error message -->
        <?php if (!empty($errorMessage)): ?>

            <p style="color: red;">
                <strong><?= htmlspecialchars($errorMessage) ?></strong>
            </p>

        <?php endif; ?>

        <form method="post" action="index.php?action=processSale">

            <label>
                Prescription ID
                <input type="number"
                       name="prescription_id"
                       min="1"
                       value="<?= htmlspecialchars((string) ($prescriptionId ?? '')) ?>"
                       required>
            </label>

            <p></p>

            <label>
                Quantity sold
                <input type="number"
                       name="quantity_sold"
                       min="1"
                       value="<?= htmlspecialchars((string) ($quantitySold ?? '')) ?>"
                       required>
            </label>

            <p></p>

            <button type="submit">Process Sale</button>

        </form>

        <!-- TODO: Validate, invoke ProcessSale stored procedure, and show success or rollback errors safely. -->

        <hr>

        <h3>How Sale Processing Works</h3>

        <p>
            The system verifies the prescription and available inventory
            before completing a sale.
        </p>

        <p>
            If sufficient inventory is available, the sale is recorded
            and the inventory is automatically updated.
            If the transaction fails, no sale or inventory changes are saved.
        </p>

        <p>
            <a href="index.php?action=viewPrescription">View Available Prescriptions</a>
            |
            <a href="index.php?action=viewInventory">Check Medication Inventory</a>
            |
            <a href="index.php?action=lowStock">View Low Stock Report</a>
        </p>

    </main>
</body>

</html>
