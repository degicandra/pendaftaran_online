<?php 
session_start();
include '../konmysqli.php';
?>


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

          if($netxurut<10)					{$idmax="$kd"."00".$urut;}
          if($nexturut>9 && $nexturut<100)	{$idmax="$kd"."0".$urut;}
          if($nexturut>99)					{$idmax="$kd".$urut;}
      }
      else{$idmax="$kd"."001";}
      
    $kode_user=$idmax;
    ?>

<?php 

	$kode_user	=strip_tags($_POST["kode_user"]);
	$nama_user	=strip_tags($_POST["nama_user"]);
	$email		=strip_tags($_POST["email"]);
	$telepon	=strip_tags($_POST["telepon"]);
	$username	=strip_tags($_POST["username"]);
	$password	=md5($_POST["password"]);
	$status		=strip_tags($_POST["status"]);
	

$sql=" INSERT INTO tb_user (
`kode_user` ,
`nama_user` ,
`email` ,
`telepon` ,
`username` ,
`password` ,
`status` 
) 

VALUES (
'$kode_user', 
'$nama_user', 
'$email',
'$telepon',
'$username',
'$password',
'$status'
)";


?>

<?php 
	if ($conn->query($sql) === TRUE) {
		echo "<center>
		Berhasil
		<br><a href='../index.php?menu=user' class='nav-link'><p>Kembali</p></a></center>";                                                                       
	}

	else {
	echo "<center>Error: Username sudah ada
	<br><a href='../index.php?menu=user' class='nav-link'><p>Kembali</p></a></center>";
	}
?>