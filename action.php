<?php 
session_start();
include 'konmysqli.php';

$today = date("Ymd");
$pro="simpan";
 ?>

<?php
    // cari id transaksi terakhir yang berawalan tanggal hari ini
    $query="SELECT `no_pendaftaran` FROM data_pasien WHERE `no_pendaftaran` LIKE '%$today%' ORDER BY `no_pendaftaran` DESC ";
    $q=mysqli_query($conn, $query);
    $jum=mysqli_num_rows($q);   
    $kd="RSIA";
                if($jum > 0){
                    $d=mysqli_fetch_array($q);
                    $id=$d["no_pendaftaran"];
                    $urut=substr($id,12,4);//0001
                    $nexturut=$urut+1;
                    if($nexturut<10)                    {$id="$kd".$today."000".$nexturut;}
                    if($nexturut>9 && $nexturut<100)    {$id="$kd".$today."00".$nexturut;}
                    if($nexturut>99 && $nexturut<1000)  {$id="$kd".$today."0".$nexturut;}
                    if($nexturut>999)                   {$id="$kd".$today.$nexturut;}
                }

                else{$id="$kd".$today."0001";}
                
    $no_pendaftaran=$id;
 

    $nama_depan             =$_POST['nama_depan'];
    $no_rm                  =$_POST['no_rm'];
    $tempat_lahir           =$_POST['tempat_lahir'];
    $tgl_lahir              =$_POST['tgl_lahir'];
    $jenis_kelamin          =$_POST['jenis_kelamin'];
    $goldar                 =$_POST['goldar'];
    $agama                  =$_POST['agama'];
    $kewarganegaraan        =$_POST['kewarganegaraan'];
    $status                 =$_POST['status'];
    $tgl_menikah            =$_POST['tgl_menikah'];
    $id_ktp                 =$_POST['id_ktp'];
    $alamat                 =$_POST['alamat'];
    $no_telp                =$_POST['no_telp'];
    $email                  =$_POST['email'];
    $nama_perusahaan        =$_POST['nama_perusahaan'];
    $jabatan                =$_POST['jabatan'];
    $telp_perusahaan        =$_POST['telp_perusahaan'];


    $nama_ortu              =$_POST['nama_ortu'];
    $tempat_lahir_ortu      =$_POST['tempat_lahir_ortu'];
    $tgl_lahir_ortu         =$_POST['tgl_lahir_ortu'];
    $jenkel_ortu            =$_POST['jenkel_ortu'];
    $goldar_ortu            =$_POST['goldar_ortu'];
    $agama_ortu             =$_POST['agama_ortu'];
    $kewarganegaraan_ortu   =$_POST['kewarganegaraan_ortu'];
    $id_ortu                =$_POST['id_ortu'];
    $alamat_ortu            =$_POST['alamat_ortu'];
    $no_telp_ortu           =$_POST['no_telp_ortu'];
    $email_ortu             =$_POST['email_ortu'];
    $nama_perusahaan_ortu   =$_POST['nama_perusahaan_ortu'];
    $jabatan_ortu           =$_POST['jabatan_ortu'];
    $telp_perusahaan_ortu   =$_POST['telp_perusahaan_ortu'];
    
    $nama_ekon              =$_POST['nama_ekon'];
    $hubungan               =$_POST['hubungan'];
    $alamat_ekon            =$_POST['alamat_ekon'];
    $no_telp_ekon           =$_POST['no_telp_ekon'];
    $email_ekon             =$_POST['email_ekon'];

    $dokter_tujuan             =$_POST['dokter_tujuan'];
   

$sql=" INSERT INTO data_pasien (
no_pendaftaran,
no_rm,
nama_depan ,
tempat_lahir ,
tgl_lahir ,
jenis_kelamin ,
goldar,
agama ,
kewarganegaraan ,
status ,
tgl_menikah ,
id_ktp , 
foto_ktp ,
alamat ,
no_telp ,
email ,
nama_perusahaan ,
jabatan ,
telp_perusahaan ,
nama_ortu ,
tempat_lahir_ortu ,
tgl_lahir_ortu ,
jenkel_ortu ,
goldar_ortu ,
agama_ortu ,
kewarganegaraan_ortu ,
id_ortu ,
alamat_ortu ,
no_telp_ortu , 
email_ortu ,
nama_perusahaan_ortu , 
jabatan_ortu ,
telp_perusahaan_ortu ,
nama_ekon ,
hubungan ,
alamat_ekon ,
no_telp_ekon ,
email_ekon ,
dokter_tujuan
) 

VALUES (
'$no_pendaftaran' ,
'$no_rm' ,
'$nama_depan' ,
'$tempat_lahir' ,
'$tgl_lahir' ,
'$jenis_kelamin' ,
'$goldar',
'$agama' ,
'$kewarganegaraan' ,
'$status' ,
'$tgl_menikah' ,
'$id_ktp' ,
'$foto_ktp' ,
'$alamat' ,
'$no_telp' ,
'$email' ,
'$nama_perusahaan' ,
'$jabatan' ,
'$telp_perusahaan' ,
'$nama_ortu' ,
'$tempat_lahir_ortu' ,
'$tgl_lahir_ortu' ,
'$jenkel_ortu' ,
'$goldar_ortu' ,
'$agama_ortu' ,
'$kewarganegaraan_ortu' ,
'$id_ortu' ,
'$alamat_ortu' ,
'$no_telp_ortu', 
'$email_ortu' ,
'$nama_perusahaan_ortu', 
'$jabatan_ortu' ,
'$telp_perusahaan_ortu' ,
'$nama_ekon' ,
'$hubungan' ,
'$alamat_ekon' ,
'$no_telp_ekon' ,
'$email_ekon' ,
'$dokter_tujuan'
)
";


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Colorlib Templates">
    <meta name="author" content="Colorlib">
    <meta name="keywords" content="Colorlib Templates">

    <!-- Title Page-->
    <title>Success</title>

    <link href="https://www.bunda.co.id/uploads/1/2018-08/bunda_ico_26072555.png" rel="shortcut icon" type="image/x-icon">
    
    <!-- Icons font CSS-->
    <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <!-- Font special for pages-->
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Vendor CSS-->
    <link href="vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="vendor/datepicker/daterangepicker.css" rel="stylesheet" media="all">

    <!-- Main CSS-->
    <link href="css/main.css" rel="stylesheet" media="all">
</head>

<body>

    <div class="page-wrapper bg-gra-02 p-t-130 p-b-100 font-poppins">
        <div class="wrapper wrapper--w680">

            <div class="card card-4">
                <div class="card-body">
                    <h2 class="title"></h2>
                    <form action="" method="POST">
                                <div class="input-group">
                                <center>
                                    
                                    <?php
                                    if($_GET["pro"]=="ubah"){
                                      $no_pendaftaran=$_GET["kode"];
                                      $sql="SELECT * FROM data_pasien where `no_pendaftaran`='$no_pendaftaran'";
                                      $d=getField($conn,$sql);
                                         $no_pendaftaran  =$d["no_pendaftaran"];
                                         $no_pendaftaran0 =$d["no_pendaftaran"];
                                         $nama_depan      =$d["nama_depan"];
                                         
                                         $pro="ubah";
                                                 
                                    }
                                    ?>

                                    <?php 

                                    if ($conn->query($sql) === TRUE) {?>
                                         <h4>Pendaftaran Sukses</h4>
                                         <?php
                                         echo "<br>Nomor Pendaftaran Anda adalah :<br>";
                                         echo "<h3><b>$no_pendaftaran</b></h3>";
                                         
                                        ?>

                                </center>
                                
                                <br>
                                <center>
                                Tunjukan nomer pendaftaran anda ke bagian pendaftaran RSIA Bunda Jakarta<br><br>
                                Terimakasih atas ketersediaan anda untuk mengisi formulir ini. <br>Semua informasi tersebut akan kami jaga kerahasiaannya.<br><br><br>


                                <a href=<?php echo "'https://api.whatsapp.com/send?phone=6283878599006&text=No%20Pendaftaran%20:%20*$no_pendaftaran*%0ATelah%20Terdaftar!!!%0A%0AAtas%20Nama%20:%20$nama_depan'";?>target="_blank"><img src="https://www.divingseasafari.com/wp-content/uploads/2019/08/whatsapp-button.png" style="width: 40%;height: 40%;"></a>

                                </center>

                                <?php 
                                        }
                                        else {
                                          echo "Error: " . $sql . "<br>" . $conn->error;
                                        }

                                ?>
                                </div>
                            </div>
                        </div>  
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- Jquery JS-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <!-- Vendor JS-->
    <script src="vendor/select2/select2.min.js"></script>
    <script src="vendor/datepicker/moment.min.js"></script>
    <script src="vendor/datepicker/daterangepicker.js"></script>

    <!-- Main JS-->
    <script src="js/global.js"></script>

<?php 

function getField($conn,$sql){
    $rs=$conn->query($sql);
    $rs->data_seek(0);
    $d= $rs->fetch_assoc();
    $rs->free();
    return $d;
}

function getData($conn,$sql){
    $rs=$conn->query($sql);
    $rs->data_seek(0);
    $arr = $rs->fetch_all(MYSQLI_ASSOC);
    //foreach($arr as $row) {
    //  echo $row['nama_kelas'] . '*<br>';
    //}
    
    $rs->free();
    return $arr;
}

 ?>

</body><!-- This templates was made by Colorlib (https://colorlib.com) -->

</html>
<!-- end document-->