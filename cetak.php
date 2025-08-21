<?php
include 'config/db.php';

if (!isset($_GET['noreg'])) {
    echo "Nomor Registrasi tidak ditemukan. <a href='admin/data.php'>Kembali ke Data</a>";
    exit;
}

$noreg = $_GET['noreg'];
$result = $conn->query("SELECT * FROM siswa WHERE NoReg='$noreg'");

if ($result->num_rows == 0) {
    echo "Data tidak ditemukan. <a href='admin/data.php'>Kembali ke Data</a>";
    exit;
}

$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Formulir</title>
    <style>
        @media print {
            .noprint {
                display: none;
            }
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f5f8fa;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            color: #007BFF;
            margin-bottom: 30px;
        }

        .field {
            margin-bottom: 15px;
        }

        .field label {
            font-weight: bold;
            display: block;
            color: #333;
            margin-bottom: 5px;
        }

        .field p {
            font-size: 16px;
            color: #555;
            margin: 0;
            padding: 8px 12px;
            background: #f1f1f1;
            border-radius: 6px;
        }

        .noprint {
            margin-top: 30px;
            text-align: center;
        }

        .noprint button {
            padding: 10px 20px;
            background-color: #007BFF;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        .noprint button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body onload="window.print()">
    <div class="container">
        <h2>Formulir Pendaftaran Siswa Baru</h2>

        <div class="field">
            <label>No Registrasi</label>
            <p><?= $data['NoReg'] ?></p>
        </div>

        <div class="field">
            <label>Nama Lengkap</label>
            <p><?= $data['Nama'] ?></p>
        </div>

        <div class="field">
            <label>Jenis Kelamin</label>
            <p><?= ($data['JK'] == 'L') ? 'Laki-Laki' : 'Perempuan' ?></p>
        </div>

        <div class="field">
            <label>Alamat</label>
            <p><?= $data['Alamat'] ?></p>
        </div>

        <div class="field">
            <label>Agama</label>
            <p><?= $data['Agama'] ?></p>
        </div>

        <div class="field">
            <label>Asal Sekolah</label>
            <p><?= $data['AsalSekolah'] ?></p>
        </div>

        <div class="field">
            <label>Jurusan</label>
            <p><?= $data['Jurusan'] ?></p>
        </div>

        <div class="noprint">
            <a href="admin/data.php">
                <button>Kembali ke Data</button>
            </a>
        </div>
    </div>
</body>
</html>
