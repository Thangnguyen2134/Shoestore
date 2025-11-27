<?php
session_start();
include "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status'=>'error','msg'=>'Bạn cần đăng nhập.']);
    exit;
}

$userId = $_SESSION['user_id'];
$cartId = $_POST['cart_id'];
$quantity = $_POST['quantity'];

if(!is_numeric($quantity) || $quantity<=0){
    echo json_encode(['status'=>'error','msg'=>'Số lượng không hợp lệ']);
    exit;
}

$stmt = $conn->prepare("UPDATE cart SET quantity=? WHERE cart_id=? AND user_id=?");
$stmt->bind_param("iii",$quantity,$cartId,$userId);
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
