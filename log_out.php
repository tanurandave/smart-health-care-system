<?php 
session_start();
 $_SESSION['username'];
unset($_SESSION['username']);
echo "<script>window.location='index.php'</script>";
 session_destroy(); 
?>