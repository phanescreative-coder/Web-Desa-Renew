<?php 
include 'config/database.php'; 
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
    /* Hero section */
    .hero {
      background: url('img/img1.png') no-repeat center center/cover;
      color: white;
      height: 100vh;
      position: relative;
    }
    .hero::before {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.4); /* overlay gelap */
    }
    .hero-content {
      position: relative;
      z-index: 2;
      top: 30%;
      transform: translateY(-50%);
      text-align: center;
    }
    .navbar-custom {
      background-color: #1b7fccff;
    }
    .navbar-brand img {
      height: 60px;
      margin-right: 10px;
    }

  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="img/logo.png" alt="Logo Desa" class="me-2" style="height:55px;">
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
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero d-flex align-items-center">
  <div class="container hero-content text-center">
    <h1 class="display-4 fw-bold">Selamat Datang<br>Website Resmi Kampung Fanindi</h1>
    <p class="lead">Sumber informasi terbaru tentang pemerintahan di Kampung Fanindi</p>
  </div>
</section>

<!-- Jelajahi Desa -->
<section class="jelajahi-desa py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-5 mb-4 mb-md-0">
        <h2 class="fw-bold text-primary">JELAJAHI KAMPUNG</h2>
        <p>
          Melalui website ini Anda dapat menjelajahi segala hal yang terkait dengan kegiatan desa, mulai dari profil desa, agenda, berita, hingga UMKM lokal.
        </p>
      </div>
      <div class="col-md-7">
        <div class="row g-4">
          <div class="col-6">
            <div class="card shadow-sm text-center p-4 h-100">
              <h6 class="fw-bold text-primary">PROFIL DESA</h6>
              <a href="profil.php" class="btn btn-outline-primary">Lihat Semua Profil</a>
            </div>
          </div>
          <div class="col-6">
            <div class="card shadow-sm text-center p-4 h-100">
              <h6 class="fw-bold text-primary">AGENDA DESA</h6>
              <a href="agenda.php" class="btn btn-outline-primary">Lihat Semua Agenda</a>
            </div>
          </div>
          <div class="col-6">
            <div class="card shadow-sm text-center p-4 h-100">
              <h6 class="fw-bold text-primary">WISATA</h6>
              <a href="wisata.php" class="btn btn-outline-primary">Lihat Semua Desa</a>
            </div>
          </div>
          <div class="col-6">
            <div class="card shadow-sm text-center p-4 h-100">
              <h6 class="fw-bold text-primary">UMKM</h6>
              <a href="umkm.php" class="btn btn-outline-primary">Lihat Semua Desa</a>
            </div>
          </div>
          <div class="col-6">
            <div class="card shadow-sm text-center p-4 h-100">
              <h6 class="fw-bold text-primary">FASILITAS</h6>
              <a href="fasilitas.php" class="btn btn-outline-primary">Lihat Semua Desa</a>
            </div>
          </div>
                    <div class="col-6">
            <div class="card shadow-sm text-center p-4 h-100">
              <h6 class="fw-bold text-primary">INSTANSI</h6>
              <a href="instansi.php" class="btn btn-outline-primary">Lihat Semua Desa</a>
            </div>
          </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Slider Penghargaan Desa -->
<section class="penghargaan-desa py-5 bg-light">
  <div class="container">
    <h2 class="fw-bold text-center mb-4 text-primary">Penghargaan Desa</h2>
    <p class="text-center mb-5">Beberapa pencapaian dan prestasi desa</p>

    <?php
    // Ambil data slider dari database
    $sliderResult = $conn->query("SELECT * FROM slider WHERE aktif=1 ORDER BY urutan ASC");
    if($sliderResult && $sliderResult->num_rows > 0):
      $slides = $sliderResult->fetch_all(MYSQLI_ASSOC);
      $chunks = array_chunk($slides, 2); // 2 slide per carousel-item
    ?>
    <div id="penghargaanCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
      
      <!-- Indicators -->
      <div class="carousel-indicators mb-3">
        <?php foreach($chunks as $index => $chunk): ?>
          <button type="button" data-bs-target="#penghargaanCarousel" data-bs-slide-to="<?= $index ?>" class="<?= $index===0 ? 'active' : '' ?>"></button>
        <?php endforeach; ?>
      </div>

      <div class="carousel-inner">
        <?php foreach($chunks as $index => $chunk): ?>
        <div class="carousel-item <?= $index===0 ? 'active' : '' ?>">
          <div class="row justify-content-center g-4">
            <?php foreach($chunk as $row): ?>
            <div class="col-md-6">
              <div class="card shadow-sm h-100">
                <img src="uploads/slider/<?= htmlspecialchars($row['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['judul']) ?>" style="height:250px; object-fit:cover;">
                <div class="card-body">
                  <h5 class="fw-bold"><?= htmlspecialchars($row['judul']) ?></h5>
                  <p class="text-muted"><?= htmlspecialchars($row['deskripsi']) ?></p>
                  <?php if(!empty($row['link'])): ?>
                    <a href="<?= htmlspecialchars($row['link']) ?>" class="btn btn-outline-primary btn-sm">Lihat Detail</a>
                  <?php endif; ?>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#penghargaanCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#penghargaanCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>
    <?php else: ?>
      <p class="text-center">Belum ada slide untuk ditampilkan.</p>
    <?php endif; ?>
  </div>
</section>



<!-- Sambutan Kepala Desa -->
<section class="sambutan-desa py-5 bg-light">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-5 text-center mb-4 mb-md-0">
        <img src="img/logo.png" alt="Logo Desa" class="img-fluid shadow" style="max-width: 400px;">
      </div>
      <div class="col-md-7">
        <h2 class="fw-bold text-primary">Sambutan Kepala Kampung Fanindi</h2>
        <h5 class="fw-bold mt-3">Ronald salawane</h5>
        <p class="mb-1"><strong>Kepala Kampung Fanindi</strong></p>
        <p class="mt-3"><strong>Salam Sejahtera</strong></p>
        <p>
          Puji syukur kita panjatkan ke hadirat Tuhan Yang Maha Kuasa, karena atas kasih dan karunia-Nya, Kampung Fanindi, Distrik Supiori Selatan, Kabupaten Biak Numfor dapat meluncurkan website resmi ini sebagai sarana informasi dan komunikasi bagi seluruh masyarakat.
Website ini hadir sebagai wujud komitmen kami dalam mewujudkan keterbukaan informasi, memperkenalkan potensi kampung, serta mendekatkan pelayanan kepada masyarakat. Melalui media ini, kami berharap setiap warga maupun pihak luar dapat lebih mudah mengakses informasi mengenai pemerintahan kampung, kegiatan pembangunan, kebudayaan, serta potensi sumber daya alam yang dimiliki Kampung Fanindi.
Kami juga berharap website ini menjadi ruang bersama untuk mempererat persaudaraan, membangun transparansi, serta mendorong partisipasi aktif masyarakat dalam pembangunan kampung yang lebih maju, mandiri, dan sejahtera.
Akhir kata, kami mengajak seluruh masyarakat Kampung Fanindi, baik yang berada di kampung maupun di perantauan, untuk turut mendukung dan memanfaatkan website ini dengan sebaik-baiknya. Semoga dengan adanya website ini, Kampung Fanindi semakin dikenal, semakin maju, dan menjadi kebanggaan kita semua.

        </p>
        <p>Salam hormat,
Kepala Kampung Fanindi
Distrik Supiori Selatan, Kabupaten Biak Numfor</p>
      </div>
    </div>
  </div>
</section>

<!-- Struktur Desa -->
<section class="struktur-singkat py-5">
  <div class="container">
    <h2 class="fw-bold text-center text-primary mb-4">Struktur Organisasi Kampung Fanindi</h2>
    <div class="row">
      <?php
      $result = mysqli_query($conn, "SELECT * FROM struktur_desa ORDER BY urutan ASC LIMIT 4");
      while ($row = mysqli_fetch_assoc($result)) {
      ?>
      <div class="col-md-3 col-sm-6 mb-4">
        <div class="card shadow-sm border-0 h-100">
          <img src="uploads/<?= $row['foto'] ?>" class="card-img-top" style="height:220px; object-fit:cover;" alt="<?= $row['nama'] ?>">
          <div class="card-body bg-primary text-white text-center">
            <h5 class="fw-bold"><?= $row['nama'] ?></h5>
            <p><?= $row['jabatan'] ?></p>
          </div>
        </div>
      </div>
      <?php } ?>
    </div>
    <div class="text-center mt-4">
      <a href="struktur_lengkap.php" class="btn btn-primary btn-lg">Lihat Struktur Lengkap</a>
    </div>
  </div>
</section>

<!-- Berita -->
<section class="py-5">
  <div class="container">
    <h2 class="mb-4 text-primary">Berita Terkini</h2>
    <div class="row">
      <?php
      $result = mysqli_query($conn, "SELECT * FROM berita ORDER BY id DESC LIMIT 3");
      while ($row = mysqli_fetch_assoc($result)) {
      ?>
      <div class="col-md-4 mb-3">
        <div class="card h-100 shadow-sm">
          <img src="uploads/<?= $row['gambar'] ?>" class="card-img-top" alt="berita">
          <div class="card-body">
            <h5 class="card-title"><?= $row['judul'] ?></h5>
            <p><?= substr($row['isi'], 0, 80) ?>...</p>
            <a href="berita.php?id=<?= $row['id'] ?>" class="btn btn-outline-primary btn-sm">Baca Selengkapnya</a>
          </div>
        </div>
      </div>
      <?php } ?>
    </div>
    <div class="text-center mt-3">
      <a href="berita.php" class="btn btn-outline-primary">Lihat Semua Berita</a>
    </div>
  </div>
</section>

<!-- Agenda -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="mb-4 text-primary">Agenda Desa</h2>
    <div class="row">
      <?php
      $result = mysqli_query($conn, "SELECT * FROM agenda ORDER BY id DESC LIMIT 3");
      while ($row = mysqli_fetch_assoc($result)) {
      ?>
      <div class="col-md-4 mb-3">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title"><?= $row['judul'] ?></h5>
            <p><?= substr($row['isi'], 0, 80) ?>...</p>
            <a href="agenda.php?id=<?= $row['id'] ?>" class="btn btn-outline-primary btn-sm">Lihat Detail</a>
          </div>
        </div>
      </div>
      <?php } ?>
    </div>
    <div class="text-center mt-3">
      <a href="agenda.php" class="btn btn-outline-primary">Lihat Semua Agenda</a>
    </div>
  </div>
</section>

<!-- Galeri -->
<section class="py-5">
  <div class="container">
    <h2 class="mb-4 text-primary">Galeri Desa</h2>
    <div class="row g-3">
      <?php
      $result = mysqli_query($conn, "SELECT * FROM galeri ORDER BY id DESC LIMIT 4");
      while ($row = mysqli_fetch_assoc($result)) {
      ?>
      <div class="col-md-3 col-6">
        <img src="uploads/<?= $row['gambar'] ?>" class="img-fluid rounded shadow-sm" alt="galeri">
      </div>
      <?php } ?>
    </div>
    <div class="text-center mt-3">
      <a href="galeri.php" class="btn btn-outline-primary">Lihat Semua Galeri</a>
    </div>
  </div>
</section>

<!-- Peta Desa -->
<section class="maps-desa py-5 bg-light">
  <div class="container">
    <h2 class="fw-bold text-center mb-4 text-primary">Peta Lokasi Kampung Fanindi</h2>
    <div class="map-responsive shadow rounded">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31915.32340694544!2d135.52931417431634!3d-0.8142548999999955!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x680181bf3d13a267%3A0xf48e2dd5909b68ab!2skampung%20fanindi!5e0!3m2!1sid!2sid!4v1756004721610!5m2!1sid!2sid"
        width="100%" 
        height="450" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
  </div>
</section>

<!-- Footer -->
<?php include 'footer.php'; ?> 

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
