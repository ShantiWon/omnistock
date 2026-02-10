<?php
include 'db.php';
header('Content-Type: application/json');

$cart_id = $_POST['cart_id'];
$action = $_POST['action']; 

try {
    if ($action == 'increase') {
        $sql = "UPDATE cart SET qty = qty + 1 WHERE cart_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$cart_id]);
    } else if ($action == 'decrease') {
        $sql = "UPDATE cart SET qty = qty - 1 WHERE cart_id = ? AND qty > 1";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$cart_id]);
    } else if ($action == 'delete') {
        $sql = "DELETE FROM cart WHERE cart_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$cart_id]);
    }

    echo json_encode(["status" => "success"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>