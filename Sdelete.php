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

$stmt = $pdo->prepare("DELETE FROM sales WHERE sale_id = ?");
$stmt->execute([$sale_id]);

header("Location: sales.php");
exit;
?>
