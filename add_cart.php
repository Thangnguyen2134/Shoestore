<?php
session_start();
include "config.php";

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
    'status' => 'error',
    'message' => 'Bạn cần đăng nhập để thêm sản phẩm vào giỏ.'
    ]);
    exit;
}

$userId = $_SESSION['user_id'];

if (isset($_POST['id']) && isset($_POST['size'])) {
    $productId = (int)$_POST['id'];
    $size = $_POST['size'];

    // Kiểm tra sản phẩm có tồn tại
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if ($product) {
        // Kiểm tra sản phẩm + size đã có trong giỏ chưa
        $check = $conn->prepare("SELECT cart_id, quantity FROM cart WHERE user_id = ? AND product_id = ? AND size = ?");
        $check->bind_param("iis", $userId, $productId, $size);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            // Nếu có → tăng số lượng
            $row = $result->fetch_assoc();
            $newQty = $row['quantity'] + 1;

            $update = $conn->prepare("UPDATE cart SET quantity = ? WHERE cart_id = ?");
            $update->bind_param("ii", $newQty, $row['cart_id']);
            $update->execute();
        } else {
            // Nếu chưa có → thêm mới
            $insert = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity, size) VALUES (?, ?, 1, ?)");
            $insert->bind_param("iis", $userId, $productId, $size);
            $insert->execute();
        }
    }

    echo json_encode([
        'status' => 'success',
        'name' => $product['name'],
        'price' => number_format($product['price']),
        'message' => 'Đã thêm sản phẩm vào giỏ hàng.'
    ]);
    exit;
}
?>
