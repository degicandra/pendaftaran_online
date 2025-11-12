<?php 
require 'konmysqli.php'; 

function query($query){
	global $conn;
	$result = mysqli_query($conn, $query);
	$rows = [];
	while ($row = mysqli_fetch($result)) {
		$rows[] = $row;
	}
	return $rows;
}

function cari($search){
	$query = "SELECT * FROM data_pasien
				WHERE 
				no_pendaftaran = '$search'
	";
	return query($query);
}

?>