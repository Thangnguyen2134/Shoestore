<?php
session_start();
include "config.php";
header('Content-Type: application/json');

if (isset($_POST['name'], $_POST['price'], $_POST['size'], $_POST['description'], $_POST['image'])) {
    $name = $_POST['name'];
    $price = (int)$_POST['price'];
    $size = $_POST['size'];
    $description = $_POST['description'];
    $image = $_POST['image'];

    $stmt = $conn->prepare("INSERT INTO products (name, price, size, description, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sisss", $name, $price, $size, $description, $image);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
        exit();
    } else {
        echo json_encode(['status' => 'fail']);
        exit();
    }
}
?>
