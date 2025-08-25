<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../helpers/auth.php';
require_login();

// ======= HANDLE FORM SUBMIT =======
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['judul'] ?? '';
    $deskripsi = $_POST['deskripsi'] ?? '';
    $link = $_POST['link'] ?? '';
    $urutan = $_POST['urutan'] ?? 0;
    $aktif = isset($_POST['aktif']) ? 1 : 0;

    // upload gambar jika ada
    $gambar = null;
    if (!empty($_FILES['gambar']['name'])) {
        $targetDir = __DIR__."/../uploads/slider/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        $gambar = time().'_'.basename($_FILES['gambar']['name']);
        $targetFile = $targetDir.$gambar;
        if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile)) {
            $errors[] = "Gagal mengupload gambar.";
            $gambar = null;
        }
    }

    if (empty($errors)) {
        if (!empty($_POST['id'])) {
            // Update
            $id = (int)$_POST['id'];
            $sql = "UPDATE slider SET judul=?, deskripsi=?, link=?, urutan=?, aktif=?"
                 . ($gambar ? ", gambar=?" : "")
                 . " WHERE id=?";
            $stmt = $conn->prepare($sql);
            if ($gambar) {
                $stmt->bind_param('sssiiii', $judul, $deskripsi, $link, $urutan, $aktif, $gambar, $id);
            } else {
                $stmt->bind_param('sssiii', $judul, $deskripsi, $link, $urutan, $aktif, $id);
            }
            $stmt->execute();
        } else {
            // Insert
            $stmt = $conn->prepare("INSERT INTO slider (judul, deskripsi, link, urutan, aktif, gambar) VALUES (?,?,?,?,?,?)");
            $stmt->bind_param('sssiss', $judul, $deskripsi, $link, $urutan, $aktif, $gambar);
            $stmt->execute();
        }
        header("Location: slider.php");
        exit;
    }
}

// ======= HANDLE DELETE =======
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    // hapus file gambar dulu
    $r = $conn->query("SELECT gambar FROM slider WHERE id=$id")->fetch_assoc();
    if ($r && $r['gambar'] && file_exists(__DIR__.'/../uploads/slider/'.$r['gambar'])) {
        unlink(__DIR__.'/../uploads/slider/'.$r['gambar']);
    }
    $conn->query("DELETE FROM slider WHERE id=$id");
    header("Location: slider.php");
    exit;
}

// ======= AMBIL DATA =======
$rows = $conn->query("SELECT * FROM slider ORDER BY urutan ASC");

// ======= AMBIL DATA UNTUK EDIT =======
$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $edit = $conn->query("SELECT * FROM slider WHERE id=$id")->fetch_assoc();
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kelola Slider</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">

<div class="d-flex justify-content-between align-items-center mb-3">
<h1 class="h4 m-0">Slider</h1>
<a href="admin_dashboard.php" class="btn btn-secondary">← Kembali ke Dashboard</a>
</div>

<?php if($errors): ?>
<div class="alert alert-danger"><?= implode('<br>',$errors) ?></div>
<?php endif; ?>

<!-- FORM TAMBAH / EDIT -->
<div class="card mb-4">
<div class="card-body">
<form method="post" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
<div class="mb-3">
<label class="form-label">Judul</label>
<input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($edit['judul'] ?? '') ?>" required>
</div>
<div class="mb-3">
<label class="form-label">Deskripsi</label>
<textarea name="deskripsi" class="form-control"><?= htmlspecialchars($edit['deskripsi'] ?? '') ?></textarea>
</div>
<div class="mb-3">
<label class="form-label">Link</label>
<input type="text" name="link" class="form-control" value="<?= htmlspecialchars($edit['link'] ?? '') ?>">
</div>
<div class="mb-3">
<label class="form-label">Urutan</label>
<input type="number" name="urutan" class="form-control" value="<?= $edit['urutan'] ?? 0 ?>">
</div>
<div class="mb-3">
<label class="form-label">Gambar</label>
<input type="file" name="gambar" class="form-control">
<?php if(!empty($edit['gambar'])): ?>
<img src="../uploads/slider/<?= $edit['gambar'] ?>" style="height:80px;margin-top:5px;">
<?php endif; ?>
</div>
<div class="form-check mb-3">
<input class="form-check-input" type="checkbox" name="aktif" value="1" <?= (!isset($edit['aktif']) || $edit['aktif']==1) ? 'checked':'' ?>>
<label class="form-check-label">Aktif</label>
</div>
<button class="btn btn-primary"><?= $edit ? 'Update' : 'Tambah' ?></button>
</form>
</div>
</div>

<!-- TABEL DATA -->
<div class="table-responsive">
<table class="table table-striped align-middle">
<thead>
<tr>
<th>#</th><th>Judul</th><th>Urutan</th><th>Aktif</th><th style="width:180px">Aksi</th>
</tr>
</thead>
<tbody>
<?php $no=1; while($r=$rows->fetch_assoc()): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= htmlspecialchars($r['judul']) ?></td>
<td><?= $r['urutan'] ?></td>
<td><?= $r['aktif'] ? 'Ya' : 'Tidak' ?></td>
<td>
<a class="btn btn-sm btn-warning" href="?edit=<?= $r['id'] ?>">Edit</a>
<a class="btn btn-sm btn-danger" href="?hapus=<?= $r['id'] ?>" onclick="return confirm('Hapus slider ini?')">Hapus</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

</div>
</body>
</html>
