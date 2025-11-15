<?php
require 'connection.php';

$stmt = $pdo->query("
    SELECT sales.sale_id, customers.firstname, customers.lastname, cars.model, sales.sale_price, sales.sale_date
    FROM sales
    JOIN customers ON sales.customer_id = customers.customer_id
    JOIN cars ON sales.car_id = cars.car_id
    ORDER BY sales.sale_date DESC
");
$sales = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sales Records</title>
    <link rel="stylesheet" href="brands.css">
</head>
<body>
    <h1>Sales Records</h1>

    <table>
        <thead>
            <tr>
                <th>Sale ID</th>
                <th>Customer</th>
                <th>Car Model</th>
                <th>Sale Price</th>
                <th>Sale Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($sales): ?>
                <?php foreach($sales as $sale): ?>
                    <tr>
                        <td><?= $sale['sale_id'] ?></td>
                        <td><?= htmlspecialchars($sale['firstname'] . ' ' . $sale['lastname']) ?></td>
                        <td><?= htmlspecialchars($sale['model']) ?></td>
                        <td>$<?= number_format($sale['sale_price'], 2) ?></td>
                        <td><?= $sale['sale_date'] ?></td>
                        <td>
                            <div class="Sform">
                            <form action="Sedit.php" method="get" style="display:inline-block;">
                                <input type="hidden" name="id" value="<?= $sale['sale_id'] ?>">
                                <button type="submit" class="button edit">Edit</button>
                            </form>
                            <form action="Sdelete.php" method="get" style="display:inline-block;">
                                <input type="hidden" name="id" value="<?= $sale['sale_id'] ?>">
                                <button type="submit" class="button delete" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                            </div>
                           
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">No sales found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="Screate.php" class="button">Create New Sale</a>
    <a href="index.php" class="button" style="background-color: gray;">Back to Dashboard</a>

</body>
</html>
