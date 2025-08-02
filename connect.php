<?php 
$localhost = 'localhost';
$username = 'root';
$password = '';
$dbname = 'appointment';

$conn = mysqli_connect($localhost,$username,$password,$dbname);

if(!$conn)
{
	echo 'Connection failed:' or mysqli_error($conn);  
}
 // echo 'Connected successfully';
?>