<?php

include "koneksi.php";

$nama             = $_POST['nama'];
$ttl              = $_POST['ttl'];
$negara           = $_POST['negara'];
$usaha            = $_POST['usaha'];
$agama            = $_POST['agama'];
$status           = $_POST['status'];
$pekerjaan        = $_POST['pekerjaan'];
$dusun            = $_POST['dusun'];
$rt               = $_POST['rt'];
$rw               = $_POST['rw'];
$tujuan           = $_POST['tujuan'];
$nik              = $_POST['nik'];

$folderUpload = "assets/uploads/surat";
$fileFoto = (object) @$_FILES['file'];
# mulai upload file
$uploadFotoSukses = move_uploaded_file(
    $fileFoto->tmp_name, "{$folderUpload}/{$fileFoto->name}"
);

$mysql_query = "INSERT INTO surat_domisili
(nama, ttl, negara, usaha, agama, status, pekerjaan, dusun, rt, rw, tujuan, nik, file)
VALUES
('$nama', '$ttl', '$negara', '$usaha', '$agama', '$status', '$pekerjaan', '$dusun', '$rt', '$rw', '$tujuan', '$nik' '$fileFoto->name' )";

mysqli_query($connection, $mysql_query);

// header("Location: list_srt_domisili.php");
 ?>
