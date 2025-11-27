<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShoeStore</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo">SHOESTORE</div>

    <nav>
        <ul class="menu">

            <li><a href="index.php">Trang chủ</a></li>

            <li class="cart-item">
                <a href="cart.php">Giỏ hàng</a>
                <?php if (!empty($_SESSION['cart'])): ?>
                    <span class="cart-count"><?= count($_SESSION['cart']); ?></span>
                <?php endif; ?>
            </li>

            <li><a href="about.php">Giới thiệu</a></li>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <li><a href="admin.php">Quản trị sản phẩm</a></li>
            <li><a href="dashboard.php">Dashboard</a></li>
            <?php endif; ?>

            <!-- ĐÃ ĐĂNG NHẬP -->
            <?php if (!empty($_SESSION['user_id'])): ?>
                <li class="dropdown">
                    <a href="#" class="dropbtn">
                        <?= htmlspecialchars($_SESSION['username']); ?> &#9662;
                    </a>

                    <div class="dropdown-content">
                        <a href="profile.php">Thông tin cá nhân</a>
                        <a href="logout.php">Đăng xuất</a>
                    </div>
                </li>

            <!-- CHƯA ĐĂNG NHẬP -->
            <?php else: ?>
                <li id="menu-auth">
                    <a href="javascript:void(0);" id="open-auth">Đăng nhập / Đăng ký</a>
                </li>
            <?php endif; ?>

        </ul>
    </nav>
</header>

</body>
</html>
