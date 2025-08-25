<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../helpers/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');
    $gambar = null;
    $file = null;

    // Upload gambar
    if (!empty($_FILES['gambar']['name'])) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','webp'])) {
            $gambar = 'galeri_'.time().'_g.'.$ext;
            move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__.'/../uploads/'.$gambar);
        }
    }

    // Upload file (opsional)
    if (!empty($_FILES['file']['name'])) {
        $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','webp','pdf','docx'])) {
            $file = 'galeri_'.time().'_f.'.$ext;
            move_uploaded_file($_FILES['file']['tmp_name'], __DIR__.'/../uploads/'.$file);
        }
    }

    // Insert data
    $stmt = $conn->prepare('INSERT INTO galeri (judul, keterangan, gambar, file) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssss', $judul, $keterangan, $gambar, $file);
    $stmt->execute();

    header('Location: galeri.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambah Galeri</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
<h1 class="h4 mb-3">Tambah Galeri</h1>

<form method="post" enctype="multipart/form-data" class="card card-body shadow-sm">
  <div class="mb-3">
    <label class="form-label">Judul</label>
    <input class="form-control" name="judul" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Keterangan</label>
    <textarea class="form-control" name="keterangan" rows="4"></textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Gambar (jpg/png/webp)</label>
    <input type="file" name="gambar" class="form-control">
  </div>



  <button class="btn btn-primary">Simpan</button>
  <a href="galeri.php" class="btn btn-link">Batal</a>
</form>
</div>
</body>
</html>
