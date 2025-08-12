<?php
include '../config.php';
if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php"); exit;
}
include '../includes/header.php';

function saveImage($file) {
    if ($file['error'] !== UPLOAD_ERR_OK) return '';
    if ($file['size'] > 5*1024*1024) return '';
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    if (!isset($allowed[$mime])) return '';
    $ext = $allowed[$mime];
    $name = bin2hex(random_bytes(12)) . ".$ext";
    $dest = __DIR__ . "/../uploads/" . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) return '';
    return $name;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $desc = $_POST['description'] ?? '';
    $price = floatval($_POST['price'] ?? 0);
    $cat = $_POST['category'] ?? '';
    $img = '';
    if (!empty($_FILES['image']['name'])) $img = saveImage($_FILES['image']);
    $stmt = mysqli_prepare($conn, "INSERT INTO products (name, description, price, category, image) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssdss", $name, $desc, $price, $cat, $img);
    mysqli_stmt_execute($stmt);
    header("Location: index.php"); exit;
}
?>

<h2>Thêm sản phẩm</h2>
<form method="post" enctype="multipart/form-data">
    Tên: <input type="text" name="name"><br>
    Mô tả: <textarea name="description"></textarea><br>
    Giá: <input type="number" name="price" step="0.01"><br>
    Danh mục: <input type="text" name="category"><br>
    Ảnh: <input type="file" name="image"><br>
    <button type="submit">Lưu</button>
</form>

<?php include '../includes/footer.php'; ?>