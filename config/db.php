<?php
$host = "localhost";
$user = "root";
$pass = "zakyadnan1411";
$dbname = "tabel_siswa";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
