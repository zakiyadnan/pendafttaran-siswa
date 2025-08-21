<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

include '../config/db.php';

// Ambil keyword pencarian
$keyword = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($keyword) {
    $stmt = $conn->prepare("
        SELECT * FROM siswa 
        WHERE 
            NoReg LIKE ? OR
            Nama LIKE ? OR
            JK LIKE ? OR
            Alamat LIKE ? OR
            Agama LIKE ? OR
            AsalSekolah LIKE ? OR
            Jurusan LIKE ?
        ORDER BY NoReg DESC
    ");
    $like = "%$keyword%";
    $stmt->bind_param("sssssss", $like, $like, $like, $like, $like, $like, $like);
} else {
    $stmt = $conn->prepare("SELECT * FROM siswa ORDER BY NoReg DESC");
}

$stmt->execute();
$result = $stmt->get_result();

// Hitung total pendaftar
$total_stmt = $conn->query("SELECT COUNT(*) AS total FROM siswa");
$total_data = $total_stmt->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pendaftar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #007BFF;
            color: white;
            padding: 20px;
            text-align: center;
            position: relative;
        }

        .logout-btn {
            position: absolute;
            right: 20px;
            top: 20px;
            background-color: red;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 5px;
        }

        .logout-btn:hover {
            background-color: darkred;
        }

        .container {
            padding: 20px;
        }

        form {
            margin-bottom: 20px;
            display: inline-block;
        }

        input[type="text"] {
            padding: 8px;
            width: 250px;
        }

        input[type="submit"] {
            padding: 8px 12px;
            background-color: #007BFF;
            color: white;
            border: none;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .btn {
            padding: 8px 12px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-left: 10px;
        }

        .btn-green {
            background-color: green;
        }

        .btn-orange {
            background-color: orange;
        }

        .btn-blue {
            background-color: #007BFF;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
        }

        table, th, td {
            border: 1px solid #ccc;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        a {
            text-decoration: none;
            color: #007BFF;
        }

        a:hover {
            text-decoration: underline;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            font-style: italic;
            color: #777;
        }
    </style>
</head>
<body>

<header>
    <h1>Data Pendaftar</h1>
    <a href="logout.php" class="logout-btn">Logout</a>
</header>

<div class="container">
    <!-- Info total data -->
    <p><strong>Total Pendaftar:</strong> <?= $total_data; ?> orang</p>

    <!-- Form Pencarian -->
    <form method="GET">
        <input type="text" name="search" placeholder="Cari data..." value="<?= htmlspecialchars($keyword) ?>">
        <input type="submit" value="Cari">
    </form>

    <!-- Tombol Tambah Data & Cetak -->
    <a href="../daftar.php" class="btn btn-green">Tambah Data</a>
    <a href="cetak_semua.php" target="_blank" class="btn btn-orange">Cetak PDF</a>

    <!-- Tabel Data -->
    <table>
        <tr>
            <th>NoReg</th>
            <th>Nama</th>
            <th>JK</th>
            <th>Alamat</th>
            <th>Agama</th>
            <th>Asal Sekolah</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['NoReg']) ?></td>
                <td><?= htmlspecialchars($row['Nama']) ?></td>
                <td><?= $row['JK'] === 'L' ? 'Laki-laki' : ($row['JK'] === 'P' ? 'Perempuan' : htmlspecialchars($row['JK'])) ?></td>
                <td><?= htmlspecialchars($row['Alamat']) ?></td>
                <td><?= htmlspecialchars($row['Agama']) ?></td>
                <td><?= htmlspecialchars($row['AsalSekolah']) ?></td>
                <td><?= htmlspecialchars($row['Jurusan']) ?></td>
                <td>
                    <a href="../cetak.php?noreg=<?= urlencode($row['NoReg']) ?>" target="_blank">Cetak</a> |
                    <a href="edit.php?noreg=<?= urlencode($row['NoReg']) ?>">Edit</a> |
                    <a href="hapus.php?noreg=<?= urlencode($row['NoReg']) ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" class="no-data">Tidak ada data ditemukan</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
