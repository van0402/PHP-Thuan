<?php 
session_start();
if(isset($_SESSION['trang'])){
  unset($_SESSION['trang']);
  

}
header('location:login.php');
?>