<?php
include 'config.php';
include 'includes/header.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($res);
    if ($user && password_verify($password, $user['password'])) {
        // remove password from session
        unset($user['password']);
        $_SESSION['user'] = $user;
        header("Location: index.php"); exit;
    } else $message = "Sai email hoặc mật khẩu.";
}
?>
<h2>Đăng nhập</h2>
<p><?= $message ?></p>
<form method="post">
    Email: <input type="email" name="email"><br>
    Mật khẩu: <input type="password" name="password"><br>
    <button type="submit">Đăng nhập</button>
</form>
<?php include 'includes/footer.php'; ?>