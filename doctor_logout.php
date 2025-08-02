<?php 
session_start();
 $_SESSION['mobile'];
unset($_SESSION['mobile']);
echo "<script>window.location='doctor_login.php'</script>";
 session_destroy(); 
?>