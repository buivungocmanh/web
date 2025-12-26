<?php
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST["hoTen"]) 
        && !empty($_POST["soDienThoai"]) 
        && !empty($_POST["gia"])){
        $hoTen = $_POST["hoTen"];
        $soDienThoai = $_POST["soDienThoai"];
        $queQuan = $_POST["queQuan"] ?? '';
        $dcTro = $_POST["dcTro"] ?? '';
        $gia = $_POST["gia"];

        $sql = "INSERT INTO contacts (hoTen, soDienThoai, queQuan, dcTro, gia) 
                VALUES ('$hoTen', '$soDienThoai', '$queQuan', '$dcTro', '$gia')";

        if (mysqli_query($con, $sql)) {
            echo "success";
        } 
    }
}
mysqli_close($con);
?>