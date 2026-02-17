<?php
$host = "localhost";
$user = "root";   // ganti kalau bukan root
$pass = "";       // ganti kalau MySQL ada password
$db   = "poliklinik";  // ganti sesuai nama database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>