<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Thông tin cá nhân</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>
<div class="container">
    <h1>Thông tin cá nhân</h1>

    <form id="profileForm">
        <input type="text" name="fullname" placeholder="Họ và tên" required>
        <input type="email" name="email" placeholder="Email" disabled>
        <input type="tel" name="phone" placeholder="Số điện thoại">
        <input type="date" name="birthdate" placeholder="Ngày sinh">
        <select name="gender">
            <option value="">Chọn giới tính</option>
            <option value="male">Nam</option>
            <option value="female">Nữ</option>
            <option value="other">Khác</option>
        </select>
        <select name="province" id="province">
            <option value="">Chọn tỉnh/thành</option>
        </select>
        <select name="district" id="district">
            <option value="">Chọn quận/huyện</option>
        </select>
        <select name="ward" id="ward">
            <option value="">Chọn phường/xã</option>
        </select>
        <input type="text" name="address" placeholder="Địa chỉ nhận hàng">
        <button type="submit">Cập nhật</button>
    </form>
</div>

<div id="toast"></div>
<?php include 'footer.php'; ?>
<script src="script.js"></script>
</body>
</html>
