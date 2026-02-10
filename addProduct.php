<?php
include 'db.php';
$name = $_POST['name'];
$price = $_POST['price'];
$stock = $_POST['stock'];
$desc = $_POST['description'];
$image = $_POST['image'];

$imageData = base64_decode($image);

$sql = "INSERT INTO products (name, price, stock_qty, description, product_image) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->execute([$name, $price, $stock, $desc, $imageData]);
?>