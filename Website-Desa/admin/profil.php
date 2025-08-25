<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../helpers/auth.php';
require_login();

// Ambil profil pertama (hanya satu profil desa)
$p = $conn->query('SELECT * FROM profil LIMIT 1')->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim($_POST['nama_desa'] ?? '');
    $tagline   = trim($_POST['tagline'] ?? '');
    $visi      = trim($_POST['visi'] ?? '');
    $misi      = trim($_POST['misi'] ?? '');
    $sejarah   = trim($_POST['sejarah'] ?? '');
    $alamat    = trim($_POST['alamat'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $telp      = trim($_POST['telp'] ?? '');
    $maps      = trim($_POST['maps_embed'] ?? '');

    if ($p) {
        // UPDATE
        $st = $conn->prepare('UPDATE profil SET nama_desa=?, tagline=?, visi=?, misi=?, sejarah=?, alamat=?, email=?, telp=?, maps_embed=? WHERE id=?');
        $st->bind_param(
            'sssssssssi', 
            $nama, 
            $tagline, 
            $visi, 
            $misi, 
            $sejarah, 
            $alamat, 
            $email, 
            $telp, 
            $maps, 
            $p['id']
        );
    } else {
        // INSERT
        $st = $conn->prepare('INSERT INTO profil(nama_desa, tagline, visi, misi, sejarah, alamat, email, telp, maps_embed) VALUES(?,?,?,?,?,?,?,?,?)');
        $st->bind_param(
            'sssssssss', 
            $nama, 
            $tagline, 
            $visi, 
            $misi, 
            $sejarah, 
            $alamat, 
            $email, 
            $telp, 
            $maps
        );
    }

    if (!$st->execute()) {
        die("Query gagal: " . $conn->error);
    }

    header('Location: profil.php');
    exit;
}
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kelola Profil Desa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
<h1 class="h4 mb-3">Kelola Profil Desa</h1>
<form method="post" class="card card-body shadow-sm">
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Desa</label>
        <input class="form-control" name="nama_desa" value="<?= htmlspecialchars($p['nama_desa'] ?? '') ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Tagline</label>
        <input class="form-control" name="tagline" value="<?= htmlspecialchars($p['tagline'] ?? '') ?>">
    </div>
    <div class="col-12">
        <label class="form-label">Visi</label>
        <textarea class="form-control" name="visi" rows="2"><?= htmlspecialchars($p['visi'] ?? '') ?></textarea>
    </div>
    <div class="col-12">
        <label class="form-label">Misi</label>
        <textarea class="form-control" name="misi" rows="3"><?= htmlspecialchars($p['misi'] ?? '') ?></textarea>
    </div>
    <div class="col-12">
        <label class="form-label">Sejarah</label>
        <textarea class="form-control" name="sejarah" rows="5"><?= htmlspecialchars($p['sejarah'] ?? '') ?></textarea>
    </div>
    <div class="col-12">
        <label class="form-label">Alamat</label>
        <textarea class="form-control" name="alamat" rows="2"><?= htmlspecialchars($p['alamat'] ?? '') ?></textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input class="form-control" name="email" value="<?= htmlspecialchars($p['email'] ?? '') ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Telepon</label>
        <input class="form-control" name="telp" value="<?= htmlspecialchars($p['telp'] ?? '') ?>">
    </div>
    <div class="col-12">
        <label class="form-label">Google Maps Embed (iframe)</label>
        <textarea class="form-control" name="maps_embed" rows="3"><?= htmlspecialchars($p['maps_embed'] ?? '') ?></textarea>
    </div>
</div>
<div class="mt-3">
    <button class="btn btn-primary">Simpan</button> 
    <a href="admin_dashboard.php" class="btn btn-link">Kembali</a>
</div>
</form>
</div>
</body>
</html>
