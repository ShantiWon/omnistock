<?php
header('Content-Type: application/json');
include 'db.php';
try {
    $userId = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
    $status = isset($_GET['status']) ? trim($_GET['status']) : '';
    
    if ($userId <= 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid user ID'
        ]);
        exit;
    }
    
    $sql = "SELECT t.transact_id, t.user_id, t.total_amount, t.status, t.created_at 
            FROM transactions t 
            WHERE t.user_id = :user_id";
    
    if (!empty($status)) {
        $sql .= " AND t.status = :status";
    }
    
    $sql .= " ORDER BY t.created_at DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
    
    if (!empty($status)) {
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);
    }
    
    $stmt->execute();
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($transactions as &$transaction) {
        $itemsStmt = $conn->prepare("
            SELECT ti.qty, p.name 
            FROM transaction_items ti 
            JOIN products p ON ti.product_id = p.product_id 
            WHERE ti.transaction_id = :transaction_id
        ");
        $itemsStmt->bindValue(':transaction_id', $transaction['transact_id'], PDO::PARAM_INT);
        $itemsStmt->execute();
        $items = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);
        
        $itemsSummary = [];
        foreach ($items as $item) {
            $itemsSummary[] = $item['name'] . ' x' . $item['qty'];
        }
        $transaction['items_summary'] = implode(', ', $itemsSummary);
    }
    
    echo json_encode([
        'status' => 'success',
        'data' => $transactions,
        'count' => count($transactions)
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>