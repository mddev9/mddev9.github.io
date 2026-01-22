<?php
$servername = "localhost";
$database = "appsurat";
$username = "root";
$password = "";

$connection = mysqli_connect($servername, $username, $password, $database);

if (!$connection) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>
