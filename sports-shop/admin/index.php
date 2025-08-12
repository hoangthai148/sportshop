<?php
include '../config.php';
if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../includes/header.php';
echo "<h2>Quản lý sản phẩm</h2>";
echo "<a href='add_product.php'>Thêm sản phẩm</a><br><br>";
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC");
while ($row = mysqli_fetch_assoc($result)) {
    echo htmlspecialchars($row['name']) . " - " . number_format($row['price']) . " VNĐ | 
    <a href='edit_product.php?id={$row['id']}'>Sửa</a> | 
    <a href='delete_product.php?id={$row['id']}'>Xóa</a><br>";
}
include '../includes/footer.php';