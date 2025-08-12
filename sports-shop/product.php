<?php
include 'config.php';
include 'includes/header.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { echo "<p>Sản phẩm không hợp lệ.</p>"; include 'includes/footer.php'; exit; }

$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($res);

if (!$product) { echo "<p>Sản phẩm không tồn tại.</p>"; include 'includes/footer.php'; exit; }
?>

<h2><?= htmlspecialchars($product['name']) ?></h2>
<img src="uploads/<?= htmlspecialchars($product['image']) ?>" width="300" alt="">
<p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
<p>Giá: <?= number_format($product['price'],0) ?> VNĐ</p>
<a href="cart.php?action=add&id=<?= $product['id'] ?>">Thêm vào giỏ</a>

<?php include 'includes/footer.php'; ?>