<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../helpers/auth.php';
require_login();

$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $judul = trim($_POST['judul'] ?? '');

    if(!empty($_FILES['file']['name'])){
        $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];

        if(in_array($ext, $allowed)){
            $newFileName = 'umkm_'.time().'.'.$ext;
            $uploadPath = __DIR__.'/../uploads/'.$newFileName;

            if(move_uploaded_file($_FILES['file']['tmp_name'], $uploadPath)){
                $stmt = $conn->prepare('INSERT INTO umkm(judul, file) VALUES (?, ?)');
                if(!$stmt){
                    die("Prepare failed: ".$conn->error);
                }
                $stmt->bind_param('ss', $judul, $newFileName);

                if($stmt->execute()){
                    header('Location: ../admin/admin_dashboard.php'); // redirect ke dashboard
                    exit;
                } else {
                    $error = "Gagal menyimpan data: " . $stmt->error;
                }
            } else {
                $error = "Gagal mengunggah file.";
            }
        } else {
            $error = "Format file tidak diperbolehkan. Hanya: jpg, jpeg, png, webp.";
        }
    } else {
        $error = "File harus diunggah.";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Upload UMKM</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h1 class="h4 mb-3">Upload UMKM</h1>

    <?php if($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="card card-body shadow-sm">
        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input class="form-control" name="judul" required value="<?= htmlspecialchars($_POST['judul'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">File (jpg/png/webp)</label>
            <input type="file" name="file" class="form-control" required>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="../admin_dashboard.php" class="btn btn-link">Batal</a>
    </form>
</div>
</body>
</html>
