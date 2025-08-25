<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../helpers/auth.php';
require_login();

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $tempat = trim($_POST['tempat'] ?? '');
    $tanggal = $_POST['tanggal'] ?? date('Y-m-d');
    $gambar = null;
    $file = null;

    // Upload gambar
    if (!empty($_FILES['gambar']['name'])) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $newName = 'instansi_'.time().'.'.$ext;
            move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__.'/../uploads/'.$newName);
            $gambar = $newName;
        } else {
            $msg .= "Format gambar tidak valid. ";
        }
    }

    // Upload file (pdf, doc, docx)
    if (!empty($_FILES['file']['name'])) {
        $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['pdf', 'doc', 'docx'])) {
            $newFile = 'instansi_file_'.time().'.'.$ext;
            move_uploaded_file($_FILES['file']['tmp_name'], __DIR__.'/../uploads/'.$newFile);
            $file = $newFile;
        } else {
            $msg .= "Format file tidak valid. ";
        }
    }

    // Insert ke database
    $st = $conn->prepare('INSERT INTO instansi(judul, isi, tempat, tanggal, gambar, file) VALUES (?, ?, ?, ?, ?, ?)');
    $st->bind_param('ssssss', $judul, $isi, $tempat, $tanggal, $gambar, $file);
    $st->execute();

    header('Location: instansi.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambah Instansi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
<h1 class="h4 mb-3">Tambah Instansi</h1>
<?php if($msg): ?>
<div class="alert alert-warning"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>
<form method="post" enctype="multipart/form-data" class="card card-body shadow-sm">
    <div class="mb-3">
        <label class="form-label">Judul</label>
        <input class="form-control" name="judul" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Isi</label>
        <textarea class="form-control" name="isi" rows="8" required></textarea>
    </div>
<div class="mb-3">
    <label class="form-label">Lokasi di Google Maps</label>
    <input type="text" id="tempat" name="tempat" class="form-control" placeholder="Klik map untuk pilih titik" readonly required>
    <div id="map" style="height:300px;"></div>
</div>
<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY"></script>
<script>
let map, marker;
function initMap() {
    map = new google.maps.Map(document.getElementById("map"), {
        center: { lat: -6.200000, lng: 106.816666 }, // pusat default
        zoom: 12,
    });

    map.addListener('click', function(e) {
        placeMarker(e.latLng);
    });
}

function placeMarker(location) {
    if (marker) marker.setPosition(location);
    else marker = new google.maps.Marker({ position: location, map: map });

    document.getElementById('tempat').value = location.lat() + ',' + location.lng();
}

window.onload = initMap;
</script>

    <div class="mb-3">
        <label class="form-label">Gambar (jpg/png/webp)</label>
        <input type="file" name="gambar" class="form-control">
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="instansi.php" class="btn btn-link">Batal</a>
</form>
</div>
</body>
</html>
