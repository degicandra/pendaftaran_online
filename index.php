<!DOCTYPE html>
<html lang="en">

<?php 

require_once"konmysqli.php";

?>

<head>
    <!-- Required meta tags-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Colorlib Templates">
    <meta name="author" content="Colorlib">
    <meta name="keywords" content="Colorlib Templates">

    <!-- Title Page-->
    <title>Form Pendaftaran</title>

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

                    <img src="https://halo.bunda.co.id/assets/img/logo.rsiabundajakarta.png" style="width: 30%; height: 30%; float: right;">

                    <img src="https://www.bunda.co.id/assets/img/modif/Horizontal_color_400.png" style="width: 30%; height: 30%; float: left;">
                    

                    <br>
                    <br>
                    <br>
                    <br>
                    <h2 class="title">Form Pendaftaran</h2>
                    <h6><p style="color:#FF0000";>Kolom bertanda * wajib diisi</p></h6><br>
                    <form action="action.php" method="POST">
                        <div class="row row-space">
                            <div class="col-2">
                                <div class="input-group">
                                    <label class="label"><span>*) </span>Nama Pasien</label>
                                    <input class="input--style-4" type="text" name="nama_depan" maxlength="50" required>
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="input-group">
                                    <label class="label">No Rekam Medis</label>
                                    <input class="input--style-4" type="text" name="no_rm" maxlength="10">
                                </div>
                            </div>
                        </div>
                        <div class="row row-space">
                        <div class="col-2">
                                 <div class="input-group">
                                    <label class="label"><span>*) </span>Tempat Lahir</label>
                                    <input class="input--style-4" type="text" name="tempat_lahir" required>
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="input-group">
                                    <label class="label"><span>*) </span>Tanggal Lahir</label>
                                    <div class="input-group-icon">
                                        <input class="input--style-4 js-datepicker" type="text" name="tgl_lahir" autocomplete="off" required>
                                        <i class="zmdi zmdi-calendar-note input-icon js-btn-calendar"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row row-space">
                            <div class="col-2">
                            <div class="input-group">
                                    <label class="label"><span>*) </span>Jenis Kelamin</label>
                                    <div class="p-t-10" required>
                                        <label class="radio-container m-r-45">Laki-laki
                                            <input type="radio" name="jenis_kelamin" value="Laki-laki">
                                            <span class="checkmark"></span>
                                        </label>
                                        <label class="radio-container">Perempuan
                                            <input type="radio" name="jenis_kelamin" value="Perempuan">
                                            <span class="checkmark"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="input-group">
                                    <label class="label">Golongan Darah</label>
                                    <input class="input--style-4" type="text" name="goldar">
                                </div>
                            </div>
                        </div>
                        <div class="row row-space">
                            <div class="col-2">
                            <div class="input-group">
                            <label class="label">Agama</label>
                            <div class="rs-select2 js-select-simple select--no-search">
                                <select name="agama">
                                    <option disabled="disabled" selected="selected">Pilih Agama</option>
                                    <option value="Islam">Islam</option>
                                    <option value="Protestan">Protestan</option>
                                    <option value="Katholik">Katholik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Konghucu">Konghucu</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                                <div class="select-dropdown"></div>
                            </div>
                        </div>
                            </div>
                            <div class="col-2">
                                <div class="input-group">
                                    <label class="label">Kewarganegaraan</label>
                                    <input class="input--style-4" type="text" name="kewarganegaraan">
                                </div>
                            </div>
                        </div>
                        <div class="row row-space">
                            <div class="col-2">
                            <div class="input-group">
                            <label class="label">Status</label>
                            <div class="rs-select2 js-select-simple select--no-search">
                                <select name="status">
                                    <option disabled="disabled" selected="selected">Status Pernikahan</option>
                                    <option value="Belum Menikah">Belum Menikah</option>
                                    <option value="Menikah">Menikah</option>
                                </select>
                                <div class="select-dropdown"></div>
                            </div>
                        </div>
                            </div>
                            <div class="col-2">
                                <div class="input-group">
                                    <label class="label">Tanggal Menikah</label>
                                    <div class="input-group-icon">
                                        <input class="input--style-4 js-datepicker" type="text" name="tgl_menikah" autocomplete="off">
                                        <i class="zmdi zmdi-calendar-note input-icon js-btn-calendar"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row row-space">
                            <div class="col-2">
                                <div class="input-group">
                                    <label class="label">KTP/ID No./Passport</label>
                                    <input class="input--style-4" type="text" name="id_ktp">
                                </div>
                            </div>
                            
                        </div>
                        <div class="input-group">
                            <label class="label"><span>*) </span>Alamat</label>
                            <textarea class="input--style-4" name="alamat" rows="2" required></textarea>
                        </div>
                        <div class="row row-space">
                            <div class="col-2">
                                <div class="input-group">
                                    <label class="label"><span>*) </span>No. Telp</label>
                                    <input class="input--style-4" type="text" name="no_telp" required>
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="input-group">
                                    <label class="label">Email</label>
                                    <input class="input--style-4" type="text" name="email">
                                </div>
                            </div>
                        </div>
                        <div class="input-group">
                            <label class="label">Nama Perusahaan</label>
                            <input class="input--style-4" type="text" name="nama_perusahaan">
                        </div>
                        <div class="row row-space">
                            <div class="col-2">
                                <div class="input-group">
                                    <label class="label">Pekerjaan/Jabatan</label>
                                    <input class="input--style-4" type="text" name="jabatan">
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="input-group">
                                    <label class="label">Telp. Perusahaan</label>
                                    <input class="input--style-4" type="text" name="telp_perusahaan">
                                </div>
                            </div>
                        </div>
                        <br>
                        <hr>
                        <br>

                        <h3>Data Orangtua</h3>
                        <br>

                        <div class="input-group">
                            <label class="label"><span>*) </span>Nama Orangtua</label>
                            <input class="input--style-4" type="text" name="nama_ortu" required>
                        </div>
                        <div class="row row-space">
                        <div class="col-2">
                                 <div class="input-group">
                                    <label class="label">Tempat Lahir</label>
                                    <input class="input--style-4" type="text" name="tempat_lahir_ortu">
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="input-group">
                                    <label class="label"><span>*) </span>Tanggal Lahir</label>
                                    <div class="input-group-icon">
                                        <input class="input--style-4 js-datepicker" type="text" name="tgl_lahir_ortu" autocomplete="off" required>
                                        <i class="zmdi zmdi-calendar-note input-icon js-btn-calendar"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row row-space">
                            <div class="col-2">
                            <div class="input-group">
                                    <label class="label"><span>*) </span>Jenis Kelamin</label>
                                    <div class="p-t-10">
                                        <label class="radio-container m-r-45">Laki-laki
                                            <input type="radio" name="jenkel_ortu" value="Laki-laki">
                                            <span class="checkmark"></span>
                                        </label>
                                        <label class="radio-container">Perempuan
                                            <input type="radio" name="jenkel_ortu" value="Perempuan">
                                            <span class="checkmark"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="input-group">
                                    <label class="label">Golongan Darah</label>
                                    <input class="input--style-4" type="text" name="goldar_ortu">
                                </div>
                            </div>
                        </div>
                        <div class="row row-space">
                            <div class="col-2">
                            <div class="input-group">
                            <label class="label">Agama</label>
                            <div class="rs-select2 js-select-simple select--no-search">
                                <select name="agama_ortu">
                                    <option disabled="disabled" selected="selected">Pilih Agama</option>
                                    <option value="Islam">Islam</option>
                                    <option value="Protestan">Protestan</option>
                                    <option value="Katholik">Katholik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Konghucu">Konghucu</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                                <div class="select-dropdown"></div>
                            </div>
                        </div>
                            </div>
                            <div class="col-2">
                                <div class="input-group">
                                    <label class="label">Kewarganegaraan</label>
                                    <input class="input--style-4" type="text" name="kewarganegaraan_ortu">
                                </div>
                            </div>
                        </div>
                        <div class="input-group">
                            <label class="label">KTP/ID No./Passport</label>
                            <input class="input--style-4" type="text" name="id_ortu">
                        </div>
                        <div class="input-group">
                            <label class="label"><span>*) </span>Alamat</label>
                            <textarea class="input--style-4" name="alamat_ortu" rows="2" required></textarea>
                        </div>
                        <div class="row row-space">
                            <div class="col-2">
                                <div class="input-group">
                                    <label class="label"><span>*) </span>No. Telp</label>
                                    <input class="input--style-4" type="text" name="no_telp_ortu" required>
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="input-group">
                                    <label class="label">Email</label>
                                    <input class="input--style-4" type="text" name="email_ortu">
                                </div>
                            </div>
                        </div>
                        <div class="input-group">
                            <label class="label">Nama Perusahaan</label>
                            <input class="input--style-4" type="text" name="nama_perusahaan_ortu">
                        </div>
                        <div class="row row-space">
                            <div class="col-2">
                                <div class="input-group">
                                    <label class="label">Pekerjaan/Jabatan</label>
                                    <input class="input--style-4" type="text" name="jabatan_ortu">
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="input-group">
                                    <label class="label">Telp. Perusahaan</label>
                                    <input class="input--style-4" type="text" name="telp_perusahaan_ortu">
                                </div>
                            </div>
                        </div>
                            <br>
                            <hr>
                            <br>

                        <h3>Kontak yang dapat dihubungi dalam keadaan darurat</h3>
                        <br>    

                        <div class="row row-space">
                            <div class="col-2">
                                <div class="input-group">
                                    <label class="label"><span>*) </span>Nama yang dapat dihubungi</label>
                                    <input class="input--style-4" type="text" name="nama_ekon" required>
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="input-group">
                                    <label class="label"><span>*) </span>Hubungan Kekeluargaan</label>
                                    <input class="input--style-4" type="text" name="hubungan" required>
                                </div>
                            </div>
                        </div>
                        <div class="input-group">
                            <label class="label"><span>*) </span>Alamat</label>
                            <textarea class="input--style-4" name="alamat_ekon" rows="2" required></textarea>
                        </div>
                        <div class="row row-space">
                            <div class="col-2">
                                <div class="input-group">
                                    <label class="label"><span>*) </span>No. Telp</label>
                                    <input class="input--style-4" type="text" name="no_telp_ekon" required>
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="input-group">
                                    <label class="label">Email</label>
                                    <input class="input--style-4" type="text" name="email_ekon">
                                </div>
                            </div>
                        </div>
                        <br>
                        <hr>
                        <br>
                        <div class="input-group">
                        <label class="label">Dokter yang dituju</label>
                            <div class="rs-select2 js-select-simple select--no-search">
                                <select name="dokter_tujuan" class="form-control">
                                <option disabled="disabled" selected="selected">Pilih Dokter</option>
                                    <optgroup label="Anak">
                                        <option value="dr. ABDULLAH REZA Sp.A">dr. ABDULLAH REZA Sp.A</option>
                                        <option value="dr. ADHI TEGUH PERMA ISKANDAR Sp A">dr. ADHI TEGUH PERMA ISKANDAR Sp A</option>
                                        <option value="dr. ANDI NANIS S SpA">dr. ANDI NANIS S SpA</option>
                                        <option value="Dr. dr. ARIANI DEWI WIDODO Sp.A (K)">Dr. dr. ARIANI DEWI WIDODO Sp.A (K)</option>
                                        <option value="dr. DEDI WILSON MCH PUAR SpA">dr. DEDI WILSON MCH PUAR SpA</option>
                                        <option value="dr. DIMPLE NAGRANI Sp.A">dr. DIMPLE NAGRANI Sp.A</option>
                                        <option value="dr. HERBOWO AGUNG SOETOMENGGOLO Sp.A (K)">dr. HERBOWO AGUNG SOETOMENGGOLO Sp.A (K)</option>
                                        <option value="dr. KEMAS FIRMAN SpA(K)">dr. KEMAS FIRMAN SpA(K)</option>
                                        <option value="dr. KLARA YULIARTI SpA(K)">dr. KLARA YULIARTI SpA(K)</option>
                                        <option value="dr. MARKUS M DANUSANTOSO SpA">dr. MARKUS M DANUSANTOSO SpA</option>
                                        <option value="dr. MERI YANTI Sp A">dr. MERI YANTI Sp A</option>
                                        <option value="dr. MELANIE Y.ISKANDAR SpA">dr. MELANIE Y.ISKANDAR SpA</option>
                                        <option value="dr. NANA KARNAEN SpA">dr. NANA KARNAEN SpA</option>
                                        <option value="dr. I.G.AYU PARTIWI SpA, MARS">dr. I.G.AYU PARTIWI SpA, MARS</option>
                                        <option value="dr. RIFAN FAUZIE SPA">dr. RIFAN FAUZIE SPA</option>
                                        <option value="Prof. dr. RINI SEKARTINI SpA(K)">Prof. dr. RINI SEKARTINI SpA(K)</option>
                                        <option value="dr. RATNO JUNIARTO SpA">dr. RATNO JUNIARTO SpA</option>
                                        <option value="dr. YULI YAFRI RAZAK SpA">dr. YULI YAFRI RAZAK SpA</option>
                                    </optgroup>
                                    <optgroup label="Obsgyn">
                                        <option value="dr. ARIE ADRIANUS POLIM SpOG">dr. ARIE ADRIANUS POLIM SpOG</option>
                                        <option value="dr. ADITYA KUSUMA SpOG">dr. ADITYA KUSUMA SpOG</option>
                                        <option value="dr. ANGGIA MELANIE LUBIS SpOG">dr. ANGGIA MELANIE LUBIS SpOG</option>
                                        <option value="dr. CAROLINE HUTOMO SpOG">dr. CAROLINE HUTOMO SpOG</option>
                                        <option value="dr. CEPI TEGUH P SpOG">dr. CEPI TEGUH P SpOG</option>
                                        <option value="dr. DERADJAT MUCHARAM S Sp.OG">dr. DERADJAT MUCHARAM S Sp.OG</option>
                                        <option value="dr. GORGA I. V. W. UDJUNG Sp.OG">dr. GORGA I. V. W. UDJUNG Sp.OG</option>
                                        <option value="PROF. DR. I. OETAMA MARSIS SpOG">PROF. DR. I. OETAMA MARSIS SpOG</option>
                                        <option value="dr. IRHAM SUHEIMI SpOG">dr. IRHAM SUHEIMI SpOG</option>
                                        <option value="dr. IVANDER R. UTAMA SpOG">dr. IVANDER R. UTAMA SpOG</option>
                                        <option value="dr. IVAN RIZAL SINI SpOG">dr. IVAN RIZAL SINI SpOG</option>
                                        <option value="DR. med. M. J. JOSOPRAWIRO SpOG">DR. med. M. J. JOSOPRAWIRO SpOG</option>
                                        <option value="dr. MUDHA FARSYAH SpOG">dr. MUDHA FARSYAH SpOG</option>
                                        <option value="dr. MERRY AMELYA P.S Sp.OG">dr. MERRY AMELYA P.S Sp.OG</option>
                                        <option value="dr. NANA AGUSTINA SpOG">dr. NANA AGUSTINA SpOG</option>
                                        <option value="dr. NOROYONO WIBOWO SpOG">dr. NOROYONO WIBOWO SpOG</option>
                                        <option value="dr. RIMA IRWINDA Sp.OG(K)">dr. RIMA IRWINDA Sp.OG(K)</option>
                                        <option value="dr. RINO BONTI TRI H.SHANTI SpOG">dr. RINO BONTI TRI H.SHANTI SpOG</option>
                                        <option value="dr. REINO RAMBEY SpOG">dr. REINO RAMBEY SpOG</option>
                                        <option value="dr. RIZKA YURIANDA SpOG">dr. RIZKA YURIANDA SpOG</option>
                                        <option value="dr. SITA AYU ARUMI SpOG">dr. SITA AYU ARUMI SpOG</option>
                                        <option value="Prof. DR. dr. SOEGIHARTO SOEBAJIANTO Sp.OG(K)">Prof. DR. dr. SOEGIHARTO SOEBAJIANTO Sp.OG(K)</option>
                                        <option value="DR. dr. SYARIF DARMASETIAWAN SpOG(K)">DR. dr. SYARIF DARMASETIAWAN SpOG(K)</option>
                                        <option value="DR. dr. TAUFIK JAMAAN SpOG">DR. dr. TAUFIK JAMAAN SpOG</option>
                                        <option value="Prof. dr. WACHYU HADISAPUTRA SpOG">Prof. dr. WACHYU HADISAPUTRA SpOG</option>
                                    </optgroup>
                                </select>
                                <div class="select-dropdown"></div>
                            </div>
                        </div>

                        


                        <br>
                        <div class="input-group">
                            <label class="label">Terms of Service.</label>
                            <textarea class="input--style-4" name="peraturan" rows="2" readonly>Saya menjamin bahwa informasi biodata diatas lengkap dan benar. Dan saya menyadari telah melakukan kejahatan/kriminal apabila saya membuat keterangan palsu (bukan sebenarnya) atas pengisian informasi biodata tersebut.</textarea>
                        </div>

                        <div class="p-t-10">
                            <label class="radio-container">I agree to the terms of service.
                                <input type="checkbox" required>
                                <span class="checkmark"></span>
                            </label>
                        </div>

                        <div class="p-t-15">
                            <button class="btn btn--radius-2 btn--blue" id="Submit" type="submit" value="Simpan">Submit</button>
                            <input name="no_pendaftaran" type="hidden" id="no_pendaftaran" value="<?php echo $$nextNoTransaksi;?>" />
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

       <!-- SCRIPTS -->
     <script src="js/jquery.js"></script>
     <script src="js/bootstrap.min.js"></script>
     <script src="js/owl.carousel.min.js"></script>
     <script src="js/smoothscroll.js"></script>
     <script src="js/custom.js"></script>
     <script src="js/util.js"></script>
     <script src="js/util.pack.js"></script>

     <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
     <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

</body><!-- This templates was made by Colorlib (https://colorlib.com) -->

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

</html>
<!-- end document-->