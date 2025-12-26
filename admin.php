<?php
session_start();
include 'connect.php';

// Kiểm tra đăng nhập admin
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Quản lý phòng trọ - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div>
<h1 style="text-align:center;">Trang Quản lý admin</h1>


</div>
<div style="width: fit-content; margin: 0 auto;">
    
<a href="logout.php"
   style="
        display: block;
        margin: 30px auto;
        padding: 8px 20px;
        background-color: #dc3545;
        color: #fff;
        text-decoration: none;
        border-radius: 4px;
        font-size: 14px;
        width: fit-content;
        float: right;
        margin: 20px;
   ">
   Đăng xuất
</a>

<nav>
    <ul>
        <li><a href="admin.php?view=lienHe">Danh sách liên hệ</a></li>
        <li><a href="admin.php?daihoc=Đại học Mỏ - Địa chất">Đại học Mỏ - Địa chất</a></li>
        <li><a href="admin.php?daihoc=Đại học Bách khoa Hà Nội">Đại học Bách khoa Hà Nội</a></li>
        <li><a href="admin.php?daihoc=Đại học Quốc gia Hà Nội">Đại học Quốc gia Hà Nội</a></li>
        <li><a href="admin.php?daihoc=Đại học Sư phạm Hà Nội">Đại học Sư phạm Hà Nội</a></li>
        <li><a href="admin.php?daihoc=Đại học Kinh tế Quốc dân">Đại học Kinh tế Quốc dân</a></li>
        <li><a href="admin.php?daihoc=Đại học Ngoại thương">Đại học Ngoại thương</a></li>
    </ul>
</nav>

<div id="content">
    <?php
    if (isset($_GET['view']) && $_GET['view'] == 'lienHe') {
        // hiển thị danh sách liên hệ
        echo "<h2>Danh sách liên hệ</h2>";
        $sql = "SELECT * FROM lienHe ORDER BY id DESC";
        $result = mysqli_query($con, $sql);

        echo "<table border='1'>";
        echo "<tr>
            <th>Họ tên</th>
            <th>SĐT</th>
            <th>Quê quán</th>
            <th>Địa chỉ</th>
            <th>Giá</th>
            <th>Đã liên hệ</th>
        </tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            $id = $row['id'];
            echo "<tr>";
            echo "<td>{$row['hoTen']}</td>";
            echo "<td>{$row['soDienThoai']}</td>";
            echo "<td>{$row['queQuan']}</td>";
            echo "<td>{$row['dcTro']}</td>";
            echo "<td>{$row['gia']}</td>";
            echo "<td><a href='xoalienhe.php?id=$id'
                            style=''>Đã liên hệ</a></td>";
            echo "</tr>";
        }
        echo "</table>";

    } elseif (isset($_GET['daihoc'])) {
        $daihoc = $_GET['daihoc'];

        // chỉnh sửa phòng trọ
        if (isset($_GET['page_layout']) && $_GET['page_layout'] == 'capnhattro' && isset($_GET['id'])) {
            include 'capnhattro.php';
        } else {
            $sql = "SELECT * FROM dsTro WHERE tenTruong = '$daihoc'";
            $result = mysqli_query($con, $sql);

            echo "<h2>Phòng trọ: $daihoc</h2>";

            if (mysqli_num_rows($result) > 0) {
                echo "<table border='1'>";
                echo "<tr>
                    <th>Địa chỉ</th>
                    <th>Còn phòng</th>
                    <th>Mô tả</th>
                    <th>Giá</th>
                    <th>Ảnh</th>
                    <th>Ghi chú</th>
                </tr>";

                while ($row = mysqli_fetch_array($result)) {
                    echo "<tr>";
                    echo "<td>" . $row["dcTro"] . "</td>";
                    echo "<td>" . ($row["trangThai"] ? 'Có' : 'Hết') . "</td>";
                    echo "<td>" . nl2br($row["moTa"]) . "</td>";
                    echo "<td>" . $row["gia"] . "</td>";
                    echo "<td>";
                    if (!empty($row["images"])) {
                        $ds_anh = explode(',', $row["images"]);
                        for ($i = 0; $i < count($ds_anh); $i++) {
                            $anh = trim($ds_anh[$i]);
                            if (!empty($anh)) {
                                echo "<img src='$anh' style='width:150px; margin:5px;'><br>";
                            }
                        }
                    }
                    echo "</td>";
                    echo "<td>";
                    echo '<a style ="display: block;
                            margin: 30px auto;
                            padding: 8px 20px;
                            background-color: #dc3545;
                            color: #fff;
                            text-decoration: none;
                            border-radius: 4px;
                            font-size: 14px;
                            width: fit-content;
                            float: right;
                            margin: 20px;" href="admin.php?daihoc=' . urlencode($daihoc) . '&page_layout=capnhattro&id=' . $row["id"] . '">Chỉnh sửa</a>';
                    echo "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } 
        }
    }
?> 
</div>



</body>
</html>

<?php mysqli_close($con); ?>