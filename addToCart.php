<?php
include 'db.php';
header("Content-Type: application/json");

$user_id = $_POST['user_id'];
$product_id = $_POST['product_id'];

try {
    $check = $conn->prepare("SELECT cart_id FROM cart WHERE user_id = ? AND product_id = ?");
    $check->execute([$user_id, $product_id]);
    
    if ($check->rowCount() > 0) {
        $sql = "UPDATE cart SET qty = qty + 1 WHERE user_id = ? AND product_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$user_id, $product_id]);
    } else {
        $sql = "INSERT INTO cart (user_id, product_id, qty) VALUES (?, ?, 1)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$user_id, $product_id]);
    }

    echo json_encode(["status" => "success", "message" => "Added to cart"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>