<?php 
include "header.php"; 
include "config.php"; 

$id = (int) $_GET['id']; 

// Kiểm tra nếu ID hợp lệ và lấy thông tin sản phẩm từ cơ sở dữ liệu
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    echo "Sản phẩm không tồn tại.";
    exit;
}
?>

<DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi Tiết Sản Phẩm</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="product-detail-container">
    <!-- Hình ảnh sản phẩm và hình ảnh thu nhỏ -->
    <div class="product-image">
        <div class="image-main">
            <img id="main-image" src="images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>
        <div class="image-thumbnails">
            <img class="thumbnail" src="images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" onclick="changeImage(this)">
            <!-- Các hình ảnh thay thế (thumbs) -->
            <?php if ($product['image_alt1']): ?>
                <img class="thumbnail" src="images/<?php echo htmlspecialchars($product['image_alt1']); ?>" alt="Alternate image 1" onclick="changeImage(this)">
            <?php endif; ?>
            <?php if ($product['image_alt2']): ?>
                <img class="thumbnail" src="images/<?php echo htmlspecialchars($product['image_alt2']); ?>" alt="Alternate image 2" onclick="changeImage(this)">
            <?php endif; ?>
        </div>
    </div>

    <div class="product-info">
        <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>
        <p class="product-price"><?php echo number_format($product['price']); ?> đ</p>
        <p class="product-description"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>

        <form id="addToCartForm" method="POST">
            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
            <div class="size-selection">
            <p><strong>Size:</strong></p>
            <select name="size" id="size">
                <?php   
                $sizes = explode(",", $product['size']);
                foreach ($sizes as $s) {
                    $s = trim($s);
                    echo '<option value="'.$s.'">'.$s.'</option>';
                }
                ?>
            </select>
        </div>
            <button type="submit" class="btn-add-to-cart">Thêm vào giỏ</button>
        </form>
    </div>
</div>
<div id="cartPopup" class="popup">
    <div class="popup-content">
        <span id="closePopup" class="close">&times;</span>
        <h2>Đã thêm vào giỏ hàng!</h2>
        <p id="popupProductName"><?php echo htmlspecialchars($product['name']); ?></p>
        <p id="popupProductPrice">Tổng cộng: <?php echo number_format($product['price']); ?> đ</p>
        <div class="popup-actions">
            <button id="continueShoppingBtn" class="btn-continue-shopping">Tiếp tục mua sắm</button>
            <button id="viewCartBtn" class="btn-view-cart">Xem lại giỏ hàng</button>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
<script src="script.js"></script>
</body>
</html>

