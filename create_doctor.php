<?php 
include('connect.php');
session_start();
if($_SESSION["username"]==true)
{
$username=$_SESSION["username"];

}else{
header("location:index.php");
}
if(isset($_POST['create']))
{
  $dname = $_POST['dname'];
  $mobile = $_POST['mobile'];
  $degree = $_POST['degree'];
  $depart = $_POST['depart'];
  $starttime = $_POST['starttime'];
  $endtime = $_POST['endtime'];

   $sql2 = mysqli_query($conn,"SELECT * FROM doctors WHERE mobile='$mobile'");
   if(mysqli_num_rows($sql2)>0){
    echo "<script>alert('Mobile already in use')</script>";
   }else{

    $sql = "INSERT INTO doctors (dname,mobile,degree,depart,start_time,end_time) VALUES ('$dname','$mobile','$degree','$depart','$starttime','$endtime')";
  if(mysqli_query($conn,$sql))
  {
    echo "<script>alert('Doctor Entry Added...!')</script>";

    echo "<script>window.location.href='dashboard.php'</script>";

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
      <a href="dashboard.php" class="logo d-flex align-items-center">
        <img src="assets/img/logo.png" alt="">
        <span class="d-none d-lg-block fs-6 text-center">Appointment Booking System</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div>
    <!-- End Logo -->

    <!-- <div class="search-bar">
      <form class="search-form d-flex align-items-center" method="POST" action="#">
        <input type="text" name="query" placeholder="Search" title="Enter search keyword">
        <button type="submit" title="Search"><i class="bi bi-search"></i></button>
      </form>
    </div> -->
    <!-- End Search Bar -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">
<!-- 
        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
        </li> -->
        <!-- End Search Icon-->

       

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="assets/img/profile-img.jpg" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2"><?php echo $username ?></span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
          

            

            <li>
              <a class="dropdown-item d-flex align-items-center" href="log_out.php">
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
        <a class="nav-link " href="dashboard.php">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->
      <li class="nav-item">
        <a class="nav-link " href="create_doctor.php">
          <i class="bi bi-person-plus"></i>
          <span>Create a Doctor</span>
        </a>
      </li>
     

     

    </ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Create a Doctor</h1>
     
    </div><!-- End Page Title -->

    <section class="section dashboard">
      <div class="row">
        <div class="col-lg-6">
             <div class="card">
            <div class="card-body">
              <h5 class="card-title">Create New Doctor</h5>

              <!-- Multi Columns Form -->
              <form class="row g-3" method="POST">
                <div class="col-md-12">
                  <label  class="form-label">Doctor Name</label>
                  <input type="text" class="form-control" name="dname" required>
                </div>
                <div class="col-md-6">
                  <label  class="form-label">Mobile</label>
                  <input type="number" class="form-control" name="mobile" required>
                </div>
                <div class="col-md-6">
                  <label  class="form-label">Qualification</label>
                 <input type="text" class="form-control" name="degree" required>
                </div>
                <div class="col-12">
                  <label  class="form-label">Department / Specialist</label>
                  <input type="text" class="form-control" name="depart" required>
                </div>
                
               <div class="col-md-6">
                 <label class="form-label">Start Time</label>
                 <input type="time" class="form-control" name="starttime" required>
               </div>
               <div class="col-md-6">
                 <label class="form-label">End Time</label>
                 <input type="time" class="form-control" name="endtime" required>
               </div>
                <div class="text-center">
                  <button class="btn btn-primary" type="submit" name="create">Create</button>
                 
                </div>
              </form><!-- End Multi Columns Form -->

            </div>
          </div>

        </div>
      </div>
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