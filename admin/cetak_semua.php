<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

include '../config/db.php';

// Ambil semua data siswa
$result = $conn->query("SELECT * FROM siswa ORDER BY NoReg DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Semua Data Siswa</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h2 { text-align: center; }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        @media print {
            a { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

<h2>Data Semua Pendaftar</h2>

<table>
    <tr>
        <th>NoReg</th>
        <th>Nama</th>
        <th>JK</th>
        <th>Alamat</th>
        <th>Agama</th>
        <th>Asal Sekolah</th>
        <th>Jurusan</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row['NoReg']) ?></td>
        <td><?= htmlspecialchars($row['Nama']) ?></td>
        <td><?= $row['JK'] === 'L' ? 'Laki-laki' : ($row['JK'] === 'P' ? 'Perempuan' : htmlspecialchars($row['JK'])) ?></td>
        <td><?= htmlspecialchars($row['Alamat']) ?></td>
        <td><?= htmlspecialchars($row['Agama']) ?></td>
        <td><?= htmlspecialchars($row['AsalSekolah']) ?></td>
        <td><?= htmlspecialchars($row['Jurusan']) ?></td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
