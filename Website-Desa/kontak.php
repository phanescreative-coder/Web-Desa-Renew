<?php
require_once 'config/database.php';

// Ambil data kontak footer
$kontak = $conn->query("SELECT * FROM kontak_footer LIMIT 1")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kontak Kampung Fanindi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { padding-top: 80px; font-family: Arial, sans-serif; }
.navbar-custom { background-color: #1b7fccff; }
.navbar-nav .nav-link { color: white; margin-left: 15px; }
.navbar-nav .nav-link:hover { text-decoration: underline; }
footer { background-color: #1b7fccff; color:#e5e5e5; padding:40px 0 20px 0; }
footer h5 { color:#ffc107; margin-bottom:15px; }
footer a { color: #fff; margin-right:10px; }
footer a:hover { color:#ffc107; text-decoration:none; }
.main-content { min-height: calc(100vh - 160px); /* untuk menjaga jarak navbar & footer */ padding-top:20px; padding-bottom:20px; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="img/logo.png" alt="Logo Desa" class="me-2" style="height:55px;">
      <div>
        <span class="fw-bold">Kampung Fanindi</span><br>
        <small>Kabupaten Supiori</small>
      </div>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="profil.php">Profil</a></li>
        <li class="nav-item"><a class="nav-link" href="berita.php">Berita</a></li>
        <li class="nav-item"><a class="nav-link" href="agenda.php">Agenda</a></li>
        <li class="nav-item"><a class="nav-link" href="galeri.php">Galeri</a></li>
        <li class="nav-item"><a class="nav-link active" href="kontak.php">Kontak</a></li>
        <li class="nav-item"><a class="nav-link" href="wisata.php">Wisata</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Konten Utama -->
<main class="container main-content text-center">
    <h2 class="mb-4">Kontak Kami</h2>
    <p>Hubungi kami melalui media berikut:</p>
    <div class="d-flex justify-content-center gap-4 fs-2 mb-4">
        <a href="<?= !empty($kontak['telp']) ? 'https://wa.me/'.preg_replace('/\D/', '', $kontak['telp']) : '#' ?>" target="_blank" class="text-success"><i class="bi bi-whatsapp"></i></a>
        <a href="<?= !empty($kontak['instagram']) ? htmlspecialchars($kontak['instagram']) : '#' ?>" target="_blank" class="text-danger"><i class="bi bi-instagram"></i></a>
        <a href="<?= !empty($kontak['facebook']) ? htmlspecialchars($kontak['facebook']) : '#' ?>" target="_blank" class="text-primary"><i class="bi bi-facebook"></i></a>
    </div>
    <?php if(!empty($kontak['alamat'])): ?>
        <p>Alamat: <?= htmlspecialchars($kontak['alamat']) ?></p>
    <?php endif; ?>
    <?php if(!empty($kontak['email'])): ?>
        <p>Email: <?= htmlspecialchars($kontak['email']) ?></p>
    <?php endif; ?>
</main>

<!-- Footer -->
<footer class="mt-4">
<div class="container">
<div class="row">
    <div class="col-md-4">
        <h5>Kampung Fanindi</h5>
        <p>Desa yang menjunjung budaya dan pembangunan berkelanjutan.</p>
    </div>
    <div class="col-md-4">
        <h5>Kontak</h5>
        <ul class="list-unstyled">
            <li><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($kontak['alamat'] ?? '-') ?></li>
            <li><i class="bi bi-telephone"></i> <?= htmlspecialchars($kontak['telp'] ?? '-') ?></li>
            <li><i class="bi bi-envelope"></i> <?= htmlspecialchars($kontak['email'] ?? '-') ?></li>
        </ul>
    </div>
    <div class="col-md-4">
        <h5>Ikuti Kami</h5>
        <a href="<?= htmlspecialchars($kontak['facebook'] ?? '#') ?>"><i class="bi bi-facebook"></i></a>
        <a href="<?= htmlspecialchars($kontak['instagram'] ?? '#') ?>"><i class="bi bi-instagram"></i></a>
        <a href="<?= htmlspecialchars($kontak['whatsapp'] ?? '#') ?>"><i class="bi bi-whatsapp"></i></a>
    </div>
</div>
<hr class="bg-light">
<div class="text-center py-2">&copy; <?= date('Y') ?> Kampung Fanindi. All Rights Reserved.</div>
</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
