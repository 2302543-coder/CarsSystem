<?php
require 'connection.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Brand ID is missing.");
}

$brand_id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM brands WHERE brand_id = ?");
$stmt->execute([$brand_id]);
$brand = $stmt->fetch();

if (!$brand) {
    die("Brand not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand_name = trim($_POST['brand_name']);

    if (empty($brand_name)) {
        $error = "Brand name cannot be empty.";
    } else {
        $stmt = $pdo->prepare("UPDATE brands SET brand_name = ? WHERE brand_id = ?");
        $stmt->execute([$brand_name, $brand_id]);

        header("Location: brands.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Brand</title>
    <link rel="stylesheet" href="brands.css">
</head>
<body>
    <h1>Edit Brand</h1>

    <?php if (isset($error)) : ?>
        <p style="color:red; text-align:center;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form action="" method="post" style="text-align:center; margin-top:20px;">
        <label for="brand_name">Brand Name:</label>
        <input type="text" name="brand_name" id="brand_name" value="<?= htmlspecialchars($brand['brand_name']) ?>" required>
        <br><br>
        <button type="submit" class="button edit">Save Changes</button>
        <a href="brands.php" class="button" style="background-color: gray;">Cancel</a>
    </form>

</body>
</html>
