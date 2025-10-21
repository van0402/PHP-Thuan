<?php
include "connec.php";
if(isset($_POST['btn'])){
    $name = $_POST['tensp'];
    $img = $_FILES['anh']['name'];
    $image_tmp_name = $_FILES['anh']['name']; // lay hinh anh
    $gia = $_POST['gia'];
    $baohanh = $_POST['baohanh'];
    $mota = $_POST['mota'];

    $sql = "INSERT INTO sanpham (tensp, img , price , warranty,mo_ta )
    VALUE('$name', '$img','$gia', '$baohanh','$mota')     ";
    mysqli_query($thanhvan, $sql);
    move_uploaded_file($image_tmp_name,"projectmoi/img/".$img);
    

}
?>

<form action="addproduce.php" method="post" enctype="multipart/form-data">
 <p>Name</p>
 <input type="text" name="tensp" >
 <br>
 <p>img</p>
 <input type="file" name="anh">
 <br>
 <p>Gia</p>
 <input type="text" name="gia">
 <br>
 <p>Bao Hanh</p>
 <input type="text" name="baohanh">
 <br>
 <p>mo ta</p>
 <input type="text " name="mota">
 <br>
 <button id="submit" name="btn">DANG SP</button>

</form>