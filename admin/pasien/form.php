<?php 
$pro="simpan";
ob_start();
require 'list.php'; 
ob_end_clean();

$hariini = date("d-M-Y");
?>

<html>
<head>
<title>Print Form</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
</head>
<body bgcolor="#FFFFFF" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" style="height: 102%; width:102%">
<!-- Save for Web Slices (form.psd) -->
<table id="Table_01" width="770" height="1089" border="0" cellpadding="0" cellspacing="0">
	<tr>
		<td colspan="9" rowspan="3">
			<img src="images/form_01.gif" width="185" height="68" alt=""></td>
		<td colspan="34">
			<img src="images/form_02.gif" width="584" height="33" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="33" alt=""></td>
	</tr>
	<tr>
		<td colspan="28" rowspan="2">
			<img src="images/form_03.gif" width="483" height="35" alt=""></td>
		
		<td colspan="5">
			<?php if($no_rm!=0){ ?>
				<p style="font-size: 19px"><b>(<?php echo "$no_rm"; ?>)</b></p>
			<?php } ?>
			
			<?php if ($no_rm==0) { ?>
				<p> </p>
			<?php } ?>	
		</td>
		
		<td rowspan="3">
			<img src="images/form_05.gif" width="25" height="67" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="26" alt=""></td>
	</tr>
	<tr>
		<td colspan="5" rowspan="2">
			<img src="images/form_06.gif" width="76" height="41" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="9" alt=""></td>
	</tr>
	<tr>
		<td colspan="18">
			<img src="images/form_07.gif" width="353" height="32" alt=""></td>
		<td colspan="19">
			<img src="images/form_08.gif" width="315" height="32" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="32" alt=""></td>
	</tr>
	<tr>
		<td colspan="43">
			<img src="images/form_09.gif" width="769" height="5" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="5" alt=""></td>
	</tr>
	<tr>
		<td colspan="43">
			<img src="images/form_10.gif" width="769" height="22" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="22" alt=""></td>
	</tr>
	<tr>
		<td colspan="43">
			<img src="images/form_11.gif" width="769" height="24" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="24" alt=""></td>
	</tr>
	<tr>
		<td colspan="3" rowspan="2">
			<img src="images/form_12.gif" width="35" height="57" alt=""></td>
		
		<td colspan="18">
			&nbsp<?php echo "$nama_depan"; ?> <?php echo "$nama_belakang"; ?>	
		</td>
		
		<td colspan="3" rowspan="2">
			<img src="images/form_14.gif" width="23" height="57" alt=""></td>
		
		<td colspan="17">
			&nbsp<?php echo "$nama_ortu"; ?>	
		</td>
		
		<td colspan="2" rowspan="25">
			<img src="images/form_16.gif" width="37" height="691" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="25" alt=""></td>
	</tr>
	<tr>
		<td colspan="18">
			<img src="images/form_17.gif" width="337" height="32" alt=""></td>
		<td colspan="17">
			<img src="images/form_18.gif" width="337" height="32" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="32" alt=""></td>
	</tr>
	<tr>
		<td colspan="2" rowspan="23">
			<img src="images/form_19.gif" width="34" height="634" alt=""></td>
		
		<td colspan="10">
			&nbsp<?php echo "$tempat_lahir"; ?>, <?php echo "$tgl_lahir"; ?>	
		</td>
		
		<td rowspan="6">
			<img src="images/form_21.gif" width="15" height="170" alt=""></td>
		
		<td colspan="3">
			<?php echo "$jenis_kelamin"; ?>	
		</td>
		
		<td rowspan="2">
			<img src="images/form_23.gif" width="15" height="56" alt=""></td>
		
		<td colspan="4">
			&nbsp<?php echo "$goldar"; ?>	
		</td>
		
		<td colspan="2" rowspan="23">
			<img src="images/form_25.gif" width="22" height="634" alt=""></td>
		
		<td colspan="10">
			&nbsp<?php echo "$tempat_lahir_ortu"; echo ","; echo "$tgl_lahir_ortu"; ?>	
		</td>
		
		<td rowspan="6">
			<img src="images/form_27.gif" width="15" height="170" alt=""></td>
		
		<td colspan="4">
			<?php echo $jenkel_ortu ?>	
		</td>
		
		<td rowspan="2">
			<img src="images/form_29.gif" width="15" height="56" alt=""></td>
		
		<td>
			&nbsp<?php echo "$goldar_ortu" ?>	
		</td>
		
		<td rowspan="6">
			<img src="images/form_31.gif" width="1" height="170" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="25" alt=""></td>
	</tr>
	<tr>
		<td colspan="10">
			<img src="images/form_32.gif" width="199" height="31" alt=""></td>
		<td colspan="3">
			<img src="images/form_33.gif" width="75" height="31" alt=""></td>
		<td colspan="4">
			<img src="images/form_34.gif" width="34" height="31" alt=""></td>
		<td colspan="10">
			<img src="images/form_35.gif" width="199" height="31" alt=""></td>
		<td colspan="4">
			<img src="images/form_36.gif" width="74" height="31" alt=""></td>
		<td>
			<img src="images/form_37.gif" width="34" height="31" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="31" alt=""></td>
	</tr>
	<tr>
		
		<td colspan="10">
			&nbsp<?php echo "$agama"; ?>	
		</td>
		
		<td colspan="7">
			&nbsp<?php echo "$kewarganegaraan"; ?>	
		</td>
		
		<td rowspan="2">
			<img src="images/form_40.gif" width="1" height="57" alt=""></td>
		
		<td colspan="10">
			&nbsp<?php echo $agama_ortu ?>	
		</td>
		
		<td colspan="6">
			&nbsp<?php echo $kewarganegaraan_ortu ?>	
		</td>
		
		<td>
			<img src="images/spacer.gif" width="1" height="24" alt=""></td>
	</tr>
	<tr>
		<td colspan="10">
			<img src="images/form_43.gif" width="199" height="33" alt=""></td>
		<td colspan="7">
			<img src="images/form_44.gif" width="123" height="33" alt=""></td>
		<td colspan="10">
			<img src="images/form_45.gif" width="199" height="33" alt=""></td>
		<td colspan="6" rowspan="3">
			<img src="images/form_46.gif" width="123" height="90" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="33" alt=""></td>
	</tr>
	<tr>
		
		<td colspan="10">
			&nbsp<?php echo "$status"; ?>	
		</td>
		
		<td colspan="8">
			&nbsp<?php echo "$tgl_menikah"; ?>	
		</td>
		
		<td colspan="10">
			&nbsp<?php echo $id_ortu; ?>	
		</td>
		
		<td>
			<img src="images/spacer.gif" width="1" height="24" alt=""></td>
	</tr>
	<tr>
		<td colspan="10">
			<img src="images/form_50.gif" width="199" height="33" alt=""></td>
		<td colspan="8">
			<img src="images/form_51.gif" width="124" height="33" alt=""></td>
		<td colspan="10">
			<img src="images/form_52.gif" width="199" height="33" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="33" alt=""></td>
	</tr>
	<tr>
		<td colspan="19">
			&nbsp<?php echo "$id_ktp"; ?>	
		</td>
		
		<td colspan="18" rowspan="2">
			&nbsp<?php echo $alamat_ortu; ?>	
		</td>
		
		<td>
			<img src="images/spacer.gif" width="1" height="25" alt=""></td>
	</tr>
	<tr>
		<td colspan="19" rowspan="2">
			<img src="images/form_55.gif" width="338" height="33" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="27" alt=""></td>
	</tr>
	<tr>
		<td colspan="18" rowspan="2">
			<img src="images/form_56.gif" width="338" height="34" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="6" alt=""></td>
	</tr>
	<tr>
		<td colspan="2" rowspan="3">
			<img src="images/form_57.gif" width="2" height="84" alt=""></td>
		
		<td colspan="17" rowspan="2">
			&nbsp<?php echo "$alamat";?>	
		</td>
		
		<td>
			<img src="images/spacer.gif" width="1" height="28" alt=""></td>
	</tr>
	<tr>
		<td rowspan="6">
			<img src="images/form_59.gif" width="1" height="167" alt=""></td>
		<td colspan="2">
			&nbsp-	
		</td>
		
		<td rowspan="4">
			<img src="images/form_61.gif" width="11" height="111" alt=""></td>
		<td colspan="8">
			&nbsp<?php echo "$no_telp_ortu"; ?>	
		</td>
		
		<td rowspan="4">
			<img src="images/form_63.gif" width="12" height="111" alt=""></td>
		<td colspan="5">
			<p style="font-size: 8pt"><?php echo "$email_ortu"; ?></p>	
		</td>
		
		<td>
			<img src="images/spacer.gif" width="1" height="24" alt=""></td>
	</tr>
	<tr>
		<td colspan="17">
			<img src="images/form_65.gif" width="336" height="32" alt=""></td>
		<td colspan="2" rowspan="3">
			<img src="images/form_66.gif" width="105" height="87" alt=""></td>
		<td colspan="8" rowspan="3">
			<img src="images/form_67.gif" width="105" height="87" alt=""></td>
		<td colspan="5" rowspan="3">
			<img src="images/form_68.gif" width="104" height="87" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="32" alt=""></td>
	</tr>
	<tr>
		<td colspan="3">
			&nbsp-	
		</td>
		
		<td rowspan="2">
			<img src="images/form_70.gif" width="11" height="55" alt=""></td>
		
		<td colspan="8">
			&nbsp<?php echo "$no_telp"; ?>	
		</td>
		
		<td rowspan="2">
			<img src="images/form_72.gif" width="12" height="55" alt=""></td>
		
		<td colspan="6">
			<p style="font-size: 8pt">&nbsp<?php echo "$email"; ?></p>
		</td>
		
		<td>
			<img src="images/spacer.gif" width="1" height="24" alt=""></td>
	</tr>
	<tr>
		<td colspan="3">
			<img src="images/form_74.gif" width="105" height="31" alt=""></td>
		<td colspan="8">
			<img src="images/form_75.gif" width="105" height="31" alt=""></td>
		<td colspan="6">
			<img src="images/form_76.gif" width="105" height="31" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="31" alt=""></td>
	</tr>
	<tr>
		<td colspan="5">
			&nbsp<?php echo "$jabatan"; ?>
		</td>
		<td rowspan="2">
			<img src="images/form_78.gif" width="15" height="56" alt=""></td>
		
		<td colspan="12">
			&nbsp<?php echo "$nama_perusahaan"; ?>	
		</td>
		
		<td rowspan="4">
			<img src="images/form_80.gif" width="1" height="136" alt=""></td>
		<td colspan="4">
			&nbsp<?php echo "$jabatan_ortu"; ?>	
		</td>
		
		<td colspan="2" rowspan="2">
			<img src="images/form_82.gif" width="16" height="56" alt=""></td>
		<td colspan="10">
			&nbsp<?php echo "$nama_perusahaan_ortu"; ?>	
		</td>
		
		<td rowspan="4">
			<img src="images/form_84.gif" width="1" height="136" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="24" alt=""></td>
	</tr>
	<tr>
		<td colspan="5">
			<img src="images/form_85.gif" width="124" height="32" alt=""></td>
		<td colspan="12">
			<img src="images/form_86.gif" width="198" height="32" alt=""></td>
		<td colspan="4">
			<img src="images/form_87.gif" width="123" height="32" alt=""></td>
		<td colspan="10">
			<img src="images/form_88.gif" width="197" height="32" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="32" alt=""></td>
	</tr>
	<tr>
		<td colspan="10">
			&nbsp<?php echo "$telp_perusahaan"; ?>	
		</td>
		
		<td colspan="8" rowspan="2">
			<img src="images/form_90.gif" width="138" height="80" alt=""></td>
		<td colspan="10">
			&nbsp<?php echo "$telp_perusahaan_ortu"; ?>	
		</td>
		
		<td colspan="7" rowspan="2">
			<img src="images/form_92.gif" width="138" height="80" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="24" alt=""></td>
	</tr>
	<tr>
		<td colspan="10">
			<img src="images/form_93.gif" width="199" height="56" alt=""></td>
		<td colspan="10">
			<img src="images/form_94.gif" width="199" height="56" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="56" alt=""></td>
	</tr>
	<tr>
		<td rowspan="5">
			<img src="images/form_95.gif" width="1" height="131" alt=""></td>
		<td colspan="18">
			&nbsp<?php echo "$nama_ekon"; ?>	
		</td>
		
		<td rowspan="5">
			<img src="images/form_97.gif" width="1" height="131" alt=""></td>
		<td colspan="17">
			&nbsp<?php echo "$hubungan"; ?>	
		</td>
		
		<td>
			<img src="images/spacer.gif" width="1" height="24" alt=""></td>
	</tr>
	<tr>
		<td colspan="18">
			<img src="images/form_99.gif" width="337" height="35" alt=""></td>
		<td colspan="17">
			<img src="images/form_100.gif" width="337" height="35" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="35" alt=""></td>
	</tr>
	<tr>
		<td rowspan="3">
			<img src="images/form_101.gif" width="1" height="72" alt=""></td>
		<td colspan="17" rowspan="2">
			&nbsp<?php echo "$alamat_ekon"; ?>	
		</td>
		
		<td rowspan="3">
			<img src="images/form_103.gif" width="2" height="72" alt=""></td>
		<td colspan="6">
			&nbsp<?php echo "$no_telp_ekon"; ?>	
		</td>
		
		<td rowspan="3">
			<img src="images/form_105.gif" width="15" height="72" alt=""></td>
		<td colspan="9">
			&nbsp<?php echo "$email_ekon"; ?>	
		</td>

		<td>
			<img src="images/spacer.gif" width="1" height="23" alt=""></td>
	</tr>
	<tr>
		<td colspan="6" rowspan="2">
			<img src="images/form_107.gif" width="160" height="49" alt=""></td>
		<td colspan="9" rowspan="2">
			<img src="images/form_108.gif" width="160" height="49" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="29" alt=""></td>
	</tr>
	<tr>
		<td colspan="17">
			<img src="images/form_109.gif" width="336" height="20" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="20" alt=""></td>
	</tr>
	<tr>
		<td colspan="43">
			<img src="images/form_110.gif" width="769" height="7" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="7" alt=""></td>
	</tr>
	<tr>
		<td colspan="43">
			<img src="images/form_111.gif" width="769" height="15" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="15" alt=""></td>
	</tr>
	<tr>
		<td colspan="11" rowspan="2">
			<img src="images/form_112.gif" width="193" height="38" alt=""></td>
		<td colspan="18">
			<p style="font-size: 10pt">&nbsp<?php echo "$dokter_tujuan"; ?></p>	
		</td>
		
		<td colspan="14" rowspan="2">
			<img src="images/form_114.gif" width="239" height="38" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="25" alt=""></td>
	</tr>
	<tr>
		<td colspan="18">
			<img src="images/form_115.gif" width="337" height="13" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="13" alt=""></td>
	</tr>
	<tr>
		<td colspan="43">
			<img src="images/form_116.gif" width="769" height="46" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="46" alt=""></td>
	</tr>
	<tr>
		<td colspan="43">
			<img src="images/form_117.gif" width="769" height="42" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="42" alt=""></td>
	</tr>
	<tr>
		<td>
			<img src="images/form_118.gif" width="32" height="15" alt=""></td>
		
		<td colspan="9">
			<p style="font-size: 8pt"><?php echo "$nama_depan"; ?> <?php echo "$nama_belakang"; ?></p>	
		</td>
		
		<td colspan="5">
			<img src="images/form_120.gif" width="77" height="15" alt=""></td>
		
		<td colspan="4">
			<?php echo "$hariini"; ?>	
		</td>
		
		<td colspan="3">
			<img src="images/form_122.gif" width="21" height="15" alt=""></td>
		<td colspan="4">
			<?php echo ""; ?>
		</td>
		<td colspan="17">
			<img src="images/form_124.gif" width="269" height="15" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="15" alt=""></td>
	</tr>
	<tr>
		<td colspan="43">
			<img src="images/form_125.gif" width="769" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="1" alt=""></td>
	</tr>
	<tr>
		<td colspan="43">
			<img src="images/form_126.jpg" width="769" height="82" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="82" alt=""></td>
	</tr>
	<tr>
		<td>
			<img src="images/spacer.gif" width="32" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="2" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="103" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="11" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="8" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="15" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="12" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="5" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="3" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="40" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="15" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="7" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="12" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="56" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="15" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="15" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="13" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="5" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="15" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="7" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="2" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="103" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="11" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="7" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="12" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="4" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="23" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="15" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="21" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="15" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="8" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="12" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="40" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="14" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="15" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="34" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="1" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="12" height="1" alt=""></td>
		<td>
			<img src="images/spacer.gif" width="25" height="1" alt=""></td>
		<td></td>
	</tr>
</table>
<!-- End Save for Web Slices -->
</body>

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