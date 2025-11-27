<head>
<link rel="stylesheet" href="style.css">
</head>
<?php include "config.php"; ?>

<h2 class="product-title">Danh sách sản phẩm</h2>

<div class="product-list">
<?php
$result = $conn->query("SELECT * FROM products");
while($row = $result->fetch_assoc()):
?>
    <div class="product-card">
        <div class="product-image">
            <img src="<?php echo $row['image'] ? 'images/'.urlencode($row['image']) : 'https://via.placeholder.com/250'; ?>" alt="<?php echo $row['name']; ?>">
            <div class="overlay">
                <a href="product_detail.php?id=<?php echo $row['id']; ?>" class="btn">Xem chi tiết</a>
            </div>
        </div>
        <h3><?php echo $row['name']; ?></h3>
        <p><?php echo number_format($row['price']); ?> đ</p>
    </div>
<?php endwhile; ?>
</div>

