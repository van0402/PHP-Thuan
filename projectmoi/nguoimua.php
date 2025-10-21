
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="mua.css">
</head>
<body>
    <div class="navbar">DANH SÁCH khach mua hang</div>
    <div class="conten">
        <div class="contener">
            <div class="row1">
        
        <div class="list-product">
            <table>
                <head>
                    <tr>
                        <th>TEN KHACH HANG</th>
                        <th>SDT</th>
                        <th>DIA CHI</th>
                        
                        
                        
                    </tr>
                </head>
                <tbody>
                <?php include "connec.php";
        $sql = "SELECT * FROM khachhang";
        $result = mysqli_query($thanhvan , $sql);

        while ($row = mysqli_fetch_array($result)){
            ?>
     
     <tr>
                    <td> <?php echo $row['ho_ten'];?></td>
                    <td> <?php echo $row['SDT'];?></td>
                        <td> <?php echo $row['dia_chi'];?></td>
                        
                        
                        
                       
                        
                    </tr>
        
<?php
        }
        ?>
                </tbody>
            </table>
            </div>
        </div>
        </div>
    </div>
    <div></div>
</body>
</html>