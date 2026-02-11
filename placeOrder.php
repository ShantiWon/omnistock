<?php
include 'db.php';
header('Content-Type: application/json');

$user_id = isset($_POST['user_id']) ? $_POST['user_id'] : null;
$total_amount = isset($_POST['total_amount']) ? $_POST['total_amount'] : null;

$items_json = isset($_POST['items']) ? $_POST['items'] : '[]';
$items = json_decode($items_json, true);

$cart_ids_json = isset($_POST['cart_ids']) ? $_POST['cart_ids'] : '[]';
$cart_ids = json_decode($cart_ids_json, true);

if (!$user_id || !$total_amount || empty($items)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Missing required fields or empty cart'
    ]);
    exit;
}

try {
    $conn->beginTransaction();

    $stmt = $conn->prepare("
        INSERT INTO transactions (user_id, total_amount, status, created_at)
        VALUES (?, ?, 'pending', NOW())
    ");
    $stmt->execute([$user_id, $total_amount]);
    $transaction_id = $conn->lastInsertId();

    $itemStmt = $conn->prepare("
        INSERT INTO transaction_items (transaction_id, product_id, qty, price_at_purchase)
        VALUES (?, ?, ?, ?)
    ");

    $stockStmt = $conn->prepare("
        UPDATE products SET stock_qty = stock_qty - ? WHERE product_id = ?
    ");

    foreach ($items as $item) {
        $itemStmt->execute([
            $transaction_id,
            $item['product_id'],
            $item['qty'],
            $item['price']
        ]);

        $stockStmt->execute([$item['qty'], $item['product_id']]);
    }

    // Only clear cart rows that were actually ordered
    if (is_array($cart_ids) && count($cart_ids) > 0) {
        $cart_ids = array_values(array_filter($cart_ids, 'is_numeric'));
        if (count($cart_ids) > 0) {
            $placeholders = implode(',', array_fill(0, count($cart_ids), '?'));
            $clearCart = $conn->prepare("
                DELETE FROM cart WHERE user_id = ? AND cart_id IN ($placeholders)
            ");
            $clearCart->execute(array_merge([$user_id], $cart_ids));
        }
    }

    $conn->commit();

    echo json_encode([
        'status' => 'success',
        'message' => 'Order placed successfully',
        'transaction_id' => $transaction_id
    ]);
} catch (Exception $e) {
    $conn->rollBack();
    echo json_encode([
        'status' => 'error',
        'message' => 'Transaction failed: ' . $e->getMessage()
    ]);
}