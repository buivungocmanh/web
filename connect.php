<?php
// Phần khai báo biến kết nối: Định nghĩa servername (máy chủ), username (tên đăng nhập), password (mật khẩu), và dbname (tên database). Đây là thông tin kết nối đến MySQL, bạn cần chỉnh nếu dùng server khác.
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "trodb";

// Phần kết nối: Kết nối đến MySQL bằng hàm mysqli_connect và kiểm tra lỗi. Biến $con lưu kết nối, dùng để truy vấn database trong các file khác.
$con = mysqli_connect($servername, $username, $password, $dbname);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
?>