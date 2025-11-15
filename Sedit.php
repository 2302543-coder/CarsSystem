<?php
require 'connection.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Sale ID is missing.");
}

$sale_id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM sales WHERE sale_id = ?");
$stmt->execute([$sale_id]);
$sale = $stmt->fetch();

if (!$sale) {
    die("Sale not found.");
}

$customers = $pdo->query("SELECT * FROM customers ORDER BY firstname ASC")->fetchAll();
$cars = $pdo->query("SELECT * FROM cars ORDER BY model ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = $_POST['customer_id'];
    $car_id = $_POST['car_id'];
    $sale_price = $_POST['sale_price'];

    if (empty($customer_id) || empty($car_id) || empty($sale_price)) {
        $error = "All fields are required.";
    } else {
        $stmt = $pdo->prepare("UPDATE sales SET customer_id = ?, car_id = ?, sale_price = ? WHERE sale_id = ?");
        $stmt->execute([$customer_id, $car_id, $sale_price, $sale_id]);

        header("Location: sales.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Sale</title>
    <link rel="stylesheet" href="brands.css">
</head>
<body>
    <h1>Edit Sale</h1>

    <?php if (isset($error)) : ?>
        <p style="color:red; text-align:center;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form action="" method="post" style="text-align:center; margin-top:20px;">
        <label for="customer_id">Customer:</label>
        <select name="customer_id" id="customer_id" required>
            <?php foreach ($customers as $c): ?>
                <option value="<?= $c['customer_id'] ?>" <?= $c['customer_id']==$sale['customer_id']?'selected':'' ?>>
                    <?= htmlspecialchars($c['firstname'].' '.$c['lastname']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label for="car_id">Car:</label>
        <select name="car_id" id="car_id" required>
            <?php foreach ($cars as $car): ?>
                <option value="<?= $car['car_id'] ?>" <?= $car['car_id']==$sale['car_id']?'selected':'' ?>>
                    <?= htmlspecialchars($car['model']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label for="sale_price">Sale Price:</label>
        <input type="number" name="sale_price" id="sale_price" step="0.01" value="<?= $sale['sale_price'] ?>" required><br><br>

        <button type="submit" class="button edit">Save Changes</button>
        <a href="sales.php" class="button" style="background-color: gray;">Cancel</a>
    </form>

</body>
</html>
