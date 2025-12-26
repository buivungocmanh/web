<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
    <style>
body {
    font-family: Arial, sans-serif;
    background-color: #f0f2f5;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.dang-nhap {
    background: white;
    padding: 40px;
    border-radius: 12px;
    width: 100%;
    max-width: 400px;
    text-align: center;
}

.dang-nhap h2 {
    margin-bottom: 30px;
    color: #333;
}

.form div {
    text-align: left;
    font-weight: bold;
    margin: 15px 0 8px;
    color: #555;
}

input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 16px;
    box-sizing: border-box;
}

button{
    width: 100%;
    padding: 14px;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 18px;
    cursor: pointer;
    margin-top: 20px;
}


.error {
    color: red;
    font-weight: bold;
    text-align: center;
    margin-top: 20px;
}

.warning {
    margin-top: 30px;
    padding: 15px;
    background: #fff3cd;
    border: 1px solid #ffeaa7;
    border-radius: 8px;
    color: #856404;
    text-align: left;
}

.warning b {
    color: red;
}

.warning a {
    display: block;
    margin-top: 15px;
    color: #007bff;
    font-weight: bold;
    text-decoration: none;
}

.warning a:hover {
    text-decoration: underline;
}
    </style>
<body>
    <?php
session_start(); 
include 'connect.php';
$error = "";
// Kiểm tra nếu là phương thức POST (từ form đăng nhập).
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!$username || !$password) {
        $error = "Vui lòng điền đầy đủ thông tin.";
    } else {
        $sql = "SELECT * FROM admins WHERE username = '$username' AND password = '$password'";
        $result = mysqli_query($con, $sql); 

        if ($result && mysqli_num_rows($result) > 0) {
            $_SESSION['admin'] = true;
            header("Location: admin.php");
            exit();
        } else {
            $error = "Sai tên đăng nhập hoặc mật khẩu. Vui lòng thử lại.";
        }
    }
}
// Đóng kết nối.
mysqli_close($con);
?>
   <div class="dang-nhap">
    <h2>Đăng nhập Admin</h2>
    <form method="post" action="">
        <div class="form">
            <div>Tên đăng nhập:</div>
            <input type="text" name="username">
        </div>

        <div class="form">
            <div>Mật khẩu:</div>
            <input type="password" name="password">
        </div>

        <button type="submit">Đăng nhập</button>
    </form>

    <?php if (!empty($error)): ?>
        <p class="error">
            <?php echo $error; ?>
        </p>
    <?php endif; ?>
    <div class="warning">
        <p><b>Cảnh báo:</b> Chỉ Admin được phép đăng nhập vào đây. Quý khách vui lòng thoát khỏi chế độ này. Xin cảm ơn</p>
        <a href="index.php">Quay trở lại Trang chủ</a>
    </div>
</div>
</body>
</html>
