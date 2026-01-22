<?php

include "koneksi.php";

$nama             = $_POST['nama'];
$jk               = $_POST['jk'];
$tempat           = $_POST['tempat'];
$tl               = $_POST['tl'];
$umur             = $_POST['umur'];
$negara           = $_POST['negara'];
$agama            = $_POST['agama'];
$status           = $_POST['status'];
$pekerjaan        = $_POST['pekerjaan'];
$pendidikan       = $_POST['pendidikan'];
$dusun            = $_POST['dusun'];
$rt               = $_POST['rt'];
$rw               = $_POST['rw'];
$nik              = $_POST['nik'];
$kk               = $_POST['kk'];
$dusunp           = $_POST['dusunp'];
$rtp              = $_POST['rtp'];
$rwp              = $_POST['rwp'];
$desap            = $_POST['desap'];
$kecp             = $_POST['kecp'];
$kabp             = $_POST['kabp'];
$provp            = $_POST['provp'];
$tglp             = $_POST['tglp'];
$alasanp          = $_POST['alasanp'];

$folderUpload = "assets/uploads/surat";
$fileFoto = (object) @$_FILES['file'];
# mulai upload file
$uploadFotoSukses = move_uploaded_file(
    $fileFoto->tmp_name, "{$folderUpload}/{$fileFoto->name}"
);

$mysql_query = "INSERT INTO srt_pindah
(nama, jk, tempat, tl, umur, negara, agama, status, pekerjaan, pendidikan, dusun, rt, rw, nik, kk, dusunp, rtp, rwp,
desap, kecp, kabp, provp, tglp, asalanp, file)
VALUES
('$nama', '$jk', '$tempat', '$tl', '$umur', '$negara', '$agama', '$status', '$pekerjaan', '$pendidikan', '$dusun', '$rt',
'$rw', '$nik', '$kk', '$dusunp', '$rtp', '$rwp', '$desap', '$kecp', '$kabp', '$provp', '$tglp', '$alasanp', '$fileFoto->name' )";

mysqli_query($connection, $mysql_query);

// header("Location: list_srt_pindah.php");
 ?>
