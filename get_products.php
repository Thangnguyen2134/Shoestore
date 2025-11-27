<?php
session_start();
include "config.php";
header('Content-Type: application/json');
$result = $conn->query("SELECT * FROM products");
$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}
echo json_encode($products);
exit();
?>
