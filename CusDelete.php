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

$stmt = $pdo->prepare("DELETE FROM customers WHERE customer_id = ?");
$stmt->execute([$customer_id]);

header("Location: customers.php");
exit;
?>
