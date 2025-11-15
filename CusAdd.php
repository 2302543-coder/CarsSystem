<?php
require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);

    if (empty($firstname) || empty($lastname) || empty($phone)) {
        $error = "First name, last name, and phone are required.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO customers (firstname, lastname, phone, email) VALUES (?, ?, ?, ?)");
        $stmt->execute([$firstname, $lastname, $phone, $email]);
        header("Location: customers.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Customer</title>
    <link rel="stylesheet" href="brands.css">
</head>
<body>
    <h1>Add New Customer</h1>

    <?php if (isset($error)): ?>
        <p style="color:red; text-align:center;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form action="" method="post" style="text-align:center; margin-top:20px;">
        <input type="text" name="firstname" placeholder="First Name" required><br><br>
        <input type="text" name="lastname" placeholder="Last Name" required><br><br>
        <input type="text" name="phone" placeholder="Phone" required><br><br>
        <input type="email" name="email" placeholder="Email"><br><br>
        <button type="submit" class="button">Add Customer</button>
        <a href="customers.php" class="button" style="background-color: gray;">Cancel</a>
    </form>
    

</body>
</html>
