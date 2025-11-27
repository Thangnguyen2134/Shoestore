<?php
session_start();
include "config.php";

// Kiểm tra admin
if (!isset($_SESSION['admin_logged_in'])) {
    echo json_encode(['status' => 'error', 'message' => 'Chưa đăng nhập']);
    exit;
}

// Lấy action từ AJAX
$action = $_POST['action'] ?? '';

if ($action === 'read') {
    $res = $conn->query("SELECT * FROM products ORDER BY id DESC");
    $products = [];
    while ($row = $res->fetch_assoc()) {
        $products[] = $row;
    }
    echo json_encode($products);
    exit;
}

if ($action === 'create') {
    $stmt = $conn->prepare("INSERT INTO products (name, price, size, image, image_alt1, image_alt2, description) VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param("sisssss", $_POST['name'], $_POST['price'], $_POST['size'], $_POST['image'], $_POST['image_alt1'], $_POST['image_alt2'], $_POST['description']);
    if ($stmt->execute()) {
        echo json_encode(['status'=>'success']);
    } else {
        echo json_encode(['status'=>'error']);
    }
    exit;
}

if ($action === 'update') {
    $stmt = $conn->prepare("UPDATE products SET name=?, price=?, size=?, image=?, image_alt1=?, image_alt2=?, description=? WHERE id=?");
    $stmt->bind_param("sisssssi", $_POST['name'], $_POST['price'], $_POST['size'], $_POST['image'], $_POST['image_alt1'], $_POST['image_alt2'], $_POST['description'], $_POST['id']);
    if ($stmt->execute()) echo json_encode(['status'=>'success']);
    else echo json_encode(['status'=>'error']);
    exit;
}

if ($action === 'delete') {
    $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
    $stmt->bind_param("i", $_POST['id']);
    if ($stmt->execute()) echo json_encode(['status'=>'success']);
    else echo json_encode(['status'=>'error']);
    exit;
}
?>
