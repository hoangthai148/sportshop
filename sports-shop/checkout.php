<?php
include 'config.php';
include 'includes/header.php';

if (empty($_SESSION['user'])) {
    echo "<p>Bạn cần đăng nhập để thanh toán. <a href='login.php'>Đăng nhập</a></p>";
    include 'includes/footer.php'; exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_SESSION['cart'])) { echo "<p>Giỏ hàng trống.</p>"; include 'includes/footer.php'; exit; }
    $user_id = $_SESSION['user']['id'];
    $total = 0;
    foreach ($_SESSION['cart'] as $pid => $qty) {
        $stmt = mysqli_prepare($conn, "SELECT price FROM products WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $pid);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $p = mysqli_fetch_assoc($res);
        $total += ($p['price'] * $qty);
    }
    $stmt = mysqli_prepare($conn, "INSERT INTO orders (user_id, total) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "id", $user_id, $total);
    mysqli_stmt_execute($stmt);
    $order_id = mysqli_insert_id($conn);
    foreach ($_SESSION['cart'] as $pid => $qty) {
        $stmt = mysqli_prepare($conn, "INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iii", $order_id, $pid, $qty);
        mysqli_stmt_execute($stmt);
    }
    unset($_SESSION['cart']);
    echo "<p>Đặt hàng thành công! Mã đơn: $order_id</p>";
    include 'includes/footer.php'; exit;
}

?>

<h2>Thanh toán</h2>
<form method="post">
    <p>Xác nhận thanh toán (giả lập)</p>
    <button type="submit">Xác nhận</button>
</form>

<?php include 'includes/footer.php'; ?>