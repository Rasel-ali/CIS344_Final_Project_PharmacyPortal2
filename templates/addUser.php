
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Add User | Pharmacy Portal 2.0</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header>
        <h1>Add User</h1>
        <nav><a href="index.php">Home</a> | <a href="index.php?action=addPrescription">Add Prescription</a> | <a
                href="index.php?action=viewPrescription">View Prescriptions</a> | <a
                href="index.php?action=viewInventory">Inventory</a></nav>
    </header>

    <main>
        <?php /* TODO: Wire GET/POST behavior in PharmacyServer::addUser(). */ ?>

        <h2>Register a New User</h2>
        <p>Create a patient or pharmacist account.</p>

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

        <form method="post" action="index.php?action=addUser">

            <label>
                Username
                <input name="username"
                       placeholder="Enter username"
                       maxlength="50"
                       value="<?= htmlspecialchars($userName ?? '') ?>"
                       required>
            </label>

            <p></p>

            <label>
                Contact
                <input name="contact_info"
                       placeholder="Enter email or phone"
                       maxlength="100"
                       value="<?= htmlspecialchars($contactInfo ?? '') ?>"
                       required>
            </label>

            <p></p>

            <label>
                Role
                <select name="user_type" required>

                    <option value="patient"
                        <?= ($userType ?? 'patient') === 'patient' ? 'selected' : '' ?>>
                        Patient
                    </option>

                    <option value="pharmacist"
                        <?= ($userType ?? '') === 'pharmacist' ? 'selected' : '' ?>>
                        Pharmacist
                    </option>

                </select>
            </label>

            <p></p>

            <button type="submit">Create User</button>

        </form>

        <!-- TODO: Validate inputs, call database method, and display result. -->

    </main>
</body>

</html>
