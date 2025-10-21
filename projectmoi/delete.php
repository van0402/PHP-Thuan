<?php
include "connec.php"; // krt noi data
$this_id = $_GET['this_id'];
$sql = "DELETE FROM sanpham WHERE id = '$this_id' ";
mysqli_query($thanhvan , $sql); // cho cau lenh tren chay
// xoa xong van o trang day
header('location: produce.php');

?>