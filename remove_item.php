<?php
session_start();
include "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status'=>'error','msg'=>'Bạn cần đăng nhập.']);
    exit;
}

$userId = $_SESSION['user_id'];
$cartId = $_GET['id'];

// Xoá sản phẩm
$stmt = $conn->prepare("DELETE FROM cart WHERE cart_id=? AND user_id=?");
$stmt->bind_param("ii",$cartId,$userId);
$stmt->execute();

// Lấy giỏ hàng mới
$stmt = $conn->prepare("
    SELECT ci.*, p.price 
    FROM cart ci 
    JOIN products p ON ci.product_id = p.id 
    WHERE ci.user_id=?
");
$stmt->bind_param("i",$userId);
$stmt->execute();
$result = $stmt->get_result();

$productTotal = 0;
$cartItemCount = 0;
$shippingFee = 70000;

while($row = $result->fetch_assoc()){
    $productTotal += $row['price']*$row['quantity'];
    $cartItemCount++;
}

$discount = $productTotal*0.15;
$finalTotal = $productTotal-$discount+$shippingFee;

echo json_encode([
    'status'=>'success',
    'totalPrice'=>$productTotal,
    'discount'=>$discount,
    'finalTotal'=>$finalTotal,
    'cartItemCount'=>$cartItemCount
]);
?>
