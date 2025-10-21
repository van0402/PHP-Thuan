<?php
// kiem tra ssession
session_start();
if(!isset($_SESSION['trang'])){
    header('location : login.php');
}

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Bán Hoa</title>
    <link rel="stylesheet" href="view.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" ./>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>
<body>
    <!-- Header -->
    <header>
    <a href="logout.php">
    <button class="logout" type="submit" name="dangxuat">DANG XUAT</button>
</a> 
        <div class="container">
            <div class="tk">
                <form action="">
            <input type="text" name="tkk" placeholder="Tim Kiem"  >
<button type="submit" name="tk">Tim kiem</button>
            </form>
            <?php 
include 'connec.php';
           if(isset($_POST['tk'])){
            $tk = $_POST['tk'];
           } else{
               echo $tk = false;
            }
           
                   ?>
                   <?php
 $sql = "SELECT * FROM sanpham WHERE tensp LIKE '%$tk%'";
 $result = mysqli_query($thanhvan, $sql);
 while($row = mysqli_fetch_array($result)){
     echo $row['tensp'];
     
 }
                    ?>
            <i class="fa-solid fa-magnifying-glass"></i>
            <div class="logo">
            <img src="img/z6170405788632_b4d8b5ddb96a2bfc1b0550eb9011c71e-removebg-preview.png" alt="">
        </div>
            <div class="shopping">
            <i class="fa-solid fa-cart-shopping"></i>
            </div>
            <div class="facebook">
                <a href="https://www.facebook.com/groups/2619409771578734/">
            <i class="fa-brands fa-facebook">  </i>
            </a>
            </div>
        </div>
            <h1>Sunny Shop</h1>
            <nav>
                <ul>
                    <li><a href="indext.php">Trang Chủ</a></li>
                    <li><a href="indext.php?page=sanpham">Sản Phẩm</a></li>
                    <li><a href="indext.php?page=gioithieu">Giới Thiệu</a></li>
                    <li><a href="indext.php?page=lienhe">Liên Hệ</a></li>
                </ul>
               
                <img src="" alt="">
                <select class="chon">
                    <option value="">Hoa Tươi </option>
                    <option value="">Kiểu Dáng</option>
                    <option value="">Hoa Sinh Nhật</option>
                    <option value="">Hoa Chia Buồn</option>
                    <option value="">Hoa Khai Chương</option>
                    <option value="">Hoa Cảm Ơn</option>
                    <option value="">Hoa Chúc Mừng</option>
                </select>
            </nav>
        </div>
       
    </header>