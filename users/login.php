<?php 
include('../connect.php');
session_start();
if(isset($_REQUEST['login']))
{
  $mobile = $_REQUEST['mobile'];

  $sql="SELECT * FROM users WHERE mobile='$mobile'";
  $result=mysqli_query($conn,$sql);
  $rowcount=mysqli_num_rows($result);
  if($rowcount == true){
   $_SESSION["mobile"]=$mobile;
  header("location:home.php");
  }else{
    echo "<script>alert('Mobile no. is invalid')</script>";
  }
}
mysqli_close($conn);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required Meta Tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- Page Title -->
    <title>Appointment Booking System</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/images/logo/favicon.png" type="image/x-icon">

    <!-- CSS Files -->
    <link rel="stylesheet" href="assets/css/animate-3.7.0.css">
    <link rel="stylesheet" href="assets/css/font-awesome-4.7.0.min.css">
    <link rel="stylesheet" href="assets/css/bootstrap-4.1.3.min.css">
    <link rel="stylesheet" href="assets/css/owl-carousel.min.css">
    <link rel="stylesheet" href="assets/css/jquery.datetimepicker.min.css">
    <link rel="stylesheet" href="assets/css/linearicons.css">
    <link rel="stylesheet" href="assets/css/style.css">
        <style>
    .btnn a
	{
		background: linear-gradient(to right, #244cfd, #15e4fd);
		color:#FFF;
	}
	
	.btnn a:hover
	{
		
		opacity:0.7;
	}
    </style>
</head>
<body>
    <!-- Preloader Starts -->
    <div class="preloader">
        <div class="spinner"></div>
    </div>
    <!-- Preloader End -->
           <!-- Header Area Starts -->
    <header class="header-area">
      
        <div id="header" id="home">
            <div class="container">
                <div class="row align-items-center justify-content-between d-flex">
                <div id="logo">
                    <a href="index.php">
                        <img src="assets/images/logo/logo.png" alt="" title="" />
                       <!-- <h4>Appointment Booking System</h4> -->

                    </a>
                </div>
                <nav id="nav-menu-container">
                    <ul class="nav-menu">
                        <li class="btnn"><a href="index.php">Home</a></li>
                      
                      
                       
                        <li class="btnn"><a href="login.php">Login</a></li> 
                        <li class="btnn"><a href="register.php">Register</a></li>                                              
                    </ul>
                </nav><!-- #nav-menu-container -->                  
                </div>
            </div>
        </div>
    </header>
    <!-- Header Area End -->         
 <!-- Patient Area Starts -->
    <section class="patient-area section-padding" style="padding: 200px 0;">
        <div class="container">
             <!--  <div class="row">
                  <div class="col">
                        <div class="section-top text-center">
                        <h1>Appointment Booking System</h1>
                        
                    </div>
                  </div>
              </div> -->
            <div class="row">
               
                <div class="col-lg-5 align-self-center">
                    <div class="appointment-form text-center mt-5 mt-lg-0">
                        <h3 class="mb-5">login here</h3>
                        <form method="POST">
                            <div class="form-group">
                                <input type="number" placeholder="Your Mobile" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Your Mobile'" name="mobile" required>
                            </div>
                           <!--  <div class="form-group">
                                <input type="password" placeholder="Your Password" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Your Password'" required> 
                            </div> -->
                            
                           
                            <button type="submit" name="login" class="template-btn border-0">login</button>
                        </form>
                        <p class="small mt-3 mb-0 text-white">Don't have account? <a href="register.php" class="text-danger">Register</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Patient Area Starts -->

  

   

   
    
   


    <!-- Javascript -->
    <script src="assets/js/vendor/jquery-2.2.4.min.js"></script>
	<script src="assets/js/vendor/bootstrap-4.1.3.min.js"></script>
    <script src="assets/js/vendor/wow.min.js"></script>
    <script src="assets/js/vendor/owl-carousel.min.js"></script>
    <script src="assets/js/vendor/jquery.datetimepicker.full.min.js"></script>
    <script src="assets/js/vendor/jquery.nice-select.min.js"></script>
    <script src="assets/js/vendor/superfish.min.js"></script>
    <script src="assets/js/main.js"></script>

</body>
</html>
