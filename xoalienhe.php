<?php
include 'connect.php';
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM lienhe WHERE id = $id";
    mysqli_query($con, $sql)
    header("Location: admin.php");
}
mysqli_close($con);
?>