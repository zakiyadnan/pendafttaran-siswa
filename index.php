<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Selamat Datang di Pendaftaran Siswa Baru</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to right, #e0f7fa, #ffffff);
      color: #333;
    }

    header {
      background-color: #0066cc;
      color: white;
      padding: 20px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    header h1 {
      font-size: 22px;
      margin-bottom: 5px;
    }

    .btn-admin {
      background-color: #ff9800;
      color: white;
      padding: 10px 18px;
      text-decoration: none;
      font-size: 14px;
      border-radius: 6px;
      transition: background-color 0.3s ease;
    }

    .btn-admin:hover {
      background-color: #e68900;
    }

    .hero {
      text-align: center;
      padding: 60px 30px;
    }

    .hero h2 {
      font-size: 36px;
      margin-bottom: 20px;
      color: #007BFF;
    }

    .hero p {
      font-size: 18px;
      margin-bottom: 40px;
    }

    .btn-daftar {
      background-color: #007BFF;
      color: white;
      padding: 15px 30px;
      text-decoration: none;
      font-size: 18px;
      border-radius: 8px;
      transition: background-color 0.3s ease;
    }

    .btn-daftar:hover {
      background-color: #0056b3;
    }

    .info {
      padding: 40px 20px;
      text-align: center;
    }

    .info h3 {
      margin-bottom: 20px;
      font-size: 26px;
      color: #007BFF;
    }

    .info ul li {
      margin: 6px 0;
    }

    .info img {
      width: 100%;
      max-width: 600px;
      margin-top: 20px;
      border-radius: 10px;
    }

    .footer {
      text-align: center;
      padding: 20px;
      margin-top: 60px;
      background-color: #f1f1f1;
      color: #666;
    }

    @media (max-width: 600px) {
      header {
        flex-direction: column;
        text-align: center;
      }

      .hero h2 {
        font-size: 26px;
      }

      .btn-daftar {
        font-size: 16px;
        padding: 12px 24px;
      }

      .btn-admin {
        margin-top: 10px;
      }
    }
  </style>
</head>
<body>

<header>
  <h1>Pendaftaran Siswa Baru - SMK Cerdas Bangsa</h1>
  <a href="admin/data.php" class="btn-admin">Login Admin</a>
</header>

<div class="hero">
  <h2>Selamat Datang!</h2>
  <p>Yuk bergabung menjadi bagian dari sekolah kami. Klik tombol di bawah untuk mulai mendaftar.</p>
  <a href="daftar.php" class="btn-daftar">Daftar Sekarang</a>
</div>

<!-- Informasi Seputar Sekolah -->
<div class="info">
  <h3>Informasi Jurusan</h3>
  <p>Berikut pilihan jurusan yang tersedia di SMK Cerdas Bangsa :</p>
  <ul style="list-style: none;">
    <li>• Teknik Mesin</li>
    <li>• Tata Busana (Jahit)</li>
    <li>• Teknik Komputer dan Jaringan (TKJ)</li>
    <li>• Teknik Kendaraan Ringan (TKR)</li>
    <li>• Teknik Sepeda Motor (TSM)</li>
    <li>• Rekayasa Perangkat Lunak (RPL)</li>
  </ul>

  <!-- Foto sekolah -->
  <img src="https://smkn2cikbar.wordpress.com/wp-content/uploads/2015/10/cropped-smkn-2-cikarang-barat-manipulate.jpg" alt="Foto Sekolah">
</div>

<!-- pesan selesai daftar -->
<?php if (isset($_GET['status']) && $_GET['status'] == 'sukses') : ?>
  <script>alert("Registrasi Berhasil");</script>
  <div style="text-align:center; margin-top:10px;">
    <a href="cetak_formulir.php" target="_blank" class="btn-daftar">Cetak Formulir</a>
  </div>
<?php endif; ?>

<div class="footer">
  &copy; <?= date("Y"); ?> SMK Cerdas Bangsa. Semua Hak Dilindungi.
</div>

</body>
</html>
