<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../helpers/auth.php';
require_login();
$id=(int)($_GET['id']??0);
$cur=$conn->query("SELECT * FROM fasilitas WHERE id=$id")->fetch_assoc();
if(!$cur){ die('fasilitas tidak ditemukan'); }
if($_SERVER['REQUEST_METHOD']==='POST'){
$judul=trim($_POST['judul']??'');
$isi=trim($_POST['isi']??'');
$gambar=$cur['gambar'];
if(!empty($_FILES['gambar']['name'])){
$ext=strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
if(in_array($ext,['jpg','jpeg','png','webp'])){
$new= 'fasilitas_'.time().'.'.$ext;
move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__.'/../uploads/'.$new);
$gambar=$new;
}
}
$st=$conn->prepare('UPDATE fasilitas SET judul=?, isi=?, gambar=? WHERE id=?');
$st->bind_param('sssi',$judul,$isi,$gambar,$id);
$st->execute();
header('Location: fasilitas.php');exit;
}
?>
<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit fasilitas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body><div class="container py-4">
<h1 class="h4 mb-3">Edit Fasilitas</h1>
<form method="post" enctype="multipart/form-data" class="card card-body shadow-sm">
<div class="mb-3"><label class="form-label">Judul</label><input class="form-control" name="judul" value="<?= htmlspecialchars($cur['judul']) ?>" required></div>
<div class="mb-3"><label class="form-label">Isi</label><textarea class="form-control" name="isi" rows="8" required><?= htmlspecialchars($cur['isi']) ?></textarea></div>
<div class="mb-3"><label class="form-label">Gambar</label><input type="file" name="gambar" class="form-control">
<?php if($cur['gambar']): ?><img src="../uploads/<?= htmlspecialchars($cur['gambar']) ?>" class="img-fluid mt-2" style="max-height:120px"><?php endif; ?></div>
<button class="btn btn-primary">Update</button>
<a href="fasilitas.php" class="btn btn-link">Batal</a>
</form>
</div></body></html>

