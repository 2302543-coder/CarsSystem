<?php
require 'connection.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Customer ID is missing.");
}

$customer_id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM customers WHERE customer_id = ?");
$stmt->execute([$customer_id]);
$customer = $stmt->fetch();

if (!$customer) {
    die("Customer not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);

    if (empty($firstname) || empty($lastname) || empty($phone)) {
        $error = "First name, last name, and phone are required.";
    } else {
        $stmt = $pdo->prepare("UPDATE customers SET firstname = ?, lastname = ?, phone = ?, email = ? WHERE customer_id = ?");
        $stmt->execute([$firstname, $lastname, $phone, $email, $customer_id]);
        header("Location: customers.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Customer</title>
    <link rel="stylesheet" href="brands.css">
</head>
<body>
    <h1>Edit Customer</h1>

    <?php if (isset($error)): ?>
        <p style="color:red; text-align:center;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form action="" method="post" style="text-align:center; margin-top:20px;">
        <input type="text" name="firstname" value="<?= htmlspecialchars($customer['firstname']) ?>" placeholder="First Name" required><br><br>
        <input type="text" name="lastname" value="<?= htmlspecialchars($customer['lastname']) ?>" placeholder="Last Name" required><br><br>
        <input type="text" name="phone" value="<?= htmlspecialchars($customer['phone']) ?>" placeholder="Phone" required><br><br>
        <input type="email" name="email" value="<?= htmlspecialchars($customer['email']) ?>" placeholder="Email"><br><br>
        <button type="submit" class="button edit">Save Changes</button>
        <a href="customers.php" class="button" style="background-color: gray;">Cancel</a>
    </form>

</body>
</html>
