<?php

include "koneksi.php";

$nama             = $_POST['nama'];
$ttl              = $_POST['ttl'];
$jk               = $_POST['jk'];
$pekerjaan        = $_POST['pekerjaan'];
$alamat           = $_POST['alamat'];
$tujuan           = $_POST['tujuan'];
$namamhs          = $_POST['namamhs'];
$ttlmhs           = $_POST['ttlmhs'];
$univ             = $_POST['univ'];
$fak              = $_POST['fak'];
$jurusan          = $_POST['jurusan'];
$semester         = $_POST['semester'];

$folderUpload = "assets/uploads/surat";
$fileFoto = (object) @$_FILES['file'];
# mulai upload file
$uploadFotoSukses = move_uploaded_file(
    $fileFoto->tmp_name, "{$folderUpload}/{$fileFoto->name}"
);

$mysql_query = "INSERT INTO srt_ket_tdk_mampu
(nama, ttl, jk, pekerjaan, alamat, tujuan, namamhs, ttlmhs, univ, fak, jurusan, semester, file)
VALUES
('$nama', '$ttl', '$jk', '$pekerjaan', '$alamat', '$tujuan', '$namamhs', '$ttlmhs', '$univ', '$fak', '$jurusan', '$semester', '$fileFoto->name' )";

mysqli_query($connection, $mysql_query);

header("Location: list_srt_ket_tdk_mampu.php");
 ?>
