<?php 
include "connec.php";
session_start();
if(isset($_SESSION['trang'])){
  header('location: indext.php');
}

if(isset($_POST['dangnhap'])){
    $username = $_POST['user'];
    $password = $_POST['password'];
    $sql = "select * from thanhvien where username = '$username' and password = '$password'";
    $result = mysqli_query($thanhvan , $sql);
    if(mysqli_num_rows($result)==1){
        $username = mysqli_fetch_assoc($result); // lay du lieu nguoi dung trong bangbang
        $_SESSION['trang'] = $username;
        if($username['level'] == 1){
            header("location: product.php"); // Chuyển đến trang admin
        } else {
            header("location: indext.php"); // Chuyển đến trang người dùng thông thường
        }

    }
    else{
            echo "tai khoan hoac mat khau sai";
    }
}




?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet"  href="login.css">
   
</head>

<body>
<div class="container">
    <h2>ĐĂNG NHẬP TÀI KHOẢN</h2>
<form action="login.php" method="post">
<h2>Username</h2>
 <input type="text" name="user">
 <h2>Password</h2>
 <input type="password" name="password">
<br>
<br>
<button type="submit" name="dangnhap"> DANG NHAP</button>


</form>
<br>
<a href="dangki.php"><button>DANG KY</button></a>
</div>
</body>
</html>