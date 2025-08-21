<?php
require_once '../config/db.php';

try {
    // Koneksi PDO ke database
    $conn = new PDO("mysql:host=localhost;dbname=tabel_siswa", "root", "zakyadnan1411");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

// Cek apakah ada data yang dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $noreg = $_POST['NoReg'] ?? '';
    $nama = $_POST['Nama'] ?? '';
    $jk = $_POST['JK'] ?? '';
    $alamat = $_POST['Alamat'] ?? '';
    $agama = $_POST['Agama'] ?? '';
    $asal_sekolah = $_POST['AsalSekolah'] ?? '';
    $jurusan = $_POST['Jurusan'] ?? '';

    // Validasi dasar
    if (empty($noreg) || empty($nama)) {
        echo "NoReg dan Nama tidak boleh kosong!";
        exit;
    }

    // Update data ke database
    $stmt = $conn->prepare("UPDATE siswa SET 
        Nama = :nama,
        JK = :jk,
        Alamat = :alamat,
        Agama = :agama,
        AsalSekolah = :asal_sekolah,
        Jurusan = :jurusan
        WHERE NoReg = :noreg
    ");

    $result = $stmt->execute([
        ':nama' => $nama,
        ':jk' => $jk,
        ':alamat' => $alamat,
        ':agama' => $agama,
        ':asal_sekolah' => $asal_sekolah,
        ':jurusan' => $jurusan,
        ':noreg' => $noreg
    ]);

    // Redirect ke halaman data jika berhasil
    if ($result) {
        header("Location: data.php?pesan=berhasil_update");
        exit;
    } else {
        echo "Gagal menyimpan perubahan.";
    }
} else {
    // Jika file ini diakses tanpa POST
    header("Location: data.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Siswa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h2>Edit Data Siswa</h2>
    <form method="POST">
        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required><br><br>

        <label>Jenis Kelamin:</label><br>
        <select name="jk" required>
            <option value="Laki-laki" <?= $data['jk'] == 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
            <option value="Perempuan" <?= $data['jk'] == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
        </select><br><br>

        <label>Alamat:</label><br>
        <textarea name="alamat" required><?= htmlspecialchars($data['alamat']) ?></textarea><br><br>

        <label>Agama:</label><br>
        <input type="text" name="agama" value="<?= htmlspecialchars($data['agama']) ?>" required><br><br>

        <label>Asal Sekolah:</label><br>
        <input type="text" name="asal_sekolah" value="<?= htmlspecialchars($data['asal_sekolah']) ?>" required><br><br>

        <label>Jurusan:</label><br>
        <input type="text" name="jurusan" value="<?= htmlspecialchars($data['jurusan']) ?>" required><br><br>

        <button type="submit">Update</button>
        <a href="data.php">Batal</a>
    </form>
</body>
</html>
