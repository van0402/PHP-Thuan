<?php 

include "connec.php";
$this_id = $_GET['this_id'];
$sql = "SELECT * FROM sanpham WHERE id = ".$this_id;
$query = mysqli_query($thanhvan, $sql);
$row = mysqli_fetch_assoc($query); 

// khi nhan nut edit 
if(isset($_POST['btn'])){
   $name = $_POST['tensp'];
   $price = $_POST['gia'];
   $warranty = $_POST['baohanh'];
   $image = $_FILES['anh']['name'];
   $image_tmp_name = $_FILES['anh']['tmp_name'];
   $mota = $_POST['mota'];
   
   $sql = "UPDATE sanpham SET tensp = '$name', img = '$image', price = '$price' , warranty = '$warranty', mo_ta='$mota'
   WHERE id=".$this_id; 
   mysqli_query($thanhvan, $sql);
   
 move_uploaded_file($image_tmp_name, 'img/'.$image);

 header('location: product.php');


}


?>
<h1>San Pham : <?php echo $row['tensp']; ?></h1>
<form action="" method="post" enctype="multipart/form-data">
 <p>Name</p>
 <input type="text" name="tensp" value="<?php echo $row['tensp']; ?>" >
 <br>
 <p>img</p>
 <span><img src="img/<?php echo $row['img'] ?>" alt="" style="max-width: 30%"></span>
 <input type="file" name="anh" value="">
 <br>
 <p>Gia</p>
 <input type="text" name="gia" value="<?php echo $row['price']; ?>">
 <br>
 <p>Bao Hanh</p>
 <input type="text" name="baohanh" value="<?php echo $row['warranty']; ?>">
 <br>
 <p>Mo Ta</p>
 <input type="text " name="mota">
 <br>
 <button id="submit" name="btn">SUA</button>

</form>