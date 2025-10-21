<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="product.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" ./>
</head>
<body>
<i class="fa-solid fa-person"></i><a href="nguoimua.php">KHACH MUA</a></li>
    <div class="row1">
        <table>
    <thead>
        <tr>
            <th>-ID-</th>
            <th>-Ten-</th>
            <th>-hinh Anh-</th>
            <th>-Gia-</th>
            <th>-Bao Hanh-</th>
            <th>Thao Tac</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td></td>
        </tr>
        <?php include "connec.php";
        $sql = "SELECT * FROM sanpham";
        $result = mysqli_query($thanhvan , $sql);

        while ($row = mysqli_fetch_array($result)){
            ?>
     <tr>
        <td><?php echo $row['id'] ?></td>
        <td><?php echo $row['tensp'] ?></td>
        <td><img src="img/<?php echo $row['img'] ?>" alt="" style="max-width: 50%"></td>
        <td><?php echo $row['price'] ?></td>
        <td><?php echo $row['warranty'] ?></td>
           <td><span><a href="delete.php?this_id=<?php echo $row['id'] ?>">Xoa</a></span><!--xoa sp-->
        / <a href="addproduce.php">Them sp</a> / <a href="edit.php?this_id=<?php echo $row['id'] ?>">sua sp</a>
        </td> 
        
<?php
        }
        ?>
        </tr>

    </tbody>
    </table>
    </div>
</body>
</html>