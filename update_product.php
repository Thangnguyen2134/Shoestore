<?php
session_start();
include "config.php";
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['id'], $data['name'], $data['price'], $data['size'], $data['description'], $data['image'])) {
    $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, size = ?, description = ?, image = ? WHERE id = ?");
    $stmt->bind_param("sisssi", $data['name'], $data['price'], $data['size'], $data['description'], $data['image'], $data['id']);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
        exit();
    } else {
        echo json_encode(['status' => 'fail']);
        exit();
    }
}
?>
