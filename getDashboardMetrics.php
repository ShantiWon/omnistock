<?php
header("Content-Type: application/json");
include 'db.php'; 

try {
    $metrics = [];

    $stmt = $conn->query("SELECT COUNT(*) as total FROM products");
    $metrics['total_products'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $stmt = $conn->query("SELECT COUNT(*) as total FROM users");
    $metrics['total_users'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $stmt = $conn->query("SELECT COUNT(*) as total FROM products WHERE stock_qty > 0 AND stock_qty <= 10");
    $metrics['low_stock'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $stmt = $conn->query("SELECT COUNT(*) as total FROM products WHERE stock_qty = 0");
    $metrics['out_of_stock'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    echo json_encode([
        "status" => "success",
        "data" => $metrics
    ]);

} catch (PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>