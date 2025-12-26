<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Kiểm tra đăng nhập admin
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit();
}

// Lấy id từ URL
if (!isset($_GET['id'])) {
    die("Không có ID trọ để chỉnh sửa.");
}
$id = $_GET['id'];

// Lấy dữ liệu trọ hiện tại
$sql = "SELECT * FROM dsTro WHERE id = $id";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_array($result);

if (!$row) {
    die("Không tìm thấy trọ.");
}

// Xử lý cập nhật khi submit form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tenTruong = $_POST['tenTruong'];
    $dcTro = $_POST['dcTro'];
    $trangThai = isset($_POST['trangThai']) ? 1 : 0;
    $moTa = $_POST['moTa'];
    $gia = $_POST['gia'];

    // Xử lý xóa tất cả ảnh (nếu bấm nút xóa)
    if (isset($_POST['xoaimages'])) {
        $images = '';
        echo "<p style='color:red;'>Đã xóa tất cả ảnh!</p>";
    } else {
        $images = $row['images']; // Giữ ảnh cũ mặc định

        // Xử lý upload ảnh mới (nếu có)
        if (isset($_FILES["fileToUpload"]) && $_FILES["fileToUpload"]["error"] == 0) {
            $target_dir = "images/";
            $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            $uploadOk = 1;

            $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
            if ($check === false) {
                echo "File không phải là ảnh.";
                $uploadOk = 0;
            }

            if (file_exists($target_file)) {
                echo "File này đã tồn tại trên hệ thống.";
                $uploadOk = 2;
            }

            if ($_FILES["fileToUpload"]["size"] > 10000000) {
                echo "File quá lớn.";
                $uploadOk = 0;
            }

            if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
                echo "Chỉ những file JPG, JPEG, PNG & GIF mới được chấp nhận.";
                $uploadOk = 0;
            }

            if ($uploadOk == 1) {
                if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                    // Thêm ảnh mới vào chuỗi (nối vào cuối)
                    $images = $images . ($images ? ',' : '') . $target_file;
                    echo "<p style='color:green;'>Ảnh đã được tải lên thành công.</p>";
                } else {
                    echo "Lỗi khi tải ảnh lên.";
                }
            }
        }
    }

    // Cập nhật DB
    $sql_update = "UPDATE dsTro SET 
        tenTruong = '$tenTruong',
        dcTro = '$dcTro',
        trangThai = $trangThai,
        moTa = '$moTa',
        gia = '$gia',
        images = '$images'
        WHERE id = $id";

    mysqli_query($con, $sql_update);

    echo "<p style='color:green; font-weight:bold;'>Cập nhật thành công!</p>";

    // Reload dữ liệu mới
    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_array($result);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Cập nhật</title>
    <style>
        body {   
            font-family: Arial; 
            margin: 40px; background: #f9f9f9;
        }
        form { 
            background: white;
            padding: 30px;
            border-radius: 10px; 
            width:100%; 
            }
        div { display: block; margin: 15px 0 5px; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
        button { padding: 12px 20px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; margin-right: 10px; }
        .nutXoa { background: #dc3545; }
        img { width: 150px; height: auto; margin: 5px; border-radius: 5px; }
    </style>
</head>
<body>
<form method="post" action="" enctype="multipart/form-data">
    <div>Trường đại học</div>
    <input type="text" name="tenTruong" value="<?php echo $row['tenTruong'] ?>" required>

    <div>Địa chỉ</div>
    <input type="text" name="dcTro" value="<?php echo $row['dcTro'] ?>" required>

    <div>Còn phòng</div>
    <select name="trangThai">
        <option value="1" <?php if ($row['trangThai'] == 1) echo 'selected'; ?>>Có</option>
        <option value="0" <?php if ($row['trangThai'] == 0) echo 'selected'; ?>>Hết</option>
    </select>

    <div>Mô tả</div>
    <textarea name="moTa" rows="6"><?php echo $row['moTa'] ?></textarea>

    <div>Giá (cách nhau bằng dấu phẩy)</div>
    <input type="text" name="gia" value="<?php echo $row['gia'] ?>">

    <div>
        <p> Ảnh hiện tại</p>
    <button type="submit" name="xoaimages" class="nutXoa">Xóa tất cả ảnh</button>

    </div>
    <div>
        <?php
        if (!empty($row['images'])) {
            $ds_anh = explode(',', $row['images']);
            for ($i = 0; $i < count($ds_anh); $i++) {
                $anh = trim($ds_anh[$i]);
                if (!empty($anh)) {
                    echo "<img src='$anh'>";
                }
            }
        } else {
            echo "Chưa có ảnh";
        }
        ?>
    </div>

    <div>Thêm ảnh mới</div>
    <input type="file" name="fileToUpload">
    <div><button type="submit">Cập nhật</button>
    <button type="submit" name="xoaimages" class="nutXoa" onclick="return confirm('Bạn có muốn xóa không ?')">Xóa tất cả ảnh</button>
    <a href="admin.php" style ="background-color: green;
                                color: white;
                                font-family: Arial, sans-serif;
                                padding: 10px 15px;
                                text-decoration: none;
                                border-radius: 5px;
                                background-color: green;">Quay lại danh sách</a>
                        </div>
    

</form>



</body>
</html>
