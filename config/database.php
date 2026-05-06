<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "perpustakaan_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal ataw eror: " . mysqli_connect_error());
}
?>