<?php
require 'connection.php';
$brands = $pdo->query("SELECT * FROM brands ORDER BY brand_name ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand_id = (int)$_POST['brand_id'];
    $model = trim($_POST['model']);
    $year = (int)$_POST['year'];
    $price = (float)$_POST['price'];
    $status = trim($_POST['status']);
    $stmt = $pdo->prepare("INSERT INTO cars (brand_id, model, year, price, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$brand_id, $model, $year, $price, $status]);
    header("Location: cars.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Add Car</title>
<link rel="stylesheet" href="brands.css">
</head>
<body>
<h1>Add Car</h1>

<form action="" method="post" style="text-align:center; margin-top:20px;">
<label for="brand_id">Brand:</label>
<select name="brand_id" id="brand_id" required>
<?php foreach ($brands as $b): ?>
<option value="<?= $b['brand_id'] ?>"><?= htmlspecialchars($b['brand_name']) ?></option>
<?php endforeach; ?>
</select><br><br>
<label for="model">Model:</label>
<input type="text" name="model" id="model" required><br><br>
<label for="year">Year:</label>
<input type="number" name="year" id="year" required><br><br>
<label for="price">Price:</label>
<input type="number" name="price" id="price" step="0.01" required><br><br>
<label for="status">Status:</label>
<input type="text" name="status" id="status" value="Available" required><br><br>
<button type="submit" class="button">Add Car</button>
<a href="cars.php" class="button" style="background-color: gray;">Cancel</a>
</form>
</body>
</html>
