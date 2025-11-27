<?php
session_start();
include "config.php";

header('Content-Type: application/json');
ob_clean();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status'=>'error','message'=>'Chưa đăng nhập']);
    exit();
}

$user_id = $_SESSION['user_id'];

$fullname = $_POST['fullname'] ?? '';
$phone = $_POST['phone'] ?? '';
$birthdate = $_POST['birthdate'] ?? '';
$gender = $_POST['gender'] ?? '';
$province = $_POST['province'] ?? '';
$district = $_POST['district'] ?? '';
$ward = $_POST['ward'] ?? '';
$address = $_POST['address'] ?? '';

$stmt = $conn->prepare("UPDATE users SET fullname=?, phone=?, birthdate=?, gender=?, province=?, district=?, ward=?, address=? WHERE id=?");
$stmt->bind_param("ssssssssi", $fullname, $phone, $birthdate, $gender, $province, $district, $ward, $address, $user_id);

if ($stmt->execute()) {
    echo json_encode(['status'=>'success']);
} else {
    echo json_encode(['status'=>'fail','error'=>$stmt->error]);
}
exit;
