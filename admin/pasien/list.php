<?php 

include '../konmysqli.php';
$pro="simpan";
$menu=$_GET["menu"];
// Langkah 1. Tentukan batas,cek halaman & posisi data
$batas   = 25;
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
 $tgl_lahir=$data['tgl_lahir'];
 $email=$data['email'];
 $no_rm=$data['no_rm'];
                               
?>

<?php
if($_GET["pro"]=="ubah"){
  $no_pendaftaran=$_GET["kode"];
  $sql="SELECT * FROM data_pasien where `no_pendaftaran`='$no_pendaftaran'";
  $d=getField($conn,$sql);
     $no_pendaftaran  =$d["no_pendaftaran"];
     $no_pendaftaran0 =$d["no_pendaftaran"];
     $nama_depan      =$d["nama_depan"];
     $tempat_lahir    =$d["tempat_lahir"];
     $tgl_lahir       =$d["tgl_lahir"];
     $jenis_kelamin   =$d["jenis_kelamin"];
     $goldar          =$d["goldar"];
     $agama           =$d["agama"];
     $kewarganegaraan =$d["kewarganegaraan"];
     $status          =$d["status"];
     $tgl_menikah     =$d["tgl_menikah"];
     $id_ktp          =$d["id_ktp"];
     $alamat          =$d["alamat"];
     $no_telp         =$d["no_telp"];
     $email           =$d["email"];
     $jabatan         =$d["jabatan"];
     $nama_perusahaan =$d["nama_perusahaan"];
     $telp_perusahaan =$d["telp_perusahaan"];
     $no_rm           =$d["no_rm"];

     $nama_ortu              =$d["nama_ortu"];
     $tempat_lahir_ortu      =$d["tempat_lahir_ortu"];
     $tgl_lahir_ortu         =$d["tgl_lahir_ortu"];
     $jenkel_ortu            =$d["jenkel_ortu"];
     $goldar_ortu            =$d["goldar_ortu"];
     $agama_ortu             =$d["agama_ortu"];
     $kewarganegaraan_ortu   =$d["kewarganegaraan_ortu"];
     $id_ortu                =$d["id_ortu"];
     $alamat_ortu            =$d["alamat_ortu"];
     $no_telp_ortu           =$d["no_telp_ortu"];
     $email_ortu             =$d["email_ortu"];
     $nama_perusahaan_ortu   =$d["nama_perusahaan_ortu"];
     $jabatan_ortu           =$d["jabatan_ortu"];
     $telp_perusahaan_ortu   =$d["telp_perusahaan_ortu"];
     
     $nama_ekon              =$d["nama_ekon"];
     $hubungan               =$d["hubungan"];
     $alamat_ekon            =$d["alamat_ekon"];
     $no_telp_ekon           =$d["no_telp_ekon"];
     $email_ekon             =$d["email_ekon"];

     $dokter_tujuan             =$d["dokter_tujuan"];
     
     $pro="ubah";
             
}
?>

  <tr>
    <td><?php echo "$no";  ?></td>
    <td><?php echo "$no_pendaftaran";  ?></td>
    <td><?php echo "$nama_depan"; echo " $nama_belakang";  ?></td>
    <td><?php echo "$tgl_lahir";  ?></td>
    <td><?php echo "$email";  ?></td>
    <td><?php echo "$no_rm";  ?></td>
    <td><center>
      <a href=<?php echo"form.html?pro=ubah&kode=$no_pendaftaran";?>><button class="btn btn-info btn-sm"  hidden="" value="simpan" id="simpan"><i class="fa fa-edit"></i> Edit</button></a>
      <a href=<?php echo "'pasien/form.php?pro=ubah&kode=$no_pendaftaran'";?>target="_blank"><button class="btn btn-warning btn-sm"><i class="fa fa-print"></i> Print</button></a>
    </center>
    <form action="" method="post" enctype="multipart/form-data">
        <input name="pro" type="hidden" id="pro" value="<?php echo $pro;?>" />
        <input name="no_pendaftaran" type="hidden" id="no_pendaftaran" value="<?php echo $no_pendaftaran;?>" />
        <input name="no_pendaftaran0" type="hidden" id="no_pendaftaran0" value="<?php echo $no_pendaftaran0;?>" />
    </form>
    </td>
  </tr>

<?php

  $no++;
  }
?>