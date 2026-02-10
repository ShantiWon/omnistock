<?php
include 'db.php';
header('Content-Type: application/json');

$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : null;

if (!$user_id) {
    echo json_encode(["status" => "error", "message" => "User ID missing"]);
    exit;
}

try {
    $sql = "SELECT c.cart_id, p.product_id, p.name, p.price, p.product_image, c.qty 
            FROM cart c 
            JOIN products p ON c.product_id = p.product_id 
            WHERE c.user_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_id]);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach($data as &$row) {
        if($row['product_image']) {
            $row['product_image'] = base64_encode($row['product_image']);
        }
    }

    echo json_encode(["status" => "success", "data" => $data]);

} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>