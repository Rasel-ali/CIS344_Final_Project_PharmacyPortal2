
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Add Prescription | Pharmacy Portal 2.0</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header>
        <h1>Add Prescription</h1>
        <nav><a href="index.php">Home</a> | <a href="index.php?action=addPrescription">Add Prescription</a> | <a
                href="index.php?action=viewPrescription">View Prescriptions</a> | <a
                href="index.php?action=viewInventory">Inventory</a></nav>
    </header>

    <main>

        <h2>Create a New Prescription</h2>

        <p>Enter the patient's username and medication information to create a prescription.</p>

        <!-- Display validation errors -->
        <?php if (!empty($errorMessage)): ?>

            <p style="color: red;">
                <strong><?= htmlspecialchars($errorMessage) ?></strong>
            </p>

        <?php endif; ?>

        <form method="post" action="index.php?action=addPrescription">

            <label>
                Patient username
                <input name="patient_username"
                       placeholder="Enter patient username"
                       maxlength="50"
                       value="<?= htmlspecialchars($patientUserName ?? '') ?>"
                       required>
            </label>

            <p></p>

            <label>
                Medication ID
                <input type="number"
                       name="medication_id"
                       min="1"
                       value="<?= htmlspecialchars((string) ($medicationId ?? '')) ?>"
                       required>
            </label>

            <p></p>

            <label>
                Dosage instructions
                <textarea name="dosage_instructions"
                          maxlength="255"
                          rows="4"
                          placeholder="Enter dosage instructions"
                          required><?= htmlspecialchars($instructions ?? '') ?></textarea>
            </label>

            <p></p>

            <label>
                Quantity
                <input type="number"
                       name="quantity"
                       min="1"
                       value="<?= htmlspecialchars((string) ($quantity ?? '')) ?>"
                       required>
            </label>

            <p></p>

            <button type="submit">Add Prescription</button>

        </form>

        <!-- The database insertion method is a student TODO. -->

        <hr>

        <h3>Important Information</h3>

        <p>
            The patient must already be registered in the system,
            and the medication ID must exist in the database.
        </p>

        <p>
            Creating a prescription does not reduce medication inventory.
            Inventory is only reduced when a sale is successfully processed.
        </p>

        <p>
            <a href="index.php?action=addUser">Register a New Patient</a>
            |
            <a href="index.php?action=viewInventory">Find Medication IDs</a>
            |
            <a href="index.php?action=viewPrescription">View Prescriptions</a>
        </p>

    </main>
</body>

</html>
