<?php
header("Content-Type: application/json");
include 'db.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['user_id']) && !empty($_POST['address'])) {
        $user_id = $_POST['user_id'];
        $address = $_POST['address'];

        try {
            $sql = "UPDATE users SET address = ? WHERE user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$address, $user_id]);

            echo json_encode(["status" => "success", "message" => "Address saved successfully"]);
        } catch (PDOException $e) {
            echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Missing user ID or address"]);
    }
}
?>