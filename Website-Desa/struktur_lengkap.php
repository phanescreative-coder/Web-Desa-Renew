<?php
require_once "config/database.php";

// Tentukan tabel
$table = 'struktur_desa';

// Ambil semua data struktur desa
$all = $conn->query("SELECT id, nama, jabatan, foto, urutan FROM $table ORDER BY urutan ASC");

// Ambil detail jika ada id
$detail = null;
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT id, nama, jabatan, foto FROM $table WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result_detail = $stmt->get_result();
    if ($result_detail && $result_detail->num_rows > 0) {
        $detail = $result_detail->fetch_assoc();
    }
}

// Ambil kontak footer
$kontak = $conn->query("SELECT * FROM kontak_footer LIMIT 1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Struktur Lengkap Desa Kersik</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { padding-top: 80px; font-family: Arial, sans-serif; }
.navbar-custom { background-color: #1b7fccff; }
.navbar-nav .nav-link { color: white; margin-left: 15px; }
.navbar-nav .nav-link:hover { text-decoration: underline; }
.card img { width: 100%; height: auto; object-fit: cover; border-radius:5px; }
footer { background-color: #1b7fccff; color:#e5e5e5; padding:40px 0 20px 0; }
footer h5 { color:#ffc107; margin-bottom:15px; }
footer a { color: #fff; margin-right:10px; }
footer a:hover { color:#ffc107; text-decoration:none; }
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
        <li class="nav-item"><a class="nav-link active" href="struktur_lengkap.php">Struktur Kepengurusan</a></li>
        <li class="nav-item"><a class="nav-link" href="profil.php">Profil</a></li>
        <li class="nav-item"><a class="nav-link" href="galeri.php">Galeri</a></li>
        <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
<div class="row">

<!-- Detail anggota -->
<div class="col-md-8">
<?php if ($detail): ?>
<div class="card mb-3 shadow-sm">
  <?php if(!empty($detail['foto'])): ?>
  <img src="uploads/<?= htmlspecialchars($detail['foto']); ?>" class="card-img-top" alt="<?= htmlspecialchars($detail['nama']); ?>" style="height:400px; object-fit:cover;">
  <?php endif; ?>
  <div class="card-body text-center bg-primary text-white">
    <h2 class="fw-bold"><?= htmlspecialchars($detail['nama']); ?></h2>
    <h5><?= htmlspecialchars($detail['jabatan']); ?></h5>
  </div>
</div>
<a href="struktur_lengkap.php" class="btn btn-secondary btn-sm mb-3">← Kembali ke daftar anggota</a>
<?php else: ?>
<h3>Silakan pilih anggota di daftar samping</h3>
<?php endif; ?>
</div>

<!-- Daftar anggota -->
<div class="col-md-4">
<h4>Daftar Kepengurusan </h4>
<ul class="list-group">
<?php
if ($all && $all->num_rows > 0) {
    while ($row = $all->fetch_assoc()) {
        echo '<li class="list-group-item">';
        echo '<a href="struktur_lengkap.php?id=' . $row['id'] . '"><strong>' . htmlspecialchars($row['nama']) . '</strong><br>';
        echo '<small>' . htmlspecialchars($row['jabatan']) . '</small></a>';
        echo '</li>';
    }
} else {
    echo "<li class='list-group-item'>Belum ada data anggota.</li>";
}
?>
</ul>
</div>

</div>
</div>

<!-- Footer -->
<footer class="mt-4">
<div class="container">
<div class="row">
<div class="col-md-4">
<h5>Kampung Fanindi</h5>
<p>Kampung yang menjunjung budaya dan pembangunan berkelanjutan.</p>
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
