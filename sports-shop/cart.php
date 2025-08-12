<?php
include 'config.php';
include 'includes/header.php';

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

$action = $_GET['action'] ?? '';
$id = intval($_GET['id'] ?? 0);

if ($action === 'add' && $id > 0) {
    if (!isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id] = 0;
    $_SESSION['cart'][$id]++;
    header("Location: cart.php");
    exit;
}

echo "<h2>Giỏ hàng</h2>";
if (empty($_SESSION['cart'])) {
    echo "<p>Giỏ hàng trống.</p>";
} else {
    $total = 0;
    echo "<ul>";
    foreach ($_SESSION['cart'] as $pid => $qty) {
        $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $pid);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $p = mysqli_fetch_assoc($res);
        if (!$p) continue;
        $line = $p['price'] * $qty;
        $total += $line;
        echo "<li>" . htmlspecialchars($p['name']) . " - $qty x " . number_format($p['price']) . " VNĐ</li>";
    }
    echo "</ul>";
    echo "<h3>Tổng: " . number_format($total) . " VNĐ</h3>";
    echo "<a href='checkout.php'>Thanh toán</a>";
}

include 'includes/footer.php';