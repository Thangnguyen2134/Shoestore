<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <h1>Quản trị sản phẩm</h1>
    <link rel="stylesheet" href="admin.css" />
</head>
<body>
    <div class="container">
        <div class="admin-header" style="display:flex; justify-content: space-between; align-items:center; margin-bottom:20px;">
            <a href="index.php" class="back-btn">← Quay lại</a>
        </div>

        <div class="add-product-form">
            <h3>Thêm sản phẩm</h3>
            <form id="addProductForm">
                <input class="add-form-input" type="text" name="name" placeholder="Tên sản phẩm" required />
                <input class="add-form-input" type="number" name="price" placeholder="Giá" required min="0" />
                <input class="add-form-input" type="text" name="size" placeholder="Size (vd: 38,39,40)" required />
                <textarea class="add-form-input" name="description" placeholder="Mô tả" rows="3" required></textarea>
                <input class="add-form-input" type="text" name="image" placeholder="Tên file hình" required />
                <button class="add-form-button" type="submit">Thêm sản phẩm</button>
            </form>
        </div>

        <h2>Danh sách sản phẩm</h2>
        <table id="productTable" border="1" cellspacing="0" cellpadding="8">
            <thead>
                <tr>
                    <th>ID</th><th>Tên</th><th>Giá</th><th>Size</th><th>Mô tả</th><th>Hình ảnh</th><th>Thao tác</th>
                </tr>
            </thead>
            <tbody id="productTableBody">
            </tbody>
        </table>
    </div>

    <script src="admin.js"></script>
</body>
</html>
