<?php require_once "home.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="sptt.css">
</head>
<body>
    <div class="conterner">
    <?php 

include "connec.php";
$this_id = $_GET['this_id'];
$sql = "SELECT * FROM sanpham WHERE id = ".$this_id;
$query = mysqli_query($thanhvan, $sql);
$row = mysqli_fetch_assoc($query); 
?>
<div class="laout1">
     
<img src="img/<?php echo $row['img'] ?>" alt="" style="max-width: 140%"></span>
<p class="price"><?php echo $row['price'] ?>VNĐ</p>
        </div>

<div class="laout2">
<?php echo $row['tensp'] ?>
</div>
<div class="mota"><?php echo $row['mo_ta'] ?></div>
</div>
<div class="nut">
<form action="thongtin.php" >
                    <button class="nut2">Mua Ngay</button>

                    </form>
                    <a href="giohang.php?this_id=<?php echo $row['id'] ?>";></a>
                    <button class="nut2">Them Vao Gio Hang</button>
                    </div>
</body>
</html>
<?php include "footer.php"; ?>