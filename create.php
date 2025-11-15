<?php
require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand_name = trim($_POST['brand_name']);

    if (empty($brand_name)) {
        $error = "Brand name cannot be empty.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO brands (brand_name) VALUES (?)");
        $stmt->execute([$brand_name]);

        header("Location: brands.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add New Brand</title>
    <link rel="stylesheet" href="brands.css">
</head>
<body>
    <h1>Add New Brand</h1>

    <?php if (isset($error)) : ?>
        <p style="color:red; text-align:center;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form action="" method="post" style="text-align:center; margin-top:20px;">
        <label for="brand_name">Brand Name:</label>
        <input type="text" name="brand_name" id="brand_name" required>
        <br><br>
        <button type="submit" class="button">Add Brand</button>
        <a href="brands.php" class="button" style="background-color: gray;">Cancel</a>
    </form>

</body>
</html>
