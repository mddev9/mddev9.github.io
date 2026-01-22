<?php

include "koneksi.php";

$surat                = $_POST['surat'];
$nama                 = $_POST['nama'];
$tgl                  = $_POST['tgl'];
$alamat               = $_POST['alamat'];
$status               = $_POST['status'];

$folderUpload = "assets/uploads/surat";
$fileFoto = (object) @$_FILES['file'];
# mulai upload file
$uploadFotoSukses = move_uploaded_file(
    $fileFoto->tmp_name, "{$folderUpload}/{$fileFoto->name}"
);

$mysql_query = "INSERT INTO arsip (surat, nama, tgl, alamat, file, status)
VALUES
('$surat', '$nama', '$tgl', '$alamat', '$fileFoto->name', '$status' )";

mysqli_query($connection, $mysql_query);

header("Location: list_upload.php");
 ?>
