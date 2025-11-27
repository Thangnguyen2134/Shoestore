<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giới thiệu - ShoeStore</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>
<div class="page-header">
    <div class="page-header-overlay"></div>
    <div class="page-header-content">
        <h1 class="page-title">GIỚI THIỆU</h1>

        <p class="breadcrumb">
            <a href="index.php">TRANG CHỦ</a> 
            <span>/</span>
            <span class="active">GIỚI THIỆU</span>
        </p>
    </div>
</div>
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
<!-- GIỚI THIỆU -->
<div class="about-container">
    <div class="about-row">
        
        <!-- Cột trái: hình ảnh -->
        <div class="about-left">
            <img src="images/mau-giay-new-balance.png" alt="Balance">
        </div>

        <!-- Cột phải: nội dung -->
        <div class="about-right">

            <h1>GIỚI THIỆU</h1>
            <p>Chào mừng bạn đến với ngôi nhà ShoeStore! Tại đây, mỗi một dòng chữ, mỗi chi tiết và hình ảnh đều là những bằng chứng mang dấu ấn lịch sử và đang không ngừng phát triển lớn mạnh.</p>

            <h2>SẢN PHẨM GIÀY TỐT NHẤT</h2>
            <p>Chúng tôi mang đến cho khách hàng những trải nghiệm và những sản phẩm tốt nhất</p>

            <div class="values-list">
                <div class="value-box">
                    <h3>Miễn phí giao hàng</h3>
                    <p>Tại đây, mỗi một...</p>
                </div>

                <div class="value-box">
                    <h3>Đổi trả trong 7 ngày</h3>
                    <p>Tại đây, mỗi một...</p>
                </div>

                <div class="value-box">
                    <h3>Sản phẩm mới 100%</h3>
                    <p>Tại đây, mỗi một...</p>
                </div>

                <div class="value-box">
                    <h3>Hàng chính hãng</h3>
                    <p>Tại đây, mỗi một...</p>
                </div>
            </div>

        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
<script src="script.js"></script>
</body>
</html>
