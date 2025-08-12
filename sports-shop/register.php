<?php
include 'config.php';
include 'includes/header.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($name && $email && $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hash);
        if (mysqli_stmt_execute($stmt)) $message = "Đăng ký thành công. <a href='login.php'>Đăng nhập</a>";
        else $message = "Lỗi: " . mysqli_error($conn);
    } else $message = "Vui lòng nhập đủ thông tin.";
}
?>
<h2>Đăng ký</h2>
<p><?= $message ?></p>
<form method="post">
    Họ tên: <input type="text" name="name"><br>
    Email: <input type="email" name="email"><br>
    Mật khẩu: <input type="password" name="password"><br>
    <button type="submit">Đăng ký</button>
</form>
<?php include 'includes/footer.php'; ?>