<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../helpers/auth.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$cur = $conn->query("SELECT * FROM instansi WHERE id=$id")->fetch_assoc();
if (!$cur) { die('Instansi tidak ditemukan'); }

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $tempat = trim($_POST['tempat'] ?? '');
    $tanggal = $_POST['tanggal'] ?? $cur['tanggal'];
    $gambar = $cur['gambar'];
    $file = $cur['file'];

    // Upload gambar
    if (!empty($_FILES['gambar']['name'])) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','webp'])) {
            $new = 'instansi_'.time().'.'.$ext;
            move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__.'/../uploads/'.$new);
            $gambar = $new;
        } else {
            $msg .= "Format gambar tidak valid. ";
        }
    }

    // Upload file
    if (!empty($_FILES['file']['name'])) {
        $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['pdf','doc','docx'])) {
            $newFile = 'instansi_file_'.time().'.'.$ext;
            move_uploaded_file($_FILES['file']['tmp_name'], __DIR__.'/../uploads/'.$newFile);
            $file = $newFile;
        } else {
            $msg .= "Format file tidak valid. ";
        }
    }

    $st = $conn->prepare('UPDATE instansi SET judul=?, isi=?, tempat=?, tanggal=?, gambar=?, file=? WHERE id=?');
    $st->bind_param('ssssssi', $judul, $isi, $tempat, $tanggal, $gambar, $file, $id);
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
<title>Edit Instansi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
<h1 class="h4 mb-3">Edit Instansi</h1>

<?php if($msg): ?>
<div class="alert alert-warning"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="card card-body shadow-sm">
    <div class="mb-3">
        <label class="form-label">Judul</label>
        <input class="form-control" name="judul" value="<?= htmlspecialchars($cur['judul']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Isi</label>
        <textarea class="form-control" name="isi" rows="8" required><?= htmlspecialchars($cur['isi']) ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Tanggal</label>
        <input type="date" class="form-control" name="tanggal" value="<?= htmlspecialchars($cur['tanggal']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Lokasi di Google Maps</label>
        <input type="text" id="tempat" name="tempat" class="form-control" value="<?= htmlspecialchars($cur['tempat']) ?>" placeholder="Klik map untuk pilih titik" readonly required>
        <div id="map" style="height:300px; margin-top:10px;"></div>
    </div>
    <div class="mb-3">
        <label class="form-label">Gambar (jpg/png/webp)</label>
        <input type="file" name="gambar" class="form-control">
        <?php if($cur['gambar']): ?>
            <img src="../uploads/<?= htmlspecialchars($cur['gambar']) ?>" class="img-fluid mt-2" style="max-height:120px">
        <?php endif; ?>
    </div>
    <div class="mb-3">
        <label class="form-label">File Pendukung (pdf/doc/docx)</label>
        <input type="file" name="file" class="form-control">
        <?php if($cur['file']): ?>
            <a href="../uploads/<?= htmlspecialchars($cur['file']) ?>" target="_blank" class="d-block mt-1">Lihat file saat ini</a>
        <?php endif; ?>
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="instansi.php" class="btn btn-link">Batal</a>
</form>
</div>

<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY"></script>
<script>
let map, marker;
function initMap() {
    const latlng = <?= !empty($cur['tempat']) ? ('{lat: '.explode(',', $cur['tempat'])[0].', lng: '.explode(',', $cur['tempat'])[1].'}') : '{lat: -6.200000, lng: 106.816666}' ?>;
    map = new google.maps.Map(document.getElementById('map'), {
        center: latlng,
        zoom: 14
    });
    marker = new google.maps.Marker({
        position: latlng,
        map: map,
        draggable: true
    });

    // Update input saat marker digeser
    marker.addListener('dragend', function() {
        const pos = marker.getPosition();
        document.getElementById('tempat').value = pos.lat() + ',' + pos.lng();
    });

    // Klik di map untuk pindah marker
    map.addListener('click', function(e) {
        marker.setPosition(e.latLng);
        document.getElementById('tempat').value = e.latLng.lat() + ',' + e.latLng.lng();
    });
}

window.onload = initMap;
</script>
</body>
</html>
