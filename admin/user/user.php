<body class="hold-transition sidebar-mini layout-fixed">

<?php
$pro="submit";
include 'konmysqli.php';
?>

  <!-- Main content -->
    

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Users</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">User</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <?php

    $sql="SELECT kode_user FROM tb_user ORDER BY kode_user DESC";
    $q=mysqli_query($conn, $sql);
    $jum=mysqli_num_rows($q);
    $kd="USR";
      if($jum > 0){
        $d=mysqli_fetch_array($q);
        $idmax=$d["kode_user"];
        $nexturut=$urut+1;
        $urut=substr($idmax,3,3)+1;//001

          if($netxurut<10)          {$idmax="$kd"."00".$urut;}
          if($nexturut>9 && $nexturut<100)  {$idmax="$kd"."0".$urut;}
          if($nexturut>99)          {$idmax="$kd".$urut;}
      }
      else{$idmax="$kd"."001";}
      
    $kode_user=$idmax;
    ?>

    <div class="row">
     <div class="col-12">
      <div class="card">
       <div class="card-header">

                    <!-- Main content -->
        <section class="content">
          <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            <div class="row">
                
                <form action="user/newuser.php" method="post" enctype="multipart/form-data">
                  <table class="table">

                  <tr>
                  <td width="126"><label for="kode_user">Kode User</label>
                  <td width="10">:
                  <td width="441" colspan="2"><b><?php echo $kode_user;?></b>
                  </tr>

                  <tr>
                  <td><label for="nama_user">Nama User</label>
                  <td>:
                  <td colspan="2"><input name="nama_user" class="form-control" type="text" autocomplete="off" id="nama_user" value="<?php echo $nama_user;?>" size="30" /></td>
                  </tr>

                  <tr>
                  <td height="24"><label for="email">Email</label>
                  <td>:<td colspan="2"><input name="email" type="text" class="form-control" autocomplete="off" id="email" value="<?php echo $email;?>" size="30" />
                  </td>
                  </tr>

                  <tr>
                  <td height="24"><label for="telepon">Telepon</label>
                  <td>:
                  <td><input name="telepon" type="text" id="telepon" class="form-control" autocomplete="off" value="<?php echo $telepon;?>" size="30" />
                    <label for="kode_barang"></label></td>
                  </tr>

                  <tr>
                  <td height="24"><label for="username">Username</label>
                  <td>:<td colspan="2"><input name="username" type="text" class="form-control" autocomplete="off" id="username" value="<?php echo $username;?>" size="30" />
                  </td>
                  </tr>
                  <tr>
                  <td height="24"><label for="password">Password</label>
                  <td>:<td colspan="2"><input name="password" type="password" class="form-control" id="password" value="<?php echo $password;?>" size="30" />
                  </td>
                  </tr>

                  <tr>
                  <td><label for="status">Auth</label>
                  <td>:<td colspan="2">
                  <label class="custom-control custom-radio custom-control-inline">
                  <input type="radio"  class="custom-control-input" name="status" id="status"  checked="checked" value="Super Admin" <?php if($status=="Super Admin"){echo"checked";}?>/><span class="custom-control-label">Super Admin</span> 
                  </label>
                  <label class="custom-control custom-radio custom-control-inline">
                  <input type="radio" class="custom-control-input" name="status" id="status" value="Administrator" <?php if($status=="Administrator"){echo"checked";}?>/><span class="custom-control-label">Administrator</span>
                  </label>
                  </td></tr>

                  <tr>
                  <td>
                  <td>
                  <td colspan="2">  <input name="submit" type="submit" id="submit" value="Simpan" />
                          <input name="pro" type="hidden" id="pro" value="<?php echo $pro;?>" />
                          <input name="kode_user" type="hidden" id="kode_user" value="<?php echo $kode_user;?>" />
                          <input name="kode_user0" type="hidden" id="kode_user0" value="<?php echo $kode_user0;?>" />
                          <a href="?menu=user"><input name="Batal" type="button" id="Batal" value="Batal" /></a>
                  </td></tr>
                  </table>
                  </form>
            </div>
            <!-- tutup CLASS ROW -->
           <div id="accordion">
            <div class="card">
              <div class="card-header">
                <a class="collapsed card-link" data-toggle="collapse" data-parent="#accordion" href="#collapseThree">
                  List of Users
                </a>
              </div>
              <div id="collapseThree" class="collapse">
                <div class="card-body">
                  <div class="container-fluid">
                    <div class="row">
                      <table class="table table-hover text-nowrap">
                        <thead>
                          <tr bgcolor="#7affa2">
                            <th>No.</th>
                            <th>Kode User</th>
                            <th>Username</th>
                            <th>Nama User</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Status</th>
                            <th><center>Action</center></th>
                          </tr>

                          <?php 
                          // Langkah 1. Tentukan batas,cek halaman & posisi data
                          $batas   = 10;
                          $halaman = @$_GET['halaman'];
                          if(empty($halaman)){
                          $posisi  = 0;
                          $halaman = 1;
                          }
                          else{ 
                          $posisi  = ($halaman-1) * $batas; 
                          }

                          $query  = "SELECT * FROM tb_user ORDER BY status DESC LIMIT $posisi,$batas";
                          $tampil = mysqli_query($conn, $query);
                          $no = $posisi+1;

                          while ($data=mysqli_fetch_array($tampil)){

                           $kode_user=$data['kode_user'];
                           $username=$data['username'];
                           $nama_user=$data['nama_user'];
                           $email=$data['email'];
                           $telepon=$data['telepon'];
                           $status=$data['status'];
                                                         
                          ?>
                            <tr>
                              <td><?php echo "$no";  ?></td>
                              <td><?php echo "$kode_user";  ?></td>
                              <td><?php echo "$username"; ?></td>
                              <td><?php echo "$nama_user";  ?></td>
                              <td><?php echo "$email";  ?></td>
                              <td><?php echo "$telepon";  ?></td>
                              <td><?php echo "$status";  ?></td>
                              <td><center>
                              <a href=""><button class="btn btn-info btn-sm" hidden=""><i class="fa fa-edit"></i> Edit</button></a>
                              <a href=""><button class="btn btn-danger btn-sm" hidden=""><i class="fa fa-trash"></i> Delete</button></a>
                              </center></td>
                            </tr>

                          <?php

                            $no++;
                            }
                          ?>

                        </thead>
                      </table>
                    </div>
                  </div> 
                </div>
              </div>
            </div>
          </div>

            
            

          </div>
          <!-- tutup Class container fluid -->
        </section>
         <!-- tutup Section -->
       </div>
      </div>
     </div>
    </div>  

  </div>