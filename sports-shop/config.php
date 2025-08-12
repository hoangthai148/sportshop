<?php
// config.php
session_start();

$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = ""; // XAMPP mặc định rỗng
$DB_NAME = "sportshop";

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$conn) {
    die("Kết nối CSDL thất bại: " . mysqli_connect_error());
}
?>