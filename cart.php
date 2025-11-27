<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    echo "Bạn cần đăng nhập để xem giỏ hàng.";
    exit;
}

$userId = $_SESSION['user_id'];

// Lấy sản phẩm trong giỏ
$stmt = $conn->prepare("
    SELECT ci.*, p.name, p.price, p.image 
    FROM cart ci 
    JOIN products p ON ci.product_id = p.id 
    WHERE ci.user_id = ?
");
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

// Số dòng sản phẩm
$cartItemCount = count($cartItems);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Giỏ hàng</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<div class="cart-wrapper">
<?php if(count($cartItems) == 0): ?>
    <div class="cart-empty-container">
        <h1 class="empty-title">TÚI CỦA BẠN TRỐNG</h1>
        <p class="empty-sub">Once you add something to your bag – it will appear here.</p>
        <a href="index.php" class="empty-btn">GET STARTED →</a>
    </div>
<?php else: ?>
    <h1 class="cart-title">GIỎ HÀNG CỦA BẠN (<span id="cart-count"><?php echo $cartItemCount; ?></span> sản phẩm)</h1>

    <div class="cart-layout">
        <div class="cart-left">
            <?php foreach($cartItems as $item): ?>
            <div class="cart-item-box" data-cart-id="<?php echo $item['cart_id']; ?>">
                <div class="cart-item-img">
                    <img src="images/<?php echo $item['image']; ?>">
                </div>
                <div class="cart-item-info">
                    <h3 class="item-name"><?php echo $item['name']; ?></h3>
                    <p class="item-price" data-price="<?php echo $item['price']; ?>"><?php echo number_format($item['price']); ?>đ</p>
                    <div class="item-qty-box">
                        <label>Số lượng:</label>
                        <select class="item-qty" data-cart-id="<?php echo $item['cart_id']; ?>">
                            <?php for($i=1; $i<=10; $i++): ?>
                                <option value="<?php echo $i; ?>" <?php if($i==$item['quantity']) echo "selected"; ?>><?php echo $i; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <a href="#" class="remove-link" data-cart-id="<?php echo $item['cart_id']; ?>">Xóa</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="cart-summary-box">
            <h3 class="summary-title">TÓM TẮT ĐƠN HÀNG</h3>
            <div class="row">
                <span>Sản phẩm</span>
                <span id="total-price"><?php echo number_format($productTotal); ?>đ</span>
            </div>
            <div class="row">
                <span>Giao hàng</span>
                <span id="shipping-fee"><?php echo number_format($shippingFee); ?>đ</span>
            </div>
            <div class="row discount">
                <span>Giảm giá 15%</span>
                <span id="total-discount">-<?php echo number_format($discount); ?>đ</span>
            </div>
            <div class="row total">
                <span>Tổng</span>
                <span id="final-total"><?php echo number_format($finalTotal); ?>đ</span>
            </div>
            <a href="checkout.php" class="checkout-btn">THANH TOÁN →</a>
        </div>
    </div>
<?php endif; ?>
</div>
<?php include 'footer.php'; ?>
<script src="script.js"></script>
</body>
</html>
