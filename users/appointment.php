<?php 
include('../connect.php');
session_start();
if($_SESSION["mobile"]==true)
{
$mobile=$_SESSION["mobile"];

}else{
header("location:login.php");
}

$editId = $_GET['edit_id'];

$sql = "SELECT * FROM users WHERE mobile='$mobile'";
$result = mysqli_query($conn,$sql);
  while($row = mysqli_fetch_array($result))
  {
    $uname = $row["uname"];
    $age = $row["age"];
    $gender = $row["gender"];
    $umobile = $row["mobile"];
   
  }
$sql = "SELECT * FROM doctors WHERE id='$editId'";
$result = mysqli_query($conn,$sql);
  while($row = mysqli_fetch_array($result))
  {
     
    $dname=$row["dname"];
    $dmobile=$row["mobile"];
    $degree=$row["degree"];
    $depart=$row["depart"];
    $starttime=$row["start_time"];
    $endtime=$row["end_time"];
                
   
  }

if(isset($_POST['apmt']))
{
    
 
  $adate = $_POST['adate'];
  
 
 $sql2 = mysqli_query($conn,"SELECT * FROM booking WHERE dmobile='$dmobile' && adate='$adate'");
   if(mysqli_num_rows($sql2)>0){
    echo "<script>alert('Today you have already an appointment')</script>";
    echo "<script>window.location.href='home.php'</script>";
   }else{

   $sql = "INSERT INTO booking (dname,dmobile,uname,age,gender,umobile,adate,status) VALUES ('$dname','$dmobile','$uname','$age','$gender','$umobile','$adate','Pending')";
  if(mysqli_query($conn,$sql))
  {
    echo "<script>alert('Appointment Entry Added...!')</script>";

    echo "<script>window.location.href='home.php'</script>";
  }else{
    echo "Error:" .$sql. "<br>" .mysqli_error($conn);
  }
  echo "Error:" .$sql2. "<br>" .mysqli_error($conn);
  
 }
         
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
                       <li class="menu-has-children btnn"><a href=""><?php echo $uname ?></a>
                            <ul>
                                <li><a href="login.php">Log Out</a></li>
                                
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
    <!-- <section class="banner-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <h4>Caring for better life</h4>
                    <h1>Leading the way in medical excellence</h1>
                    <p>Earth greater grass for good. Place for divide evening yielding them that. Creeping beginning over gathered brought.</p>
                    <a href="" class="template-btn mt-3">take appointment</a>
                </div>
            </div>
        </div>
    </section> -->
    <!-- Banner Area End -->

  

  

    <!-- Patient Area Starts -->
    <section class="patient-area section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="section-top text-center">
                        <h2>Patient are saying</h2>
                        <p>Green above he cattle god saw day multiply under fill in the cattle fowl a all, living, tree word link available in the service for subdue fruit.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-5">
                    <div class="single-patient mb-4">
                        <img src="assets/images/doctor1.jpg" alt="">
                        <h3><?php echo $dname ?></h3>
                        <h5><?php echo $depart ?></h5>
                        
                         <ul class="list-group ">
                <li class="list-group-item"><i class="fa fa-graduation-cap mr-2  text-success"></i><?php echo $degree ?></li>
                <li class="list-group-item"><i class="fa fa-phone mr-2 text-primary"></i><?php echo $dmobile ?></li>
                <li class="list-group-item"><i class="fa fa-clock-o mr-2 text-danger"></i><?php echo date('g:i:s A',strtotime($starttime)) .' - '. date('g:i:s A',strtotime($endtime)) ?></li>

                 </ul>
                    </div>
                   
                </div>
                <div class="col-lg-5 offset-lg-1 align-self-center">
                    <div class="appointment-form text-center mt-5 mt-lg-0">
                        <h3 class="mb-5">appointment now</h3>
                        <form method="POST">
                            <div class="form-group">
                                <input type="text" placeholder="Your Name" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Your Name'"  value="<?php echo $uname ?>" required readonly>
                            </div>
                            <div class="form-group">
                                <input type="number" placeholder="Your Age" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Your Age'"  value="<?php echo $age ?>"  required readonly> 
                            </div>
                            <div class="form-group">
                                <input type="text" placeholder="Your Gender" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Your Gender'"  value="<?php echo $gender ?>"  required readonly> 
                            </div>
                            <div class="form-group">
                                <input type="number" placeholder="Your Mobile" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Your Mobile'"  value="<?php echo $umobile ?>"  required readonly> 
                            </div>
                            <div class="form-group">
                                <input type="date" placeholder="Date" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Date'" name="adate" required >
                            </div>
                           <!--  <div class="form-group">
                                <textarea name="message" cols="20" rows="7"  placeholder="Message" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Message'" required></textarea>
                            </div> -->
                            <button type="submit" name="apmt" class="template-btn border-0">appointment now</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Patient Area Starts -->

    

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

    <!-- News Area Starts -->
    <section class="news-area section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="section-top text-center">
                        <h2>Recent medical news</h2>
                        <p>Green above he cattle god saw day multiply under fill in the cattle fowl a all, living, tree word link available in the service for subdue fruit.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single-news">
                        <div class="news-img">
                            <img src="assets/images/news1.jpg" alt="" class="img-fluid">
                        </div>
                        <div class="news-text">
                            <div class="news-date">
                                22 July 2018
                            </div>
                            <h3><a href="blog-details.php">chip to model coeliac disease</a></h3>
                            <p>Elementum libero hac leo integer. Risus hac part duriw feugiat litora cursus hendrerit bibendum per person on elit.Tempus inceptos posuere me.</p>
                            <a href="blog-details.php" class="news-btn">read more <i class="fa fa-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-news mt-5 mt-md-0">
                        <div class="news-img">
                            <img src="assets/images/news2.jpg" alt="" class="img-fluid">
                        </div>
                        <div class="news-text">
                            <div class="news-date">
                                22 Oct 2018
                            </div>
                            <h3><a href="blog-details.php">Galectins An Ancient FaSi Future</a></h3>
                            <p>Elementum libero hac leo integer. Risus hac part duriw feugiat litora cursus hendrerit bibendum per person on elit.Tempus inceptos posuere me.</p>
                            <a href="blog-details.php" class="news-btn">read more <i class="fa fa-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-news mt-5 mt-lg-0">
                        <div class="news-img">
                            <img src="assets/images/news3.jpg" alt="" class="img-fluid">
                        </div>
                        <div class="news-text">
                            <div class="news-date">
                                22 Sep 2018
                            </div>
                            <h3><a href="blog-details.php">Getting the Most Out of the CLARI</a></h3>
                            <p>Elementum libero hac leo integer. Risus hac part duriw feugiat litora cursus hendrerit bibendum per person on elit.Tempus inceptos posuere me.</p>
                            <a href="blog-details.php" class="news-btn">read more <i class="fa fa-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- News Area Starts -->
    
    <!-- Footer Area Starts -->
    <footer class="footer-area section-padding-footer">
      
        <div class="footer-copyright">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <span>
<!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved
<!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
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
