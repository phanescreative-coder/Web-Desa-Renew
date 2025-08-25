<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../helpers/auth.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$ag = $conn->query("SELECT * FROM agenda WHERE id=$id")->fetch_assoc();
if(!$ag){ die('Agenda tidak ditemukan'); }

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $judul     = trim($_POST['judul'] ?? '');
    $lokasi    = trim($_POST['lokasi'] ?? '');
    $waktu     = $_POST['waktu'] ?? date('Y-m-d\TH:i');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    $gambar = $ag['gambar']; // default pakai yang lama
    if(!empty($_FILES['gambar']['name'])){
        $targetDir = __DIR__."/../uploads/";
        if(!is_dir($targetDir)){ mkdir($targetDir,0777,true); }
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $filename = 'agenda_'.time().'.'.$ext;
        $targetFile = $targetDir.$filename;

        if(move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile)){
            $gambar = $filename;
        }
    }

    $st = $conn->prepare('UPDATE agenda SET judul=?, lokasi=?, waktu=?, deskripsi=?, gambar=? WHERE id=?');
    $st->bind_param('sssssi', $judul, $lokasi, $waktu, $deskripsi, $gambar, $id);
    $st->execute();

    header('Location: agenda.php'); exit;
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Agenda</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h1 class="h4 mb-3">Edit Agenda</h1>
    <form method="post" enctype="multipart/form-data" class="card card-body shadow-sm">
        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input class="form-control" name="judul" value="<?= htmlspecialchars($ag['judul']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Lokasi</label>
            <input class="form-control" name="lokasi" value="<?= htmlspecialchars($ag['lokasi']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Waktu</label>
            <input type="datetime-local" class="form-control" name="waktu" value="<?= date('Y-m-d\TH:i', strtotime($ag['waktu'])) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea class="form-control" name="deskripsi" rows="5"><?= htmlspecialchars($ag['deskripsi']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Gambar</label>
            <?php if(!empty($ag['gambar'])): ?>
                <div class="mb-2">
                    <img src="../uploads/<?= htmlspecialchars($ag['gambar']) ?>" alt="Gambar Agenda" class="img-thumbnail" style="max-height:150px">
                </div>
            <?php endif; ?>
            <input type="file" class="form-control" name="gambar" accept="image/*">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
        </div>
        <button class="btn btn-primary">Update</button>
        <a href="agenda.php" class="btn btn-link">Batal</a>
    </form>
</div>
</body>
</html>
