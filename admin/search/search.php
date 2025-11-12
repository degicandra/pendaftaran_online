<?php 
	
	include '../konmysqli.php';
	require '../function.php';
	$search = $_GET["search"];
	$batas   = 25;
	$halaman = @$_GET['halaman'];
	if(empty($halaman)){
	$posisi  = 0;
	$halaman = 1;
	}
	else{ 
	$posisi  = ($halaman-1) * $batas; 
	}
	$nama_lengkap = mysqli_query($conn, $depan)+mysqli_query($conn, $belakang);
	$sql = "SELECT * FROM data_pasien
				WHERE 
				`no_pendaftaran` LIKE '%$search%' OR
				`nama_depan` LIKE '%$search%' OR
				`tgl_lahir` LIKE '%$search%' OR
				`no_rm` LIKE '%$search%'
			ORDER BY no_pendaftaran DESC LIMIT $posisi,$batas
	";
	$list = mysqli_query($conn, $sql); 
	$no = $posisi+1;                          
?>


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
            <th>Action</th>
            </tr>
          </thead>

          <tbody>
          <?php 

          // Langkah 1. Tentukan batas,cek halaman & posisi data

          while ($hasil=mysqli_fetch_array($list)){
            $no_pendaftaran=$hasil['no_pendaftaran'];
            $nama_depan=$hasil['nama_depan'];
            $tgl_lahir=$hasil['tgl_lahir'];
            $email=$hasil['email']; 
            $no_rm=$hasil['no_rm'];                              
          ?>
          
            <tr>
              <td><?php echo "$no";  ?></td>
              <td><?php echo "$no_pendaftaran";  ?></td>
              <td><?php echo "$nama_depan"; ?></td>
              <td><?php echo "$tgl_lahir";  ?></td>
              <td><?php echo "$email";  ?></td>
		      <td><?php echo "$no_rm";  ?></td>
		      <td>
		    	<a href="<?php echo"form.html?pro=ubah&kode=$no_pendaftaran";?>" hidden=""><button class="btn btn-info btn-sm"><i class="fa fa-edit"></i> Edit</button></a>
		    	<a href=<?php echo "'pasien/form.php?pro=ubah&kode=$no_pendaftaran'";?>target="_blank"><button class="btn btn-warning btn-sm"><i class="fa fa-print"></i> Print</button></a>
		      </td>
            </tr>

          <?php
            $no++;
          } //tutup while 
          ?>

        </tbody>
      </table>
    </div>