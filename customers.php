<?php
require 'connection.php';

$stmt = $pdo->query("SELECT * FROM customers ORDER BY customer_id ASC");
$customers = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Customers</title>
    <link rel="stylesheet" href="brands.css">
</head>
<body>
    <h1>Manage Customers</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Phone</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <?php if($customers): ?>
                <?php foreach($customers as $c): ?>
                    <tr>
                        <td><?= $c['customer_id'] ?></td>
                        <td><?= htmlspecialchars($c['firstname']) ?></td>
                        <td><?= htmlspecialchars($c['lastname']) ?></td>
                        <td><?= htmlspecialchars($c['phone']) ?></td>
                        <td><?= htmlspecialchars($c['email']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No customers found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="CusAdd.php" class="button">Add New Customer</a>

    <div class="brand-actions">
        <form action="CusEdit.php" method="get" style="display:inline-block;">
            <button type="submit" class="button edit">Edit</button>
            <input type="number" name="id" placeholder="Customer ID" required>
        </form>

        <form action="CusDelete.php" method="get" style="display:inline-block;">
            <button type="submit" class="button delete" onclick="return confirm('Are you sure?')">Delete</button>
            <input type="number" name="id" placeholder="Customer ID" required>
        </form>
    </div>
    <a href="index.php" class="button" style="background-color: gray; margin-bottom: 20px; display: inline-block;">Back to Dashboard</a>

</body>
</html>
