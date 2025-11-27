<?php
session_start();
include 'config.php';

header("Content-Type: application/json; charset=utf-8");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Kiểm tra trùng tên tài khoản
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        echo json_encode([
            "status" => "error",
            "message" => "Tên tài khoản đã tồn tại!"
        ], JSON_UNESCAPED_UNICODE);
        exit();
    }

    // hash mật khẩu
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // Lưu DB
    $stmt = $conn->prepare("INSERT INTO users (email, username, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $email, $username, $hashed);

    if ($stmt->execute()) {
        $_SESSION['user_id'] = $stmt->insert_id;

        echo json_encode([
            "status" => "success",
            "message" => "Đăng ký thành công!"
        ], JSON_UNESCAPED_UNICODE);

    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Có lỗi xảy ra!"
        ], JSON_UNESCAPED_UNICODE);
    }

    exit();
}
?>
