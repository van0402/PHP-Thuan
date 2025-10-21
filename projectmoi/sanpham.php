<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" ./>
</head>
<body>
    <main>
    <section class="product-list">
            <div class="container">
                <h2>BÓ HOA TƯƠI </h2>
                <div class="product">
                    <img src="img/hoa-bo-tang-sinh-nhat-300x300.jpg" alt="Hoa hồng" >  
                    <h3>HOA HỒNG VÀNG </h3>
                    <p class="price">150.000 VNĐ</p>
                    <i class="fa-regular fa-heart"></i>
                    <form action="thongtin.php" >
                    <button >Mua Ngay</button>
                    </form>
                </div>
                <div class="product">
                    <img src="img/bo-hoa-cam-tu-cau-300x300.jpg" alt="Hoa hồng" >  
                    <h3>HOA CẨM TÚ   </h3>
                    <p class="price">150.000 VNĐ</p>
                    <button>Mua Ngay</button>
                </div>
                <div class="product">
                    <img src="img/bo-hoa-dep-chuc-mung-sinh-nhat-300x300.jpg" alt="Hoa hồng" >  
                    <h3>HOA HỒNG  </h3>
                    <p class="price">150.000 VNĐ</p>
                    <button>Mua Ngay</button>
                </div>
                <div class="product">
                    <img src="img/bo-hoa-dep-chuc-mung-sinh-nhat-300x300.jpg" alt="Hoa hồng" >  
                    <h3>HOA HỒNG  </h3>
                    <p class="price">150.000 VNĐ</p>
                    <button>Mua Ngay</button>
                </div>
                <div class="product">
                    <img src="img/bo-hoa-huong-duong-3-bong-300x300.jpg" alt="Hoa hồng" >  
                    <h3>HOA HƯỚNG DƯƠNG  </h3>
                    <p class="price">150.000 VNĐ</p>
                    <button>Mua Ngay</button>
                </div>
                <div class="product">
                    <img src="img/bo-hoa-xinh-xan-tang-ban-gai-300x300.jpg" alt="Hoa hồng" >  
                    <h3>HOA MIX   </h3>
                    <p class="price">150.000 VNĐ</p>
                    <button>Mua Ngay</button>
                </div>
                <h2>LÃNG HOA</h2>
                <?php include "connec.php";
        $sql = "SELECT * FROM sanpham";
        $result = mysqli_query($thanhvan , $sql);

        while ($row = mysqli_fetch_array($result)){
            ?>
         
        <div class="product">
        <?php  $row['id'] ?>
        <a href="sptt.php?this_id=<?php echo $row['id'] ?>">
        <img src="img/<?php echo $row['img'] ?>" alt="" >
        <h3><?php echo $row['tensp'] ?> </h3>
        <p class="price"><?php echo $row['price'] ?>VNĐ</p>
        <form action="thongtin.php" >
                    <button >Mua Ngay</button>
                    </a>
                    </form>
        </div>
        
<?php
        }
        ?>
    </main>
</body>
</html>