<?php
include 'config.php';
include 'includes/header.php';
?>

<h2>Sản phẩm</h2>
<div style="display:flex; flex-wrap:wrap;">
<?php
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC");
while ($row = mysqli_fetch_assoc($result)) {
    $img = !empty($row['image']) ? "uploads/{$row['image']}" : "uploads/no-image.png";
    echo "<div style='border:1px solid #ddd; padding:10px; margin:10px; width:220px;'>
        <img src='{$img}' style='width:100%; height:140px; object-fit:cover;'>
        <h3>" . htmlspecialchars($row['name']) . "</h3>
        <p>" . number_format($row['price'], 0) . " VNĐ</p>
        <a href='product.php?id={$row['id']}'>Xem chi tiết</a>
    </div>";
}
?>
</div>

<?php include 'includes/footer.php'; ?>