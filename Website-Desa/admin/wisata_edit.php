<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../helpers/auth.php';
require_login();

$id = (int)($_GET['id'] ?? 0);

// Ambil data wisata
$cur = $conn->query("SELECT * FROM wisata WHERE id=$id")->fetch_assoc();
if (!$cur) { die('Wisata tidak ditemukan'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $tempat = trim($_POST['tempat'] ?? '');
    $tanggal = trim($_POST['tanggal'] ?? '');
    $gambar = $cur['gambar'];
    $file = $cur['file'];

    // Upload gambar baru jika ada
    if (!empty($_FILES['gambar']['name'])) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','webp'])) {
            $new = 'wisata_'.time().'.'.$ext;
            move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__.'/../uploads/'.$new);
            $gambar = $new;
        }
    }

    // Upload file baru jika ada
    if (!empty($_FILES['file']['name'])) {
        $extFile = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
        $newFile = 'wisata_file_'.time().'.'.$extFile;
        move_uploaded_file($_FILES['file']['tmp_name'], __DIR__.'/../uploads/'.$newFile);
        $file = $newFile;
    }

    // Update data wisata
    $st = $conn->prepare('UPDATE wisata SET judul=?, isi=?, tempat=?, tanggal=?, gambar=?, file=? WHERE id=?');
    $st->bind_param('ssssssi', $judul, $isi, $tempat, $tanggal, $gambar, $file, $id);
    $st->execute();

    header('Location: wisata.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Wisata</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
<h1 class="h4 mb-3">Edit Wisata</h1>

<form method="post" enctype="multipart/form-data" class="card card-body shadow-sm">
  <div class="mb-3">
    <label class="form-label">Judul</label>
    <input class="form-control" name="judul" value="<?= htmlspecialchars($cur['judul']) ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Keterangan</label>
    <textarea class="form-control" name="isi" rows="6" required><?= htmlspecialchars($cur['isi']) ?></textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Tempat</label>
    <input class="form-control" name="tempat" value="<?= htmlspecialchars($cur['tempat']) ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Tanggal</label>
    <input type="date" class="form-control" name="tanggal" value="<?= htmlspecialchars($cur['tanggal']) ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Gambar</label>
    <input type="file" name="gambar" class="form-control">
    <?php if($cur['gambar']): ?>
      <img src="../uploads/<?= htmlspecialchars($cur['gambar']) ?>" class="img-fluid mt-2" style="max-height:120px">
    <?php endif; ?>
  </div>

  <div class="mb-3">
    <label class="form-label">File</label>
    <input type="file" name="file" class="form-control">
    <?php if($cur['file']): ?>
      <a href="../uploads/<?= htmlspecialchars($cur['file']) ?>" target="_blank" class="d-block mt-2">Lihat file saat ini</a>
    <?php endif; ?>
  </div>

  <div class="mb-3">
    <label class="form-label">Dibuat Pada</label>
    <input class="form-control" value="<?= htmlspecialchars($cur['created_at']) ?>" disabled>
  </div>

  <button class="btn btn-primary">Update</button>
  <a href="wisata.php" class="btn btn-link">Batal</a>
</form>
</div>
</body>
</html>
