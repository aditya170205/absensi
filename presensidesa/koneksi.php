<?php

$host       = "localhost";
$username   = "root";
$password   = "";
$database   = "absensi";

$koneksi    = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi Gagal" . mysqli_connect_error());
}else {
    echo "Koneksi Berhasil !";
}



?>