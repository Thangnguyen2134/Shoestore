<?php
session_start();
include 'config.php';

header("Content-Type: application/json"); // Trả về JSON

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] =$user['role'];
            echo json_encode([
                "status" => "success"
            ]);
            exit;

        } else {

            echo json_encode([
                "status" => "error",
                "message" => "Sai mật khẩu!"
            ]);
            exit;

        }

    } else {

        echo json_encode([
            "status" => "error",
            "message" => "Tên tài khoản không tồn tại!"
        ]);
        exit;

    }
}

echo json_encode([
    "status" => "error",
    "message" => "Invalid request"
]);
exit;
?>
