<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
include "config.php";
$totalProducts = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];

$totalOrders = $conn->query("SELECT COUNT(*) as total FROM payments")->fetch_assoc()['total'];

$totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];

$totalRevenue = $conn->query("SELECT SUM(final_total) as total FROM payments")->fetch_assoc()['total'] ?? 0;

$monthlyRevenue = [];
for ($m = 1; $m <= 12; $m++) {
    $monthRevenue = $conn->query("SELECT SUM(final_total) as total FROM payments WHERE MONTH(created_at) = $m")->fetch_assoc()['total'] ?? 0;
    $monthlyRevenue[] = $monthRevenue;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="admin.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="container">
    <div class="admin-header" style="display:flex; justify-content: space-between; align-items:center; margin-bottom:20px;">
        <h1 style="text-align:center; width:100%;">Dashboard Admin</h1>
        <form method="POST">
            <a href="index.php" class="logout">← Quay lại</a>
        </form>
    </div>

    <div class="stats-cards" style="display:flex; gap:20px; flex-wrap:wrap;">
        <div class="card">Tổng sản phẩm<br><strong><?= $totalProducts ?></strong></div>
        <div class="card">Tổng đơn hàng<br><strong><?= $totalOrders ?></strong></div>
        <div class="card">Người đăng ký<br><strong><?= $totalUsers ?></strong></div>
        <div class="card">Doanh thu<br><strong><?= number_format($totalRevenue) ?> đ</strong></div>
    </div>

    <h3>Doanh thu theo tháng</h3>
    <canvas id="revenueChart" style="max-width:700px;"></canvas>
</div>
<script>
const ctx = document.getElementById('revenueChart').getContext('2d');

const monthlyData = <?= json_encode($monthlyRevenue) ?>;

new Chart(ctx, {
    type: 'line',
    data: {
        labels: [
            "Th1", "Th2", "Th3", "Th4", "Th5", "Th6",
            "Th7", "Th8", "Th9", "Th10", "Th11", "Th12"
        ],
        datasets: [{
            label: "Doanh thu (VNĐ)",
            data: monthlyData,
            borderColor: "#e60000",
            backgroundColor: "rgba(230, 0, 0, 0.2)",
            borderWidth: 3,
            tension: 0.3,
            pointBackgroundColor: "#e60000",
            pointRadius: 5
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return value.toLocaleString("vi-VN") + " đ";
                    }
                }
            }
        }
    }
});
</script>
<script src="admin.js"></script>
</body>
</html>
