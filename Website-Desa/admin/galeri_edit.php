<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../helpers/auth.php';
require_login();

$id = (int)($_GET['id'] ?? 0);

// Ambil data galeri
$cur = $conn->query("SELECT * FROM galeri WHERE id=$id")->fetch_assoc();
if (!$cur) { die('Galeri tidak ditemukan'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $keterangan = trim($_POST['isi'] ?? '');
    $gambar = $cur['gambar'];

    // Upload gambar baru jika ada
    if (!empty($_FILES['gambar']['name'])) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','webp'])) {
            $new = 'galeri_'.time().'.'.$ext;
            move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__.'/../uploads/'.$new);
            $gambar = $new;
        }
    }

    // Update data galeri (timestamp dibuat_pada tetap)
    $st = $conn->prepare('UPDATE galeri SET judul=?, keterangan=?, gambar=? WHERE id=?');
    $st->bind_param('sssi', $judul, $keterangan, $gambar, $id);
    $st->execute();

    header('Location: galeri.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Galeri</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
<h1 class="h4 mb-3">Edit Galeri</h1>

<form method="post" enctype="multipart/form-data" class="card card-body shadow-sm">
  <div class="mb-3">
    <label class="form-label">Judul</label>
    <input class="form-control" name="judul" value="<?= htmlspecialchars($cur['judul']) ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Keterangan</label>
    <textarea class="form-control" name="isi" rows="8" required><?= htmlspecialchars($cur['keterangan']) ?></textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Gambar</label>
    <input type="file" name="gambar" class="form-control">
    <?php if($cur['gambar']): ?>
      <img src="../uploads/<?= htmlspecialchars($cur['gambar']) ?>" class="img-fluid mt-2" style="max-height:120px">
    <?php endif; ?>
  </div>

  <div class="mb-3">
    <label class="form-label">Dibuat Pada</label>
    <input class="form-control" value="<?= htmlspecialchars($cur['dibuat_pada']) ?>" disabled>
  </div>

  <button class="btn btn-primary">Update</button>
  <a href="galeri.php" class="btn btn-link">Batal</a>
</form>
</div>
</body>
</html>
