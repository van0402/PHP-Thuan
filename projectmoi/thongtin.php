<?php
include "connec.php";
if(isset($_POST['vv'])){
    $sdt = $_POST['sdtt'];
    $name= $_POST['name'];
    $diachi = $_POST['diachi'];

    $sql = "INSERT INTO khachhang (SDT, ho_ten , dia_chi )
    VALUE('$sdt', '$name','$diachi')     ";
    mysqli_query($thanhvan, $sql);
    header('location: indext.php');
    

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="thongtin.css">
</head>
<body>
<form class="container" action="thongtin.php" method="post" enctype="multipart/form-data">
   <h2>Địa Chỉ</h2>
   <input type="text" name="diachi" placeholder="Điền địa chỉ của bạn ">
   <br>
   <h2>Họ Tên</h2>
   <input type="text" name="name" placeholder="Điền Họ TênTên của bạn ">
   <br>
   <h2>SDT</h2>
   <input type="text" name="sdtt" placeholder="Điền SDTSDT của bạn ">
  
     <button name="vv" id="submit">MUA NGAY</button>
  
</form>
</body>
</html>