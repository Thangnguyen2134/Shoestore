<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['user_id'];

// Lấy thông tin giỏ hàng từ cơ sở dữ liệu
$stmt = $conn->prepare("SELECT ci.*, p.name, p.price 
                        FROM cart ci 
                        JOIN products p ON ci.product_id = p.id 
                        WHERE ci.user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$cartItems = [];
$productTotal = 0;
while ($row = $result->fetch_assoc()) {
    $cartItems[] = $row;
    $productTotal += $row['price'] * $row['quantity'];
}

$shippingFee = 70000;

$discount = $productTotal * 0.15;

$finalTotal = $productTotal - $discount + $shippingFee;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh Toán - ShoeStore</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="checkout-container">
        <div class="checkout-info">
            <h2>Thông tin thanh toán</h2>
            <form action="process_checkout.php" method="POST">
                <div class="form-group">
                    <label for="full_name">Họ và tên</label>
                    <input type="text" id="full_name" name="full_name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="address">Địa chỉ giao hàng</label>
                    <input type="text" id="address" name="address" required>
                </div>
                <div class="form-group">
                    <label for="phone">Số điện thoại</label>
                    <input type="text" id="phone" name="phone" required>
                </div>

                <h3>Phương thức thanh toán</h3>
                <div class="form-group">
                    <label for="payment_method">Chọn phương thức thanh toán</label>
                    <select id="payment_method" name="payment_method">
                        <option value="bank_transfer">Thanh toán chuyển khoản</option>
                        <option value="cash_on_delivery">Thanh toán khi nhận hàng</option>
                    </select>
                </div>

                <button type="submit" class="btn-checkout">Xác nhận thanh toán</button>
            </form>
        </div>

        <div class="checkout-summary">
            <h2>Tóm tắt đơn hàng</h2>
            <div class="summary-row">
                <span><?php echo count($cartItems); ?> sản phẩm</span>
                <span id="total-price"><?php echo number_format($productTotal); ?>đ</span>
            </div>
            <div class="summary-row">
                <span>Giao hàng</span>
                <span id="shipping-fee"><?php echo number_format($shippingFee); ?>đ</span>
            </div>
            <div class="summary-row discount">
                <span>Giảm giá</span>
                <span id="total-discount">-<?php echo number_format($discount); ?>đ</span>
            </div>
            <hr />
            <div class="summary-total">
                <span>Tổng</span>
                <span id="final-total"><?php echo number_format($finalTotal); ?>đ</span>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>
