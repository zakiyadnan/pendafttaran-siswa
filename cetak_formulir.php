<?php
include 'config/db.php';

// ambil noreg dari URL
$noreg = isset($_GET['noreg']) ? $_GET['noreg'] : '';

$sql = "SELECT * FROM siswa WHERE NoReg='$noreg'";
$result = $conn->query($sql);
$data = $result->fetch_assoc();

if (!$data) {
    echo "Data tidak ditemukan.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cetak Formulir Registrasi</title>
<style>
  body { font-family: Arial, sans-serif; margin:20px; }
  h2 { text-align:center; }
  table { width:100%; border-collapse:collapse; margin-top:20px; }
  table td { border:1px solid #000; padding:8px; }
  .btn-print,.btn-selesai{
    margin-top:20px;
    padding:10px 30px;
    background:#007BFF;
    color:#fff;
    text-decoration:none;
    display:inline-block;
    border-radius:5px;
    margin-right:5px;
  }
</style>
</head>
<body>

<h2>FORMULIR REGISTRASI ONLINE</h2>

<table>
<tr><td>No. Registrasi</td><td><?= $data['NoReg']; ?></td></tr>
<tr><td>Nama Lengkap</td><td><?= $data['Nama']; ?></td></tr>
<tr><td>Jenis Kelamin</td><td><?= $data['JK']; ?></td></tr>
<tr><td>Alamat</td><td><?= $data['Alamat']; ?></td></tr>
<tr><td>Agama</td><td><?= $data['Agama']; ?></td></tr>
<tr><td>Asal Sekolah</td><td><?= $data['AsalSekolah']; ?></td></tr>
<tr><td>Jurusan yang Dipilih</td><td><?= $data['Jurusan']; ?></td></tr>
</table>

<!-- tombol Print dan Selesai -->
<a class="btn-print" href="#" onclick="window.print()">Cetak</a>
<a class="btn-selesai" href="index.php">Selesai</a>

</body>
</html>
