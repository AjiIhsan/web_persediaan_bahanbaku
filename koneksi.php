<?php
$baseURL = "http://localhost/persediaan_bahanbaku_web";

$host = "localhost";
$user = "root";
$pass = "";
$db = "warung_laksanadb";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
