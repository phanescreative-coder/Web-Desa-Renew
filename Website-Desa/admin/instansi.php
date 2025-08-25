<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../helpers/auth.php';
require_login();

$rows = $conn->query('SELECT * FROM instansi ORDER BY tanggal DESC'); // ambil semua kolom
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kelola Instansi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 m-0">Instansi</h1>
        <a href="instansi_tambah.php" class="btn btn-primary">+ Tambah</a>
    </div>
    <div class="table-responsive">
        <div class="mt-3">
            <a href="admin_dashboard.php" class="btn btn-secondary">← Kembali ke Dashboard</a>
        </div>
        <table class="table table-striped align-middle mt-2">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Peta</th>
                    <th style="width:160px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; while($r=$rows->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($r['judul']) ?></td>
                    <td><?= htmlspecialchars($r['tanggal']) ?></td>
                    <td>
                        <?php if(!empty($r['tempat'])): 
                            list($lat, $lng) = explode(',', $r['tempat']); ?>
                            <a href="https://www.google.com/maps?q=<?= $lat ?>,<?= $lng ?>" target="_blank" class="btn btn-sm btn-info">Lihat</a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td>
                        <a class="btn btn-sm btn-warning" href="instansi_edit.php?id=<?= $r['id'] ?>">Edit</a>
                        <a class="btn btn-sm btn-danger" href="instansi_hapus.php?id=<?= $r['id'] ?>" onclick="return confirm('Hapus instansi ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
