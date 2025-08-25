<?php 
// header.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kampung Fanindi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<style>
/* Reset & Flex agar footer sticky */
html, body {
    height: 100%;
    margin: 0;
    display: flex;
    flex-direction: column;
}

main.content-wrapper {
    flex: 1 0 auto; /* konten mengembang, footer tetap di bawah */
    min-height: calc(100vh - 80px); /* tinggi navbar */
    padding-top: 20px;
}

/* Navbar */
.navbar-custom {
    background-color: #1b7fccff;
    z-index: 1100;
}
.navbar-brand img { height: 60px; margin-right: 10px; }
.navbar-nav .nav-link { color: white; margin-left: 15px; }
.navbar-nav .nav-link:hover { text-decoration: underline; }

/* Hero Section */
.hero {
    background: url('img/img1.png') no-repeat center center/cover;
    color: white;
    height: 100vh;
    position: relative;
    margin-top: 0;
    padding-top: 80px;
}
.hero::before {
    content: "";
    position: absolute;
    top:0; left:0; right:0; bottom:0;
    background: rgba(0,0,0,0.4);
    z-index:0;
    pointer-events:none;
}
.hero-content {
    position: relative;
    z-index:1;
    top:50%;
    transform: translateY(-50%);
    text-align:center;
    padding:0 15px;
}

/* Responsive Navbar */
@media (max-width: 767px) {
    .navbar-nav { text-align:center; }
    .navbar-nav .nav-link { margin:5px 0; }
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
<div class="container">
<a class="navbar-brand d-flex align-items-center" href="index.php">
<img src="img/logo.png" alt="Logo Desa" class="me-2">
<div>
<span class="fw-bold">Kampung Fanindi</span><br>
<small>Kabupaten Supiori</small>
</div>
</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
<span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse justify-content-end" id="navbarNav">
<ul class="navbar-nav">
<li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
<li class="nav-item"><a class="nav-link" href="profil.php">Profil</a></li>
<li class="nav-item"><a class="nav-link" href="berita.php">Berita</a></li>
<li class="nav-item"><a class="nav-link" href="agenda.php">Agenda</a></li>
<li class="nav-item"><a class="nav-link" href="galeri.php">Galeri</a></li>
<li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
<li class="nav-item"><a class="nav-link" href="wisata.php">Wisata</a></li>
</ul>
</div>
</div>
</nav>

<main class="content-wrapper">
<!-- Konten halaman mulai di sini -->
