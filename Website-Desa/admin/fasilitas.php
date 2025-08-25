<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../helpers/auth.php';
require_login();
$rows = $conn->query('SELECT id, judul, tanggal FROM fasilitas ORDER BY tanggal DESC');
?>
<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kelola Fasilitas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body>
<div class="container py-4">
<div class="d-flex justify-content-between align-items-center mb-3">
<h1 class="h4 m-0">Fasilitas</h1>
<a href="fasilitas_tambah.php" class="btn btn-primary">+ Tambah</a>
</div>
<div class="table-responsive">
<table class="table table-striped align-middle">
        <div class="mt-3">
  <a href="admin_dashboard.php" class="btn btn-secondary">← Kembali ke Dashboard</a>
</div>
<thead><tr><th>#</th><th>Judul</th><th>Tanggal</th><th style="width:160px">Aksi</th></tr></thead>
<tbody>
<?php $no=1; while($r=$rows->fetch_assoc()): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= htmlspecialchars($r['judul']) ?></td>
<td><?= htmlspecialchars($r['tanggal']) ?></td>
<td>
<a class="btn btn-sm btn-warning" href="fasilitas_edit.php?id=<?= $r['id'] ?>">Edit</a>
<a class="btn btn-sm btn-danger" href="fasilitas_hapus.php?id=<?= $r['id'] ?>" onclick="return confirm('Hapus fasilitas ini?')">Hapus</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>
</body></html>