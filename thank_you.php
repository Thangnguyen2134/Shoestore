<?php
session_start();

// Kiểm tra nếu người dùng đã thanh toán thành công
if (!isset($_SESSION['payment_status']) || $_SESSION['payment_status'] !== 'success') {
    header('Location: index.php');  // Điều hướng về trang chính nếu không có thông tin thanh toán
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh Toán Thành Công - ShoeStore</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="thank-you-container">
        <div class="thank-you-message">
            <h1>Cảm ơn bạn đã mua sắm tại ShoeStore!</h1>
            <p>Thanh toán của bạn đã được xử lý thành công. Hàng của bạn sẽ được vận chuyển trong 2-3 ngày tới.</p>
        </div>

        <div class="order-details">
            <h2>Thông tin đơn hàng</h2>
            <div class="order-summary">
                <div class="summary-row">
                    <span>Họ và tên:</span>
                    <span><?php echo $_SESSION['full_name']; ?></span>
                </div>
                <div class="summary-row">
                    <span>Email:</span>
                    <span><?php echo $_SESSION['email']; ?></span>
                </div>
                <div class="summary-row">
                    <span>Địa chỉ:</span>
                    <span><?php echo $_SESSION['address']; ?></span>
                </div>
                <div class="summary-row">
                    <span>Số điện thoại:</span>
                    <span><?php echo $_SESSION['phone']; ?></span>
                </div>
                <div class="summary-row">
                    <span>Phương thức thanh toán:</span>
                    <span><?php echo $_SESSION['payment_method'] === 'bank_transfer' ? 'Chuyển khoản' : 'Thanh toán khi nhận hàng'; ?></span>
                </div>
                <div class="summary-row">
                    <span>Tổng tiền:</span>
                    <span><?php echo number_format($_SESSION['final_total']); ?>đ</span>
                </div>
            </div>
        </div>

        <div class="continue-shopping">
            <a href="index.php" class="continue-btn">Tiếp tục mua sắm</a>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>
