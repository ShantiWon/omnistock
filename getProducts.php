<?php
header("Content-Type: application/json");
include 'db.php'; 

try {
    $sql = "SELECT product_id, name, price, description, stock_qty, product_image FROM products";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    
    $products = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        if ($row['product_image'] != null) {
            $row['product_image'] = base64_encode($row['product_image']);
        }
        
        $products[] = $row;
    }

    echo json_encode([
        "status" => "success",
        "data" => $products
    ]);

} catch (PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Database error: " . $e->getMessage()
    ]);
}
?>