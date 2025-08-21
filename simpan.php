<?php
include 'config/db.php';

// Generate NoReg otomatis
$noreg  = 'REG' . date('YmdHis'); // contoh: REG20250717113445
$nama   = $_POST['nama'];
$jk     = $_POST['jk'];
$alamat = $_POST['alamat'];
$agama  = $_POST['agama'];
$asal   = $_POST['asal_sekolah'];
$jurusan= $_POST['jurusan'];

// Simpan ke database
$sql = "INSERT INTO siswa (NoReg, Nama, JK, Alamat, Agama, AsalSekolah, Jurusan)
        VALUES ('$noreg', '$nama', '$jk', '$alamat', '$agama', '$asal', '$jurusan')";

if ($conn->query($sql) === TRUE) {
    echo "<script>
        alert('Registrasi Berhasil');
        window.location.href = 'cetak_formulir.php?noreg=$noreg';
    </script>";
} else {
    echo 'Gagal menyimpan: ' . $conn->error;
}
?>
