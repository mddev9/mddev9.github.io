<?php

include "koneksi.php";

$nama             = $_POST['nama'];
$ttl              = $_POST['ttl'];
$jk               = $_POST['jk'];
$agama            = $_POST['agama'];
$pekerjaan        = $_POST['pekerjaan'];
$rt               = $_POST['rt'];
$rw               = $_POST['rw'];
$usaha            = $_POST['usaha'];
$tujuan           = $_POST['tujuan'];

$folderUpload = "assets/uploads/surat";
$fileFoto = (object) @$_FILES['file'];
# mulai upload file
$uploadFotoSukses = move_uploaded_file(
    $fileFoto->tmp_name, "{$folderUpload}/{$fileFoto->name}"
);

$mysql_query = "INSERT INTO srt_usaha
(nama, ttl, jk, agama, pekerjaan, rt, rw, usaha, tujuan, file)
VALUES
('$nama', '$ttl', '$jk', '$agama', '$pekerjaan', '$rt', '$rw', '$usaha', '$tujuan', '$fileFoto->name' )";

mysqli_query($connection, $mysql_query);

header("Location: list_srt_usaha.php");
 ?>
