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

$stmt = $pdo->prepare("DELETE FROM brands WHERE brand_id = ?");
$stmt->execute([$brand_id]);

header("Location: brands.php");
exit;
