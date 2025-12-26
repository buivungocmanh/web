<?php include 'connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Liên hệ đặt lịch phòng trọ</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>
    <header>
        <a href="index.php">
        <img src="images/logo.jpg" alt="Logo" style="width: 100px; height: auto;">   
        </a>
     </header>
    <!-- menu trường -->
    <nav>
        <ul>
            <li><a href="?daihoc=Đại học Mỏ - Địa chất">Đại học Mỏ - Địa chất</a></li>
            <li><a href="?daihoc=Đại học Bách khoa Hà Nội">Đại học Bách khoa Hà Nội</a></li>
            <li><a href="?daihoc=Đại học Quốc gia Hà Nội">Đại học Quốc gia Hà Nội</a></li>
            <li><a href="?daihoc=Đại học Sư phạm Hà Nội">Đại học Sư phạm Hà Nội</a></li>
            <li><a href="?daihoc=Đại học Kinh tế Quốc dân">Đại học Kinh tế Quốc dân</a></li>
            <li><a href="?daihoc=Đại học Ngoại thương">Đại học Ngoại thương</a></li>
        </ul>
    </nav>
<?php

if (isset($_GET['daihoc'])) {
    $daihoc = $_GET['daihoc']; 
    $sql = "SELECT * FROM dstro WHERE tenTruong = '$daihoc'";
    $result = mysqli_query($con, $sql);
    if (mysqli_num_rows($result) > 0) {
while ($row = mysqli_fetch_assoc($result)) {
    $dorm_id = $row['id'];
    $dcTro = $row['dcTro'];
    $trangThai = $row['trangThai'];
    $images = $row['images']; 
    $moTa = $row['moTa'];
    $gia_chuoi = $row['gia'];

        echo "<div style='
            border: 2px solid #007bff;
            margin: 15px;
            background-color: white;
            border-radius: 10px;
        '>";

echo "<div style='width: 100%; background-color:#007bff;border-radius: 10px; margin:0 ; padding:3px;'>";
echo "<h2>$dcTro</h2>";
echo "</div>";
echo "<div style='margin: 10px;'>";
    if (!empty($images)) {
        $ds_images = explode(',', $images);
        $so_images = count($ds_images);

        echo "<div class='gallery'>";
        for ($i = 0; $i < $so_images; $i++) {
            $images = trim($ds_images[$i]);
            if (!empty($images)) {
                                echo "<img src='$images'style='width: 300px;
                                height: auto;
                                margin: 10px;
                                border-radius:
                                8px;
                                '>";
            }
        }
        echo "</div>";
    } else {
        echo "<p style='color: #999; font-style: italic;'>không có ảnh</p>";
    }

    if (!empty($moTa)) {
        echo "<div class='mo-ta'>";
        echo "<h3>Mô tả chi tiết:</h3>";
        echo "<p style='line-height: 1.8; color: #444;'>" . nl2br(htmlspecialchars($moTa)) . "</p>";
        echo "</div>";
    }
if (!empty($row['gia'])) {
    $ds_gia = explode(',', $row['gia']);
    $so_gia = count($ds_gia);

    echo "<div>";
    echo "<h3>Các mức giá:</h3>";
    echo "<ul>";

    for ($i = 0; $i < $so_gia; $i++) {
        $g = trim($ds_gia[$i]);
        if (!empty($g)) {
            $g_so = (int)str_replace('.', '', $g); 
            echo "<li><strong>" . number_format($g_so) . " VND/tháng</strong></li>";
        }
    }
    echo "</ul>";
    echo "</div>";
}
if ($trangThai) {
    echo "<p style='color: green; font-weight: bold;'>Còn phòng</p>";

echo "<button 
        style='
            background-color: #007bff;
            color: #ffffff;
            border: none;
            margin: 10px;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
        '
        data-gia='" . htmlspecialchars($row['gia']) . "' 
        onclick=\"openPopup($dorm_id, '" . htmlspecialchars($dcTro) . "', $trangThai, this)\">
        Đặt lịch hẹn
      </button>";}
    else {
    echo "<p style='color: red; font-weight: bold;'>Hết phòng</p>";
}
    echo "</div>";
    echo "</div>";
}
    }
}

        ?>
    </div>

<div id="popup" class="modal" style="display:none">
    <div class="modal-content">
        <span onclick="closePopup()" class="close">&times;</span>
        <form id="contactForm">
            <input type="hidden" id="dcTro" name="dcTro">
            <div>Họ và tên: <input type="text" name="hoTen" required> </div><br>
            <div>Số điện thoại:<input type="text" name="soDienThoai" required> </div><br>
            <div>Quê quán:<input type="text" name="queQuan"></div> <br>
            <div>Khu vực thuê trọ:<input type="text" name="area" readonly> </div><br>
            <div>Giá tiền mong muốn:</div>
            <select name="gia" required>
                <option value="">-- Chọn mức giá mong muốn --</option>
            </select><br>
            <button type="button" onclick="submitContact()">Liên hệ</button>
            <div id="status" style="margin-top:15px; font-weight:bold;"></div>
        </form>
    </div>
</div>
    <!-- footer -->
    <footer>
        <p>Thông tin công ty thuê trọ: Công ty trọ Nhà Việt, Hà Nội.</p>
        <p> Địa chỉ: số 5 Trần Thánh Tông - Thành Phố Hà Nội</p>
        <p>Số điện thoại: 0847374824</p>
        <a href="login.php" style="display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; font-size: 16px;">Tôi là admin</a>
    </footer>      
<?php
// Đóng kết nối.
mysqli_close($con); ?>
</body>
</html>
