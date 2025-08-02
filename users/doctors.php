<?php 
error_reporting(0);
include('../connect.php');
session_start();
if($_SESSION["mobile"]==true)
{
$mobile=$_SESSION["mobile"];

}else{
header("location:login.php");
}



$sql = "SELECT * FROM users WHERE mobile='$mobile'";
$result = mysqli_query($conn,$sql);
  while($row = mysqli_fetch_array($result))
  {
    $uname = $row["uname"];
   
  }

  if(isset($_POST['fetch']))
  {
    $departinfo = $_POST["departinfo"];
  }

  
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
    <link rel="stylesheet" href="assets/css/nice-select.css">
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
                    <a href="home.php">
                        <img src="assets/images/logo/logo.png" alt="" title="" />
                    <!-- <h4>Appointment Booking System</h4> -->

                    </a>
                </div>
                <nav id="nav-menu-container">
                    <ul class="nav-menu">
                        <li class="btnn"><a href="home.php">Home</a></li>
                    
                        <li class="btnn"><a href="doctors.php">doctors</a></li>
                        <li class="btnn"><a href="history.php">Prescription & X-Ray</a></li>
                        <li class="menu-has-children btnn"><a href=""><?php echo $uname ?></a>
                            <ul>
                                <li><a href="log_out.php">Log Out</a></li>
                                
                            </ul>
                        </li>
                       
                       			          				          
                    </ul>
                </nav><!-- #nav-menu-container -->		    		
                </div>
            </div>
        </div>
    </header>
    <!-- Header Area End -->

    <!-- Banner Area Starts -->
    <section class="banner-area other-page">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h1>Our doctors</h1>
                    <a href="index.php">Home</a> <span>|</span> <a href="doctors.php">Doctors</a>
                </div>
            </div>
        </div>
    </section>
    <!-- Banner Area End -->


    <!-- Specialist Area Starts -->
    <section class="specialist-area section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="section-top text-center">
                        <h2>Our specialish</h2>
                        <p>Green above he cattle god saw day multiply under fill in the cattle fowl a all, living, tree word link available in the service for subdue fruit.</p>
                    </div>
                </div>
            </div>
            <form class="row" method="POST">
              <div class="col-lg-3 col-sm-6">
                   <div class="form-group">
                               
                         <div class="form-select" id="default-select">
                                    <select name="departinfo" class="border border-primary" required>
                                        <?php 
                                         echo $departinfo=='' ? null : '<option disabled selected>'.$departinfo.'</option>';
                                        ?>
                                        <?php 
                                        echo $departinfo==''? '<option disabled selected>--- Select Department ---</option>' : '<option disabled>--- Select Department ---</option>';
                                        ?>
                                        <?php 
                                        $sql = "SELECT * FROM doctors";
                                        $result = mysqli_query($conn,$sql);
                                         while($row = mysqli_fetch_array($result))
                                         {
                                            $selecteddept = $row["depart"];
                                         ?>
                                           <option value="<?php echo $selecteddept ?>"><?php echo $selecteddept ?></option>
                                        <?php } ?>
                                    </select>
                                </div>

                            </div>

              </div>
              <div class="col">
             <button type="submit" name="fetch" class="template-btn border-0 ">Submit</button>

              </div>
            </form>
            <hr class="border border-primary shadow">

            <div class="row">
                <?php 
                     $sql = "SELECT * FROM doctors WHERE depart='$departinfo'";
                     $result = mysqli_query($conn,$sql);
                     while($row = mysqli_fetch_array($result))
                     {
                         $id = $row["id"];
                         $dname=$row["dname"];
                         $mobile=$row["mobile"];
                         $degree=$row["degree"];
                         $depart=$row["depart"];
                         $starttime=$row["start_time"];
                         $endtime=$row["end_time"];
                

                ?>


                
                <div class="col-lg-3 col-sm-6 mb-4">
                    <div class="single-doctor mb-4 mb-lg-0">
                        <div class="doctor-img">
                            <img src="assets/images/doctor1.jpg" alt="" class="img-fluid">

                        </div>
                        <div class="content-area">
                            <div class="doctor-name text-center">
                                <h3><?php echo $dname ?></h3>
                                <h6><?php echo $depart ?></h6>
                            </div>
                            <div class="doctor-text">
                               <ul class="list-group ">
                <li class="list-group-item"><i class="fa fa-graduation-cap mr-2  text-success"></i><?php echo $degree ?></li>
                <li class="list-group-item"><i class="fa fa-phone mr-2 text-primary"></i><?php echo $mobile ?></li>
                <li class="list-group-item"><i class="fa fa-clock-o mr-2 text-danger"></i><?php echo date('g:i:s A',strtotime($starttime)) .' - '. date('g:i:s A',strtotime($endtime)) ?></li>

                 </ul>
                              <div class="d-grid text-center mt-3">
                                  <a href="appointment.php?edit_id=<?php echo $id ?>" class="template-btn">Book Appointment</a>
                              </div>
                            </div>
                        </div>
                    </div>
                </div>
              <?php } ?>
            </div>
        </div>
    </section>
    <!-- Specialist Area Starts -->

    <!-- Hotline Area Starts -->
    <section class="hotline-area text-center section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>Emergency hotline</h2>
                    <span>(+01) – 256 567 550</span>
                    <p class="pt-3">We provide 24/7 customer support. Please feel free to contact us <br>for emergency case.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Hotline Area End -->
    
    <!-- Footer Area Starts -->
    <footer class="footer-area section-padding-footer">
        
        <div class="footer-copyright">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <span>
Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved 
</span>
                    </div>
                   
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer Area End -->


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
