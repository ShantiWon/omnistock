<?php
header("Content-Type: application/json");
include 'db.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO users (name, email, password, is_admin) VALUES (?, ?, ?, 1)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$name, $email, $password]);

        $last_id = $conn->lastInsertId();

        echo json_encode([
            "status" => "success", 
            "message" => "Admin registration successful",
            "user_id" => $last_id
        ]);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            echo json_encode(["status" => "error", "message" => "Email already exists"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Database error"]);
        }
    }
}
?>
