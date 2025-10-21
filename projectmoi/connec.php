<?php
// ket noi data
 $server = 'localhost';
 $user = 'root';
 $pass = '';
 $database = 'banhoaa';
 $thanhvan = new mysqLi($server,$user, $pass, $database);
if($thanhvan){
    mysqli_query($thanhvan, "SETNAME 'utf8'"); // cau lenh tren chay de ket noi
    
}

?>