<?php 
include 'konmysqli.php';


if(isset($_GET['pesan'])){
    $pesan = $_GET['pesan'];
    if($pesan == "input"){
        echo "<center>Data berhasil didaftarkan.</center><br>";
    }else if($pesan == "update"){
        echo "Data berhasil di update.";
    }else if($pesan == "hapus"){
        echo "Data berhasil di hapus.";
    }else{
    	echo "Data gagal didaftarkan";
    }
}


?>