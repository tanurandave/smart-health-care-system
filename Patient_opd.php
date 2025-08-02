<?php
include("connect.php");
session_start();
if($_SESSION["mobile"]==true)
{
$mobile=$_SESSION["mobile"];

}else{
header("location:doctor_login.php");
}
$atime=date_default_timezone_set("Asia/Calcutta");
$btime=date("h:i:s").date("a");
$todate=date("Y-m-d");

$id=$_GET['edit_id'];

$sql = "SELECT * FROM doctors WHERE mobile='$mobile'";
$result = mysqli_query($conn,$sql);
  while($row = mysqli_fetch_array($result))
  {
    $dname = $row["dname"];
    $depart = $row["depart"];
    $degree = $row["degree"];
  }

  if(isset($_POST['opddone']))
  {
    
    $cdate = date('Y-m-d');
    $opdumobile = $_POST['opdumobile'];
 $sql = "UPDATE booking SET status='Completed' WHERE umobile='$opdumobile' && adate='$cdate'";

  if(mysqli_query($conn,$sql))
  {
    echo "<script>alert('OPD has been successfully...!')</script>";
  }else{
    echo "Error:" .$sql. "<br>" .mysqli_error($conn);
  }

  }
 

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Appointment Booking System</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

 
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="doctor_dashboard.php" class="logo d-flex align-items-center">
        <img src="assets/img/logo.png" alt="">
        <span class="d-none d-lg-block fs-6 text-center">Appointment Booking System</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

<!--     <div class="search-bar">
      <form class="search-form d-flex align-items-center" method="POST" action="#">
        <input type="text" name="query" placeholder="Search" title="Enter search keyword">
        <button type="submit" title="Search"><i class="bi bi-search"></i></button>
      </form>
    </div> -->
    <!-- End Search Bar -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

       <!--  <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
        </li> -->
        <!-- End Search Icon-->

    

      

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="assets/img/doctor1.jpg" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2"><?php echo $dname?></span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6><?php echo $dname ?></h6>
              <span><?php echo $depart ?> (<?php echo $degree?>)</span>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

           <li>
              <a class="dropdown-item d-flex align-items-center" href="doctor_logout.php">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link " href="doctor_dashboard.php">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->
     <li class="nav-item">
        <a class="nav-link " href="doctor_report.php">
          <i class="bi bi-calendar"></i>
          <span>Report</span>
        </a>
      </li>
     

     

    </ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">
 
    <section class="section dashboard">
      <form class="row" method="POST" enctype="multipart/form-data">
          <!-- Recent Sales -->
            <div class="col-12">
              <div class="card recent-sales overflow-auto">

                

                <div class="card-body">
                  

                  <table class="table table-borderless">
                    <thead>
                      <tr>
                        <th scope="col">Sr No</th>
                        <th scope="col">Patient Name</th>
                        <th scope="col">Age</th>
                        <th scope="col">Gender</th>
                        <th scope="col">Mobile</th>
                        <th scope="col">Appointment Date</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php 
                        $srno = 1; 
                     $cdate = date('Y-m-d');
                     $sql = "SELECT * FROM booking WHERE id='$id'";
                     $result = mysqli_query($conn,$sql);
                     while($row = mysqli_fetch_array($result))
                     {
                        
                         $uname=$row["uname"];
                         $age=$row["age"];
                         $gender=$row["gender"];
                         $umobile=$row["umobile"];
                         $adate=$row["adate"];
                         $pstatus =$row["status"];
					 }
                      ?>
                      <tr>
                        <th scope="row"><?php echo $srno ?></th>
                        <td><?php echo $uname ?></td>
                        <td><?php echo $age ?></td>
                        <td><?php echo $gender ?></td>
                        <td><input type="text" class="border border-0" value="<?php echo $umobile  ?>" size="10px" name="opdumobile" style="outline: none;"></td>
                        <td><?php echo date('d/m/Y',strtotime($adate)) ?></td>
                        <td><span class="badge bg-warning"><?php echo $pstatus ?></span></td>
                        <td>
                      
                        <button type="submit" class="btn btn-secondary btn-sm" name="opddone" onclick="return confirm('Are you sure...!');">OPD done</button></td>
                      </tr>
                    <?php //$srno++; } ?>
                     
                    </tbody>
                  </table>

                </div>

              </div>
            </div><!-- End Recent Sales -->
<div class="row">
            <!-- Recent Sales -->
            <div class="col-6">
            <div class="card recent-sales overflow-auto">
              <div class="card-body">
              <h5 class="card-title">Add Prescription</h5>
              Select File
              <input type="file" name="prc">
              <input type="submit" class="btn btn-secondary btn-sm" value="Upload" name="uprc">
              </div>
              <hr>
             <table>
             <?php 
			
	   $sqla = "SELECT * FROM prescription_data WHERE pmobile='$umobile'";
         $result = mysqli_query($conn, $sqla);
         while($idsh = mysqli_fetch_object($result))
                     {
                        $date=($idsh->date);
                         $imageprc=($idsh->image);
		$imageprca="prcimages/".$imageprc;
						 ?>
             <tr>
             <td valign="top" align="center"><?php echo $date ?></td>
             <td>
             <img src="<?php echo  $imageprca ?>" height="300" width="200">
             </td>
             </tr>
             <?php 
					 }
			 ?>
             </table>
              </div>
            </div><!-- End Recent Sales -->
<div class="col-6">
<div class="card recent-sales overflow-auto">
               <div class="card-body">
               <h5 class="card-title">Add X-ray Images</h5>
               <input type="file" name="xray">
               <input type="submit" class="btn btn-secondary btn-sm" value="Upload" name="upx">
               </div>
               <hr>
             <table>
             <?php 
			
	   $sqla = "SELECT * FROM xray_data WHERE pmobile='$umobile'";
         $result = mysqli_query($conn, $sqla);
         while($idsh = mysqli_fetch_object($result))
                     {
                        $date=($idsh->date);
                         $imageprc=($idsh->image);
		$imageprca="xrayimages/".$imageprc;
						 ?>
             <tr>
             <td valign="top" align="center"><?php echo $date ?></td>
             <td>
             <img src="<?php echo  $imageprca ?>" height="300" width="200">
             </td>
             </tr>
             <?php 
					 }
			 ?>
             </table>
               </div>
            </div>
</div>
      </form>
    </section>

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span><script>document.write(new Date().getFullYear());</script></span></strong>. All Rights Reserved
    </div>
   
  </footer><!-- End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/chart.js/chart.umd.js"></script>
  <script src="assets/vendor/echarts/echarts.min.js"></script>
  <script src="assets/vendor/quill/quill.min.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>
<?php 

 if(isset($_POST['uprc']))
{
  //$prc=$_POST['prc'];
  $prc = uniqid().'.jpg';
  $tempname_one = $_FILES["prc"]["tmp_name"];   
  $folder = "prcimages/".$prc;
  move_uploaded_file($tempname_one, $folder);
  
  
  $sql="insert into prescription_data(date,drmobiile,drname,pmobile,pname,image) values ('$todate','$mobile','$dname','$umobile','$uname','$prc')";
	
	 if (mysqli_query($conn, $sql)) {
      echo "<script> alert ('Product Added Successfully')</script>";
} else {
      echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
}

if(isset($_POST['upx']))
{
  //$prc=$_POST['prc'];
  $prc = uniqid().'.jpg';
  $tempname_one = $_FILES["xray"]["tmp_name"];   
  $folder = "xrayimages/".$prc;
  move_uploaded_file($tempname_one, $folder);
  
  
  $sql="insert into xray_data(date,drmobiile,drname,pmobile,pname,image) values ('$todate','$mobile','$dname','$umobile','$uname','$prc')";
	
	 if (mysqli_query($conn, $sql)) {
      echo "<script> alert ('Product Added Successfully')</script>";
} else {
      echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
}


?>