<?php
require 'connection.php';

$customers = $pdo->query("SELECT * FROM customers ORDER BY firstname ASC")->fetchAll();
$cars = $pdo->query("SELECT * FROM cars ORDER BY model ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = $_POST['customer_id'];
    $car_id = $_POST['car_id'];
    $sale_price = $_POST['sale_price'];

    if (empty($customer_id) || empty($car_id) || empty($sale_price)) {
        $error = "All fields are required.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO sales (customer_id, car_id, sale_price) VALUES (?, ?, ?)");
        $stmt->execute([$customer_id, $car_id, $sale_price]);
        header("Location: sales.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Sale</title>
    <link rel="stylesheet" href="brands.css">
</head>
<body>
    <h1>Add Sale</h1>

    <?php if (isset($error)) : ?>
        <p style="color:red; text-align:center;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form action="" method="post" style="text-align:center; margin-top:20px;">
        <label for="customer_id">Customer:</label>
        <select name="customer_id" id="customer_id" required>
            <option value="">Select Customer</option>
            <?php foreach ($customers as $c): ?>
                <option value="<?= $c['customer_id'] ?>"><?= htmlspecialchars($c['firstname'].' '.$c['lastname']) ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label for="car_id">Car:</label>
        <select name="car_id" id="car_id" required>
            <option value="">Select Car</option>
            <?php foreach ($cars as $car): ?>
                <option value="<?= $car['car_id'] ?>"><?= htmlspecialchars($car['model']) ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label for="sale_price">Sale Price:</label>
        <input type="number" name="sale_price" id="sale_price" step="0.01" required><br><br>

        <button type="submit" class="button">Add Sale</button>
        <a href="sales.php" class="button" style="background-color: gray;">Cancel</a>
    </form>
</body>
</html>
