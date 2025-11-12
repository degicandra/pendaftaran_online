<?php 
  
include 'konmysqli.php';

$today = date("Ymd");
$months=date("Ym");
$years=date("Y");

?>


<body class="hold-transition sidebar-mini layout-fixed">


  <!-- Main content -->
    

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->



        <!-- /.row -->
<div class="row">
 <div class="col-12">
  <div class="card">
   <div class="card-header">

                <!-- Main content -->
    <section class="content">
      <div class="container-fluid">

        <!-- Small boxes (Stat box) -->
        <div class="row">
            
            <!-- Statistik untuk jumlah total pendaftar -->
            <div class="col-lg-3 col-6">
              <!-- small box -->
              <div class="small-box bg-info">
                <div class="inner">
                <?php 
                  $query1     = mysqli_query($conn, "select * from data_pasien");
                  $jumlahdata    = mysqli_num_rows($query1); ?>
                  <h3><?php echo "$jumlahdata"; ?></h3>

                  <p>Total Pendaftar</p>
                </div>
                <div class="icon">
                  <i class="ion ion-stats-bars"></i>
                </div>
              </div>
            </div>
          <!-- Tutup BOX pertama -->
          
          <!-- Menampilkan jumlah pendaftar pada tahun tersebut -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-success">
              <div class="inner">
                <?php 
                $query3     = mysqli_query($conn, "select * from data_pasien WHERE `no_pendaftaran` LIKE '%$years%'");
                $jumlahtahunan    = mysqli_num_rows($query3); 
                 ?>
                <h3><?php echo "$jumlahtahunan"; ?></h3>

                <p>Year : <?php echo "<b>$years</b>"; ?></p>
              </div>
              <div class="icon">
                <i class="ion ion-checkmark"></i>
              </div>
            </div>
          </div>
          <!-- Tutup BOX Kedua (Tahunan) -->

          <!-- Menampilkan jumlah pendaftar pada BULAN tersebut -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-secondary">
              <div class="inner">
                <?php 
                $query4     = mysqli_query($conn, "select * from data_pasien WHERE `no_pendaftaran` LIKE '%$months%'");
                $jumlahbulanan    = mysqli_num_rows($query4); 
                 ?>
                <h3><?php echo "$jumlahbulanan"; ?></h3>
                <?php $bulan=date("M") ?>
                <p>Month : <?php echo "<b>$bulan</b>"; ?></p>
              </div>
              <div class="icon">
                <i class="ion ion-person-add"></i>
              </div>
            </div>
          </div>
          <!-- Tutup BOX Ketiga -->

          <!-- Menampilkan jumlah pendaftar pada HARI INI -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-danger">
              <div class="inner">
                <?php 
                $query5     = mysqli_query($conn, "select * from data_pasien WHERE `no_pendaftaran` LIKE '%$today%'");
                $jumlahharian    = mysqli_num_rows($query5); 
                 ?>
                <h3><?php echo "$jumlahharian"; ?></h3>

                <p>Today</p>
              </div>
              <div class="icon">
                <i class="ion ion-pie-graph"></i>
              </div>
            </div>
          </div>
          <!-- TUTUP BOX KEEMPAT -->

      </div>
        <!-- TUTUP STATISTIC -->

        <br>

        <h3 class="card-title">List Pendaftar : <span>(1-5 dari <?php echo "$jumlahdata"; ?> pendaftar)</span></h3>

    </div>
    <br>

    <!-- Content -->
    <div class="card-body table-responsive p-0">
      <table class="table table-hover text-nowrap">
               
          <thead>
            <tr>
            <th>No.</th>
            <th>Nomor Pendaftaran</th>
            <th>Nama Pasien</th>
            <th>Tanggal Lahir</th>
            <th>Email</th>
            <th>No. RM</th>
            </tr>
          </thead>

          <tbody>
          <?php 

          // Langkah 1. Tentukan batas,cek halaman & posisi data
          $batas   = 5;
          $halaman = @$_GET['halaman'];
          if(empty($halaman)){
            $posisi  = 0;
            $halaman = 1;
          }
   
          else{ 
            $posisi  = ($halaman-1) * $batas; 
          }

          $query  = "SELECT * FROM data_pasien ORDER BY no_pendaftaran DESC LIMIT $posisi,$batas";
          $tampil = mysqli_query($conn, $query);
          $no = $posisi+1;


          while ($data=mysqli_fetch_array($tampil)){
            $no_pendaftaran=$data['no_pendaftaran'];
            $nama_depan=$data['nama_depan'];
            $nama_belakang=$data['nama_belakang'];
            $tgl_lahir=$data['tgl_lahir'];
            $email=$data['email'];
            $no_rm=$data['no_rm'];                              
          ?>
          
            <tr>
              <td><?php echo "$no";  ?></td>
              <td><?php echo "$no_pendaftaran";  ?></td>
              <td><?php echo "$nama_depan"; echo " $nama_belakang";  ?></td>
              <td><?php echo "$tgl_lahir";  ?></td>
              <td><?php echo "$email";  ?></td>
              <td><?php echo "$no_rm";  ?></td>
            </tr>

          <?php
            $no++;
          } //tutup while 
          ?>

        </tbody>
      </table>
    </div>
    <!-- Tutup CONTENT -->

  <!-- TUtup class card header -->
  </div>

            <!-- /.card -->

          </div>
              <footer>
              <center>
              <div class="copyright-text"> 
                <p>© 2020 <a href="https://bunda.co.id/web/rsiabundajakarta">RSIA Bunda</a> Jakarta</p>
              </div>
              </center>
              </footer>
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
</body>
</html>
