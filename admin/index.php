<?php 
  
include 'konmysqli.php';

$today = date("Ymd");
$months=date("Ym");
$years=date("Y");


session_start();
$menu=$_GET["menu"];
date_default_timezone_set("Asia/Jakarta");
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard</title>

  <link href="https://www.bunda.co.id/uploads/1/2018-08/bunda_ico_26072555.png" rel="shortcut icon" type="image/x-icon">

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- pagination -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="plugins/summernote/summernote-bs4.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">



  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index.html" class="brand-link">
      <img src="dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">BMHS</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="dist/img/avatar2.png" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <?php if($_SESSION["cstatus"]=="Super Admin"){echo "<a href='#'' class='d-block'>Super Admin</a>";} ?>
          <?php if($_SESSION["cstatus"]=="Administrator"){echo "<a href='#'' class='d-block'>Administrator</a>";} ?>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
      <?php if($_SESSION["cstatus"]=="Super Admin"){echo "
      <li class='nav-item'><a href='index.php?menu=dashboard' class='nav-link'><i class='nav-icon fas fa-tachometer-alt'></i><p>Dashboard</p></a></li>
      <li class='nav-item'><a href='index.php?menu=pasien' class='nav-link'><i class='nav-icon fas fa-th'></i><p>Daftar Pasien</p></a></li>
      <li class='nav-item'><a href='index.php?menu=user' class='nav-link'><i class='nav-icon fas fa-user'></i><p>User</p></a></li>
      <li class='nav-item'><a href='logout.php' class='nav-link'><i class='nav-icon fas fa-power-off'></i><p>Logout</p></a></li>
      ";}
      
      else if($_SESSION["cstatus"]=="Administrator"){echo "
      <li class='nav-item'><a href='index.php?menu=dashboard' class='nav-link'><i class='nav-icon fas fa-tachometer-alt'></i><p>Dashboard</p></a></li>
      <li class='nav-item'><a href='index.php?menu=pasien' class='nav-link'><i class='nav-icon fas fa-th'></i><p>Daftar Pasien</p></a></li>
      <li class='nav-item'><a href='logout.php' class='nav-link'><i class='nav-icon fas fa-power-off'></i><p>Logout</p></a></li>
      ";}  

      else{
      echo "<li class='nav-item'><a href='login.php' class='nav-link'><i class='nav-icon fas fa-power-off'></i><p>Login</p></a></li>";}  
      ?>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
  <!-- Content Wrapper. Contains page content -->


          <?php         
            if($menu=="admin"){require_once"admin/admin.php";}
            else if($menu=="dashboard"){require_once"dashboard/dashboard.php";}
            else if($menu=="pasien"){require_once"pasien/pasien.php";}
            else if($menu=="user"){require_once"user/user.php";}
            else if($menu=="login"){require_once"login.php";}
            else if($menu=="logout"){require_once"logout.php";}
            else {echo "<script>document.location.href='login.php'</script>";}       
          ?>

              
        </div>

          </div>
        </div>
        <!--  -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->


  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<?php if($menu=="home" || $menu==""){?>
<script src="dist/jquery/jquery-3.3.1.min.js"></script><?php }?>

<script src="plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="plugins/moment/moment.min.js"></script>
<script src="plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="dist/js/pages/dashboard.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>

<!-- Load file ajax.js yang ada di folder js -->
<script src="dist/ajax/ajax.js"></script>
<!-- Live search -->
<script src="dist/search/script.js"></script>

</body>
</html>
