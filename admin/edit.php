<?php
include '../config/db.php';

if (!isset($_GET['noreg'])) {
    echo "NoReg tidak ditemukan di URL. <a href='data.php'>Kembali</a>";
    exit;
}

$noreg = $_GET['noreg'];
$result = $conn->query("SELECT * FROM siswa WHERE NoReg = '$noreg'");

if ($result->num_rows == 0) {
    echo "Data tidak ditemukan. <a href='data.php'>Kembali</a>";
    exit;
}

$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Pendaftar</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f2f4f7;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 500px;
            margin: 60px auto;
            background: #fff;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }

        h2 {
            text-align: center;
            color: #007BFF;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        textarea {
            resize: vertical;
            height: 80px;
        }

        .radio-group {
            margin-bottom: 15px;
        }

        .radio-group input {
            margin-right: 5px;
        }

        button {
            background-color: #28a745;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            width: 100%;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #218838;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: #007BFF;
            text-decoration: none;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Data Pendaftar</h2>
    <form action="update.php" method="post">
        <input type="hidden" name="NoReg" value="<?= $data['NoReg'] ?>">

        <label for="Nama">Nama:</label>
        <input type="text" name="Nama" value="<?= htmlspecialchars($data['Nama']) ?>" required>

        <label>Jenis Kelamin:</label>
        <div class="radio-group">
            <label><input type="radio" name="JK" value="L" <?= ($data['JK'] == 'L') ? 'checked' : '' ?>> Laki-laki</label>
            <label><input type="radio" name="JK" value="P" <?= ($data['JK'] == 'P') ? 'checked' : '' ?>> Perempuan</label>
        </div>

        <label for="Alamat">Alamat:</label>
        <textarea name="Alamat" required><?= htmlspecialchars($data['Alamat']) ?></textarea>

        <label for="Agama">Agama:</label>
        <input type="text" name="Agama" value="<?= htmlspecialchars($data['Agama']) ?>" required>

        <label for="AsalSekolah">Asal Sekolah:</label>
        <input type="text" name="AsalSekolah" value="<?= htmlspecialchars($data['AsalSekolah']) ?>" required>

        <label for="Jurusan">Jurusan:</label>
        <input type="text" name="Jurusan" value="<?= htmlspecialchars($data['Jurusan']) ?>" required>

        <button type="submit">Simpan Perubahan</button>
    </form>

    <div class="back-link">
        <a href="data.php">← Kembali ke Data Pendaftar</a>
    </div>
</div>

</body>
</html>
