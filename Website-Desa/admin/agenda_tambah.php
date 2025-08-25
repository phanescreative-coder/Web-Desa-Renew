<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../helpers/auth.php';
require_login();

if($_SERVER['REQUEST_METHOD']==='POST'){
    $judul     = trim($_POST['judul']??'');
    $lokasi    = trim($_POST['lokasi']??'');
    $waktu     = $_POST['waktu']??date('Y-m-d\TH:i');
    $deskripsi = trim($_POST['deskripsi']??'');

    // --- Upload Gambar ---
    $gambar = null;
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK){
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $filename = time().'_'.uniqid().'.'.$ext;
        $dest = __DIR__.'/../uploads/'.$filename;

        if(move_uploaded_file($_FILES['gambar']['tmp_name'], $dest)){
            $gambar = $filename;
        }
    }

   $st = $conn->prepare('INSERT INTO agenda(judul,gambar,tempat,tanggal,isi) VALUES(?,?,?,?,?)');

$st->bind_param('sssss', $judul, $gambar, $lokasi, $waktu, $deskripsi);

    $st->execute();

    header('Location: agenda.php');exit;
}
?>
<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambah Agenda</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h1 class="h4 mb-3">Tambah Agenda</h1>
    <form method="post" enctype="multipart/form-data" class="card card-body shadow-sm">
        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input class="form-control" name="judul" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Gambar</label>
            <input type="file" class="form-control" name="gambar" accept="image/*">
        </div>
        <div class="mb-3">
            <label class="form-label">Lokasi</label>
            <input class="form-control" name="lokasi" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Waktu</label>
            <input type="datetime-local" class="form-control" name="waktu" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea class="form-control" name="deskripsi" rows="5"></textarea>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="agenda.php" class="btn btn-link">Batal</a>
    </form>
</div>
</body>
</html>
