
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Low Stock | Pharmacy Portal 2.0</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header>
        <h1>Low Stock</h1>
        <nav><a href="index.php">Home</a> | <a href="index.php?action=addPrescription">Add Prescription</a> | <a
                href="index.php?action=viewPrescription">View Prescriptions</a> | <a
                href="index.php?action=viewInventory">Inventory</a></nav>
    </header>

    <main>

        <h2>Low Stock Medication Report</h2>

        <p>Find medications with inventory quantities at or below the selected threshold.</p>

        <form method="get" action="index.php">

            <input type="hidden" name="action" value="lowStock">

            <label>
                Threshold
                <input type="number"
                       name="threshold"
                       min="0"
                       value="<?= htmlspecialchars((string) ($threshold ?? 10)) ?>"
                       required>
            </label>

            <button type="submit">Show</button>

        </form>

        <!-- TODO: Display results from getLowStockMedications(). -->

        <?php if (!empty($errorMessage)): ?>

            <p style="color: red;">
                <strong><?= htmlspecialchars($errorMessage) ?></strong>
            </p>

        <?php else: ?>

            <hr>

            <h2>Low Stock Results</h2>

            <p>
                <strong>Selected Threshold:</strong>
                <?= htmlspecialchars((string) $threshold) ?> units
            </p>

            <p>
                <strong>Medications Found:</strong>
                <?= htmlspecialchars((string) count($lowStockMedications)) ?>
            </p>

            <?php if (empty($lowStockMedications)): ?>

                <p style="color: green;">
                    No medications are at or below the selected threshold.
                </p>

            <?php else: ?>

                <table border="1" cellpadding="10" cellspacing="0">

                    <thead>
                        <tr>
                            <th>Medication ID</th>
                            <th>Medication Name</th>
                            <th>Dosage</th>
                            <th>Manufacturer</th>
                            <th>Quantity Available</th>
                            <th>Last Updated</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($lowStockMedications as $item): ?>

                            <?php
                                $quantity = (int) $item['quantityAvailable'];

                                if ($quantity === 0) {
                                    $status = 'Out of Stock';
                                    $color = 'red';
                                } else {
                                    $status = 'Low Stock';
                                    $color = 'darkorange';
                                }
                            ?>

                            <tr>
                                <td><?= htmlspecialchars((string) $item['medicationId']) ?></td>

                                <td><?= htmlspecialchars($item['medicationName']) ?></td>

                                <td><?= htmlspecialchars($item['dosage']) ?></td>

                                <td><?= htmlspecialchars($item['manufacturer']) ?></td>

                                <td><?= htmlspecialchars((string) $item['quantityAvailable']) ?></td>

                                <td><?= htmlspecialchars((string) $item['lastUpdated']) ?></td>

                                <td style="color: <?= htmlspecialchars($color) ?>;">
                                    <strong>
                                        <?= htmlspecialchars($status) ?>
                                    </strong>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            <?php endif; ?>

        <?php endif; ?>

        <p>
            <a href="index.php?action=viewInventory">View Full Inventory</a>
        </p>

    </main>
</body>

</html>
