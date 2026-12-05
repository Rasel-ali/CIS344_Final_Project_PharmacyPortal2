
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Patient History | Pharmacy Portal 2.0</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header>
        <h1>Patient History</h1>
        <nav><a href="index.php">Home</a> | <a href="index.php?action=addPrescription">Add Prescription</a> | <a
                href="index.php?action=viewPrescription">View Prescriptions</a> | <a
                href="index.php?action=viewInventory">Inventory</a></nav>
    </header>

    <main>

        <h2>Search Patient Prescription History</h2>
        <p>Enter a patient ID to view their prescription records.</p>

        <form method="get" action="index.php">

            <input type="hidden" name="action" value="patientHistory">

            <label>
                Patient ID
                <input type="number"
                       name="patient_id"
                       min="1"
                       value="<?= htmlspecialchars((string) ($patientId ?? '')) ?>"
                       required>
            </label>

            <button type="submit">Search</button>

        </form>

        <!-- TODO: Controller validates patient_id, queries the database, and displays the patient's prescriptions. -->

        <!-- Display validation errors -->
        <?php if (!empty($errorMessage)): ?>

            <p style="color: red;">
                <strong><?= htmlspecialchars($errorMessage) ?></strong>
            </p>

        <?php elseif ($patientId !== null): ?>

            <hr>

            <?php if (empty($history)): ?>

                <p>No prescription records found for this patient ID.</p>

            <?php else: ?>

                <h2>Patient Prescription Records</h2>

                <p>
                    <strong>Patient ID:</strong>
                    <?= htmlspecialchars((string) $patientId) ?>
                </p>

                <p>
                    <strong>Username:</strong>
                    <?= htmlspecialchars($history[0]['userName']) ?>
                </p>

                <p>
                    <strong>Total Prescriptions:</strong>
                    <?= htmlspecialchars((string) count($history)) ?>
                </p>

                <table border="1" cellpadding="10" cellspacing="0">

                    <thead>
                        <tr>
                            <th>Prescription ID</th>
                            <th>Medication ID</th>
                            <th>Medication Name</th>
                            <th>Dosage</th>
                            <th>Prescribed Date</th>
                            <th>Dosage Instructions</th>
                            <th>Quantity</th>
                            <th>Refill Count</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($history as $record): ?>

                            <tr>
                                <td><?= htmlspecialchars((string) $record['prescriptionId']) ?></td>

                                <td><?= htmlspecialchars((string) $record['medicationId']) ?></td>

                                <td><?= htmlspecialchars($record['medicationName']) ?></td>

                                <td><?= htmlspecialchars($record['dosage']) ?></td>

                                <td><?= htmlspecialchars($record['prescribedDate']) ?></td>

                                <td><?= htmlspecialchars($record['dosageInstructions']) ?></td>

                                <td><?= htmlspecialchars((string) $record['quantity']) ?></td>

                                <td><?= htmlspecialchars((string) $record['refillCount']) ?></td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            <?php endif; ?>

        <?php endif; ?>

    </main>
</body>

</html>
