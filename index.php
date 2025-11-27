<?php
session_start();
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
<?php include 'header.php'; ?>
<!-- SLIDER -->
<section class="slider">
    <div class="slide active">
        <img src="images/-top-sneaker-01-1513917300269-1140x600w.jpg" alt="slide 1">
        <div class="text-box">
            <h1>SHOESTORE</h1>
            <p>Chào mừng bạn đến với ShoeStore – nơi mang đến những đôi giày phong cách và chất lượng nhất.</p>
        </div>
    </div>

    <div class="slide">
        <img src="images/—Slidesdocs—Đối tượng 3d của giày_de3e682356.jpg" alt="slide 2">
        <div class="text-box">
            <h1>BỘ SƯU TẬP MỚI</h1>
            <p>Khám phá những mẫu giày mới nhất dành cho bạn.</p>
        </div>
    </div>

    <div class="slide">
        <img src="images/giay_da_bong_dep_nhat__2__9ffc416444014229af65d93fd298af17.jpg" alt="slide 3">
        <div class="text-box">
            <h1>ƯU ĐÃI ĐẶC BIỆT</h1>
            <p>Giảm giá lên đến 40% cho các mẫu sneaker hot nhất.</p>
        </div>
    </div>

    <div class="dots">
        <span class="dot active"></span>
        <span class="dot"></span>
        <span class="dot"></span>
    </div>
</section>

<!-- POPUP MODAL -->
<div id="auth-modal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>

        <!-- ĐĂNG NHẬP -->
        <div id="login" class="auth-box active">
            <h2 class="auth-title">Đăng Nhập</h2>
            <form id="loginForm">
                <label>Email hoặc tên tài khoản *</label>
                <input type="text" name="username" required>
                <label>Mật khẩu *</label>
                <input type="password" name="password" required>
                <button type="submit" class="submit-btn">Đăng Nhập</button>
                <p id="loginError" style="color:red;"></p>
            </form>
            <p class="switch-text">
                Chưa có tài khoản? 
                <a href="#" id="switch-to-register">Đăng ký</a>
            </p>
        </div>
                <!-- ĐĂNG KÝ -->
        <div id="register" class="auth-box">
            <h2 class="auth-title">Đăng Ký</h2>
            <form id="registerForm">
                <label>Địa chỉ Email *</label>
                <input type="email" name="email" required>
                <label>Tên tài khoản *</label>
                <input type="text" name="username" required>
                <label>Mật khẩu *</label>
                <input type="password" name="password" required>
                <button type="submit" class="submit-btn">Đăng Ký</button>
                <p id="registerError" style="color:red;"></p>
            </form>
            <p class="switch-text">
                Đã có tài khoản? 
                <a href="#" id="switch-to-login">Đăng nhập</a>
            </p>
        </div>
    </div>
</div>
<div id="toast" class="toast">
    <span id="toastMessage"></span>
    <span class="close-toast" id="closeToast">&times;</span>
</div>
<?php include 'products.php'; ?>
<?php include 'footer.php'; ?>
<script src="script.js"></script>
</body>
</html>
