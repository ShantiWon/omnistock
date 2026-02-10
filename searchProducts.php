<?php
header('Content-Type: application/json');
include 'db.php';

if (!isset($_GET['query'])) {
    echo json_encode(['status' => 'error', 'message' => 'No query parameter']);
    exit;
}

try {
    $query = urldecode(trim($_GET['query']));
    
    if (strlen($query) < 1) {
        echo json_encode(['status' => 'error', 'message' => 'Empty query']);
        exit;
    }
    
    $searchQuery = '%' . $query . '%';
    
    $sql = "SELECT product_id, name, price, product_image, description, stock_qty 
            FROM products 
            WHERE name LIKE :search OR description LIKE :search 
            ORDER BY name ASC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':search', $searchQuery, PDO::PARAM_STR);
    $stmt->execute();
    
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($results as &$product) {
        if (isset($product['product_image']) && !empty($product['product_image'])) {
            if (!preg_match('/^[a-zA-Z0-9\/+]*={0,2}$/', $product['product_image'])) {
                $product['product_image'] = base64_encode($product['product_image']);
            }
        }
    }
    
    echo json_encode([
        'status' => 'success',
        'data' => $results,
        'count' => count($results)
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Query failed: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>