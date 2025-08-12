<?php
// includes/header.php
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sports Shop</title>
    <style> /* đơn giản */ body{font-family:Arial;margin:20px;} nav a{margin-right:10px;} </style>
</head>
<body>
<header>
    <h1>Sports Shop</h1>
    <nav>
        <a href="/sports-shop/index.php">Trang chủ</a>
        <a href="/sports-shop/cart.php">Giỏ hàng</a>
        <?php if (!empty($_SESSION['user'])): ?>
            Xin chào, <?= htmlspecialchars($_SESSION['user']['name']) ?> |
            <a href="/sports-shop/logout.php">Đăng xuất</a>
            <?php if ($_SESSION['user']['role'] === 'admin'): ?> |
                <a href="/sports-shop/admin/index.php">Quản trị</a>
            <?php endif; ?>
        <?php else: ?>
            <a href="/sports-shop/login.php">Đăng nhập</a>
            <a href="/sports-shop/register.php">Đăng ký</a>
        <?php endif; ?>
    </nav>
    <hr>
</header>