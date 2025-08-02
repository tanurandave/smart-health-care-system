<?php
error_reporting(0);
include("connect.php");
session_start();
if($_SESSION["username"]==true)
{
$username=$_SESSION["username"];

}else{
header("location:index.php");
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
            <img src="assets/img/profile-img.jpg" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2"><?php echo $username?></span>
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
        <a class="nav-link " href="single_report.php">
          <i class="bi bi-calendar"></i>
          <span>Report by Doctor</span>
        </a>
      </li>
     

     

    </ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Report by Doctor</h1>
     
    </div><!-- End Page Title -->
 
    <section class="section dashboard">
      <form class="row" method="POST">
          <!-- Recent Sales -->
            <div class="col-12">
              <div class="card recent-sales overflow-auto">
                <div class="card-body">
                  <h5 class="card-title">Report by Doctor and Date Range</h5>
                    
                    <table width="60%" cellpadding="5px" class="mx-auto">
                      <tr>
                        <td width="20%">
                          <div class="mb-3">
                          <label class="form-label">Doctor Name</label>
                           <select class="form-select" name="dnameinfo" required>
                             <?php 
                              echo $_POST['dnameinfo'] =='' ? null : '<option disabled selected>'.$_POST['dnameinfo'].'</option>';
                               ?>
                              <?php 
                             echo $_POST['dnameinfo']==''? '<option disabled selected>--- Select Doctor ---</option>' : '<option disabled>--- Select Doctor ---</option>';
                              ?>

                            <?php 
                            $sql = "SELECT * FROM doctors";
                            $result = mysqli_query($conn,$sql);
                            while($row = mysqli_fetch_array($result))
                            {
                              $selecteddname = $row["dname"];
                            ?>
                            <option value="<?php echo $selecteddname ?>"><?php echo $selecteddname ?></option>
                            <?php } ?>
                           </select>
                          </div>
                        </td>
                        <td width="20%">
                        <div class="mb-3">
                        <label class="form-label">From Date</label>
                        <input type="date" class="form-control shadow-none" name="fromdate" value="<?php echo $_POST['fromdate']?>" required>
                        </div>
                        </td>
                       
                        <td width="20%">
                          <div class="mb-3">
                             <label class="form-label">To Date</label>
                         <input type="date" class="form-control shadow-none" name="todate" value="<?php echo $_POST['todate']?>" required>
                          </div>
                        </td>
                       </tr>
                       <tr>
                         <td colspan="3" class="text-center">
                           <button type="submit" class="btn btn-primary " name="fetch">Submit</button>
                          <button type="button" class="btn btn-danger" onclick="return window.location.href='single_report.php'">Reset</button>

                         </td>
                       </tr>
                    </table>
                  <table class="table table-borderless datatable">
                    <thead>
                      <tr>
                        <th scope="col">Sr No</th>
                        <th scope="col">Patient Name</th>
                        <th scope="col">Age</th>
                        <th scope="col">Gender</th>
                        <th scope="col">Mobile</th>
                        <th scope="col">Appointment Date</th>
                        <th scope="col">Status</th>
                       
                      </tr>
                    </thead>
                    <tbody>
                      <?php 
                      $srno = 1; 
                      $dnameinfo = $_POST["dnameinfo"];
                      $fromdate =$_POST["fromdate"];
                      $todate =$_POST["todate"];
                   
                     $sql = "SELECT * FROM booking WHERE status='Completed' && dname='$dnameinfo' && adate >= '$fromdate' && adate <= '$todate'";
                     $result = mysqli_query($conn,$sql);
                     while($row = mysqli_fetch_array($result))
                     {
                        
                         $uname=$row["uname"];
                         $age=$row["age"];
                         $gender=$row["gender"];
                         $umobile=$row["umobile"];
                         $adate=$row["adate"];
                         $pstatus =$row["status"];
                         
                      ?>
                      <tr>
                        <th scope="row"><?php echo $srno ?></th>
                        <td><?php echo $uname ?></td>
                        <td><?php echo $age ?></td>
                        <td><?php echo $gender ?></td>
                        <td><?php echo $umobile  ?></td>
                        <td><?php echo date('d/m/Y',strtotime($adate)) ?></td>
                        <td><span class="badge bg-success"><?php echo $pstatus ?></span></td>
                       
                      </tr>
                    <?php $srno++; } ?>
                      </tr>
                    </tbody>
                  </table>

                </div>

              </div>
            </div><!-- End Recent Sales -->

         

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