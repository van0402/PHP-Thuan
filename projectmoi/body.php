<main>
    
        <section class="product-list">
            <div class="container">
                <div class="product2">
                    <img src="img/Slider1.jpg" alt="Hoa hồng" >  
                </div>
                <h2>BÓ HOA TƯƠI </h2>
                
                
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
        <button>Mua Ngay</button>
        </div>
        </a>
<?php
        }
        ?>
            
            </div>
        </section>
    </main>