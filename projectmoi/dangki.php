<?php
include "connec.php";
if(isset($_POST['btndk'])){
  $id="";
  $username=$_POST['namedk'];
  $password=$_POST['passdk'];
  $level= 2;

  $sql = "INSERT INTO thanhvien (id,username,password,level)
  VALUES ('$id', '$username', '$password', '$level');
  
  ";
  if (strlen($username) < 8) {
    echo "Tên tài khoản phải lớn hơn hoặc bằng 8 ký tự.";
}else{
    mysqli_query($thanhvan,$sql);
header('location:login.php');
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="login.css">
</head>
<body>
  
?>
<div class="container">
    <h2>ĐĂNG KÝ TÀI KHOẢN</h2>
<form action="dangki.php" method="post">
 <h2>TÊN TÀI KHOẢN</h2>
 <input type="text" name="namedk">
 <br>
 <h2>MẬT KHẨU</h2>
 <input type="password" name="passdk">
 <br>
 <h2>NHẬP LẠI MẬT KHẨU</h2>
 <input type="password" name="passdk">
 <br>
 <button type="submit" name="btndk">DANG KY</button>
</form>
</div>
</body>
</html>