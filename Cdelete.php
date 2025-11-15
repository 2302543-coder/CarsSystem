<?php
require 'connection.php';
if (!isset($_GET['id']) || empty($_GET['id'])) die("Car ID is missing.");
$id = (int)$_GET['id'];
$stmt = $pdo->prepare("DELETE FROM cars WHERE car_id = ?");
$stmt->execute([$id]);
header("Location: cars.php");
exit;
?>
