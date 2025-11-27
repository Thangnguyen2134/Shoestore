<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['user_id'];

$full_name = $_POST['full_name'];
$email = $_POST['email'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$payment_method = $_POST['payment_method'];

$stmt = $conn->prepare("SELECT ci.*, p.name, p.price 
                        FROM cart ci 
                        JOIN products p ON ci.product_id = p.id 
                        WHERE ci.user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

// Kiểm tra xem truy vấn có trả về kết quả không
if ($result === false) {
    die('Lỗi khi truy vấn giỏ hàng: ' . $stmt->error);  // In ra lỗi nếu truy vấn thất bại
}
$cartItems = [];
$productTotal = 0;  // Tổng tiền sản phẩm
while ($row = $result->fetch_assoc()) {
    $cartItems[] = $row;
    $productTotal += $row['price'] * $row['quantity'];  // Tính tổng tiền sản phẩm
}

// Phí giao hàng 
$shippingFee = 70000;

// Giảm giá 15% chỉ tính trên tổng tiền sản phẩm
$discount = $productTotal * 0.15;

// Tổng tiền cuối (sau khi trừ giảm giá và cộng phí giao hàng)
$finalTotal = $productTotal - $discount + $shippingFee;

$stmt = $conn->prepare("INSERT INTO payments (user_id, full_name, email, address, phone, payment_method, total_price, shipping_fee, discount, final_total, payment_status) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
$stmt->bind_param("isssssdssd", $userId, $full_name, $email, $address, $phone, $payment_method, $productTotal, $shippingFee, $discount, $finalTotal);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    $_SESSION['payment_status'] = 'success';
    $_SESSION['full_name'] = $full_name;
    $_SESSION['email'] = $email;
    $_SESSION['address'] = $address;
    $_SESSION['phone'] = $phone;
    $_SESSION['payment_method'] = $payment_method;
    $_SESSION['final_total'] = $finalTotal;

    header('Location: thank_you.php');
    exit();
} else {
    echo "Thanh toán thất bại. Vui lòng thử lại!";
}
?>
