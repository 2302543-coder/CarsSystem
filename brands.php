<?php
require 'connection.php';

$stmt = $pdo->query("SELECT * FROM brands ORDER BY brand_name ASC");
$brands = $stmt->fetchAll();


?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Brands</title>
    <link rel="stylesheet" href="brands.css">
</head>
<body>
    <h1>Manage Brands</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Brand Name</th>
            </tr>
        </thead>
        <tbody>
            <?php if($brands): ?>
                <?php foreach($brands as $brand): ?>
                    <tr>
                        <td><?= $brand['brand_id'] ?></td>
                        <td><?= htmlspecialchars($brand['brand_name']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="2">No brands found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
     <a href="create.php" class="button">Add New Brand</a>

    <div class="brand-actions">
       
        
        <form action="edit.php" method="get" style="display:inline-block;">
            <button type="submit" class="button edit">Edit</button>
            <input type="number" name="id" placeholder="Brand ID" required>
        </form>

        <form action="delete.php" method="get" style="display:inline-block;">
            <button type="submit" class="button delete" onclick="return confirm('Are you sure?')">Delete</button>
            <input type="number" name="id" placeholder="Brand ID" required>
        </form>
    </div>
<a href="index.php" class="button" style="background-color: gray; margin-bottom: 20px; display: inline-block;">Back to Dashboard</a>

</body>
</html>
