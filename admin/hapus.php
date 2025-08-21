<?php
include '../config/db.php';
$noreg = $_GET['noreg'];
$conn->query("DELETE FROM siswa WHERE NoReg='$noreg'");
echo "<script>alert('Data dihapus'); location='data.php';</script>";
?>
