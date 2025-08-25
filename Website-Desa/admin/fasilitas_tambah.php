<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../helpers/auth.php';
require_login();
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
$judul=trim($_POST['judul']??'');
$isi=trim($_POST['isi']??'');
$tanggal=date('Y-m-d');
$gambar=null;
if(!empty($_FILES['gambar']['name'])){
$ext=strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
if(in_array($ext,['jpg','jpeg','png','webp'])){
$new= 'fasilitas_'.time().'.'.$ext;
move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__.'/../uploads/'.$new);
$gambar=$new;
}
}
$st=$conn->prepare('INSERT INTO fasilitas(judul,isi,gambar,tanggal) VALUES(?,?,?,?)');
$st->bind_param('ssss',$judul,$isi,$gambar,$tanggal);
$st->execute();
header('Location: fasilitas.php');exit;
}
?>
<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambah Fasilitas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body><div class="container py-4">
<h1 class="h4 mb-3">Tambah Fasilitas</h1>
<form method="post" enctype="multipart/form-data" class="card card-body shadow-sm">
<div class="mb-3"><label class="form-label">Judul</label><input class="form-control" name="judul" required></div>
<div class="mb-3"><label class="form-label">Isi</label><textarea class="form-control" name="isi" rows="8" required></textarea></div>
<div class="mb-3"><label class="form-label">Gambar (jpg/png/webp)</label><input type="file" name="gambar" class="form-control"></div>
<button class="btn btn-primary">Simpan</button>
<a href="fasilitas.php" class="btn btn-link">Batal</a>
</form>
</div></body></html>