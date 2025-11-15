<?php
require 'connection.php';

// Fetch all cars with brand name
$stmt = $pdo->query("
    SELECT cars.car_id, cars.brand_id, cars.model, cars.year, cars.price, cars.status, brands.brand_name
    FROM cars
    JOIN brands ON cars.brand_id = brands.brand_id
    ORDER BY cars.car_id ASC
");
$cars = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Cars</title>
    <link rel="stylesheet" href="brands.css">
</head>
<body>
    <h1>Manage Cars</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Brand</th>
                <th>Model</th>
                <th>Year</th>
                <th>Price</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if($cars): ?>
                <?php foreach($cars as $car): ?>
                    <tr>
                        <td><?= $car['car_id'] ?></td>
                        <td><?= htmlspecialchars($car['brand_name']) ?></td>
                        <td><?= htmlspecialchars($car['model']) ?></td>
                        <td><?= $car['year'] ?></td>
                        <td>$<?= number_format($car['price'], 2) ?></td>
                        <td><?= htmlspecialchars($car['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">No cars found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="Cadd.php" class="button">Add New Car</a>

    <div class="brand-actions">
        <form action="Cedit.php" method="get" style="display:inline-block;">
            <button type="submit" class="button edit">Edit</button>
            <input type="number" name="id" placeholder="Car ID" required>
        </form>

        <form action="Cdelete.php" method="get" style="display:inline-block;">
            <button type="submit" class="button delete" onclick="return confirm('Are you sure?')">Delete</button>
            <input type="number" name="id" placeholder="Car ID" required>
        </form>
    </div>

    <a href="index.php" class="button" style="background-color: gray; margin-bottom: 20px; display: inline-block;">Back to Dashboard</a>

</body>
</html>
