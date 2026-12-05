
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Medication Inventory | Pharmacy Portal 2.0</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
<body>
    <header><h1>Medication Inventory</h1>
        <nav>
            <a href="index.php">Home</a> 
            | <a href="index.php?action=addPrescription">Add Prescription</a> 
            | <a href="index.php?action=viewPrescription">View Prescriptions</a> 
            | <a href="index.php?action=viewInventory">Inventory</a>
        </nav>
    </header>
    <main>
        <?php /* TODO: controller passes $inventory rows from medicationInventory(). */ ?>

        <!-- TODO: Display MedicationInventoryView rows in a table. Escape every displayed value. -->

        <h2>Current Medication Inventory</h2>

        <p>View available medications and their current stock levels.</p>

        <?php if (empty($inventory)): ?>

            <p>No medication inventory records found.</p>

        <?php else: ?>

            <p>
                Total medications:
                <?= htmlspecialchars((string) count($inventory)) ?>
            </p>

            <table border="1" cellpadding="10" cellspacing="0">
                <thead>
                    <tr>
                        <th>Medication ID</th>
                        <th>Medication Name</th>
                        <th>Dosage</th>
                        <th>Manufacturer</th>
                        <th>Quantity Available</th>
                        <th>Last Updated</th>
                        <th>Stock Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($inventory as $item): ?>

                        <?php
                            $quantity = (int) $item['quantityAvailable'];

                            if ($quantity === 0) {
                                $status = 'Out of Stock';
                                $color = 'red';
                            } elseif ($quantity <= 10) {
                                $status = 'Low Stock';
                                $color = 'darkorange';
                            } else {
                                $status = 'In Stock';
                                $color = 'green';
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

        <p>
            <a href="index.php?action=lowStock">View Low Stock Report</a>
            |
            <a href="index.php?action=processSale">Process a Sale</a>
        </p>

    </main>
</body>
</html>
