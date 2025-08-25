<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../helpers/auth.php';
require_login();

// Hitung jumlah data
$counts = [
    'Berita' => ['count' => $conn->query('SELECT COUNT(*) c FROM berita')->fetch_assoc()['c'] ?? 0, 'icon' => 'bi-newspaper'],
    'Galeri' => ['count' => $conn->query('SELECT COUNT(*) c FROM galeri')->fetch_assoc()['c'] ?? 0, 'icon' => 'bi-image'],
    'Agenda' => ['count' => $conn->query('SELECT COUNT(*) c FROM agenda')->fetch_assoc()['c'] ?? 0, 'icon' => 'bi-calendar-event'],
    'UMKM' => ['count' => $conn->query('SELECT COUNT(*) c FROM umkm')->fetch_assoc()['c'] ?? 0, 'icon' => 'bi-shop'],
    'Wisata' => ['count' => $conn->query('SELECT COUNT(*) c FROM wisata')->fetch_assoc()['c'] ?? 0, 'icon' => 'bi-geo-alt'],
    'Fasilitas' => ['count' => $conn->query('SELECT COUNT(*) c FROM fasilitas')->fetch_assoc()['c'] ?? 0, 'icon' => 'bi-building'],
    'Instansi' => ['count' => $conn->query('SELECT COUNT(*) c FROM instansi')->fetch_assoc()['c'] ?? 0, 'icon' => 'bi-people'],
    'Slider' => ['count' => $conn->query('SELECT COUNT(*) c FROM slider')->fetch_assoc()['c'] ?? 0, 'icon' => 'bi-sliders'],
];

// Ambil data kontak footer
$kontak = $conn->query("SELECT * FROM kontak_footer LIMIT 1")->fetch_assoc();

// --- Proses form update footer ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_footer'])) {
    $alamat = $_POST['alamat'] ?? '';
    $email = $_POST['email'] ?? '';
    $telp = $_POST['telp'] ?? '';
    $fb = $_POST['facebook'] ?? '';
    $ig = $_POST['instagram'] ?? '';
    $wa = $_POST['whatsapp'] ?? '';

    if ($kontak) {
        $stmt = $conn->prepare("UPDATE kontak_footer SET alamat=?, email=?, telp=?, facebook=?, instagram=?, whatsapp=? WHERE id=?");
        $stmt->bind_param("ssssssi", $alamat, $email, $telp, $fb, $ig, $wa, $kontak['id']);
    } else {
        $stmt = $conn->prepare("INSERT INTO kontak_footer (alamat,email,telp,facebook,instagram,whatsapp) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssssss", $alamat, $email, $telp, $fb, $ig, $wa);
    }
    $stmt->execute();
    header("Location: admin_dashboard.php");
    exit;
}

// --- Proses tambah anggota baru ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_member'])) {
    $nama = $_POST['nama'] ?? '';
    $jabatan = $_POST['jabatan'] ?? '';
    $urutan = (int)($_POST['urutan'] ?? 0);

    $foto = null;
    if (!empty($_FILES['foto']['name'])) {
        $target_dir = __DIR__ . '/../uploads/';
        $foto = time().'_'.basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], $target_dir.$foto);
    }

    $stmt = $conn->prepare("INSERT INTO struktur_desa (nama,jabatan,foto,urutan) VALUES (?,?,?,?)");
    $stmt->bind_param("sssi", $nama, $jabatan, $foto, $urutan);
    $stmt->execute();
    header("Location: admin_dashboard.php#anggota");
    exit;
}

// --- Proses hapus anggota ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_member'])) {
    $id = (int)$_POST['delete_member'];
    $conn->query("DELETE FROM struktur_desa WHERE id=$id");
    header("Location: admin_dashboard.php#anggota");
    exit;
}

// --- Proses edit anggota ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_member'])) {
    $id = (int)$_POST['edit_member'];
    $nama = $_POST['nama'] ?? '';
    $jabatan = $_POST['jabatan'] ?? '';
    $urutan = (int)($_POST['urutan'] ?? 0);
    $foto = null;

    if (!empty($_FILES['foto']['name'])) {
        $target_dir = __DIR__ . '/../uploads/';
        $foto = time().'_'.basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], $target_dir.$foto);
        $stmt = $conn->prepare("UPDATE struktur_desa SET nama=?, jabatan=?, urutan=?, foto=? WHERE id=?");
        $stmt->bind_param("ssisi", $nama, $jabatan, $urutan, $foto, $id);
    } else {
        $stmt = $conn->prepare("UPDATE struktur_desa SET nama=?, jabatan=?, urutan=? WHERE id=?");
        $stmt->bind_param("ssii", $nama, $jabatan, $urutan, $id);
    }
    $stmt->execute();
    header("Location: admin_dashboard.php#anggota");
    exit;
}

// Ambil semua anggota
$members = $conn->query("SELECT * FROM struktur_desa ORDER BY urutan ASC");
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { padding-top: 70px; font-family: Arial, sans-serif; }
.navbar-dark .navbar-brand { font-weight: bold; }
.card-stat { transition: transform 0.2s; cursor: pointer; }
.card-stat:hover { transform: scale(1.05); }
.card-stat .bi { font-size: 2.5rem; margin-bottom: 10px; }
.nav-tabs .nav-link { font-weight: bold; }
.tab-pane { padding-top: 15px; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
<div class="container">
<a class="navbar-brand" href="#">Admin Desa</a>
<div class="ms-auto"><a href="../login.php" class="btn btn-outline-light btn-sm">Logout</a></div>
</div>
</nav>

<div class="container py-4">
<h1 class="h4 mb-4">Selamat datang, <?= htmlspecialchars($_SESSION['admin_user']) ?></h1>

<!-- Statistik Konten -->
<div class="row g-3 mb-4">
    <?php foreach($counts as $key => $val): ?>
    <div class="col-md-3 col-sm-6">
        <div class="card card-stat text-white bg-primary text-center p-3">
            <i class="bi <?= $val['icon'] ?>"></i>
            <div class="fs-2 fw-bold"><?= (int)$val['count'] ?></div>
            <div><?= $key ?></div>
            <a class="stretched-link" href="<?= strtolower($key) ?>.php"></a>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Navbar Tabs -->
<ul class="nav nav-tabs mb-4" id="adminTab" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" id="profil-tab" data-bs-toggle="tab" data-bs-target="#profil" type="button" role="tab">Profil Desa</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="footer-tab" data-bs-toggle="tab" data-bs-target="#footer" type="button" role="tab">Kontak & Footer</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="anggota-tab" data-bs-toggle="tab" data-bs-target="#anggota" type="button" role="tab">Anggota Desa</button>
  </li>
</ul>

<div class="tab-content" id="adminTabContent">
  <!-- Tab Profil Desa -->
  <div class="tab-pane fade show active" id="profil" role="tabpanel" aria-labelledby="profil-tab">
    <a href="profil.php" class="btn btn-outline-secondary mb-3">Kelola Profil Desa</a>
  </div>

  <!-- Tab Kontak & Footer -->
  <div class="tab-pane fade" id="footer" role="tabpanel" aria-labelledby="footer-tab">
    <div class="card shadow-sm p-4 mb-4">
      <h5 class="mb-3">Kelola Kontak & Sosial Media Footer</h5>
      <form method="post">
          <input type="hidden" name="update_footer" value="1">
          <div class="mb-3"><label class="form-label">Alamat</label>
          <input type="text" class="form-control" name="alamat" value="<?= htmlspecialchars($kontak['alamat'] ?? '') ?>"></div>

          <div class="mb-3"><label class="form-label">Email</label>
          <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($kontak['email'] ?? '') ?>"></div>

          <div class="mb-3"><label class="form-label">Telepon</label>
          <input type="text" class="form-control" name="telp" value="<?= htmlspecialchars($kontak['telp'] ?? '') ?>"></div>

          <div class="mb-3"><label class="form-label">Facebook</label>
          <input type="text" class="form-control" name="facebook" value="<?= htmlspecialchars($kontak['facebook'] ?? '') ?>"></div>

          <div class="mb-3"><label class="form-label">Instagram</label>
          <input type="text" class="form-control" name="instagram" value="<?= htmlspecialchars($kontak['instagram'] ?? '') ?>"></div>

          <div class="mb-3"><label class="form-label">Whatsapp</label>
          <input type="text" class="form-control" name="whatsapp" value="<?= htmlspecialchars($kontak['whatsapp'] ?? '') ?>"></div>

          <button type="submit" class="btn btn-primary">Simpan Perubahan Footer</button>
      </form>
    </div>
  </div>

  <!-- Tab Anggota Desa -->
  <div class="tab-pane fade" id="anggota" role="tabpanel" aria-labelledby="anggota-tab">
    <div class="card shadow-sm p-4 mb-4">
      <h5 class="mb-3">Kelola Anggota Desa</h5>

      <!-- Form tambah anggota baru -->
      <form method="post" enctype="multipart/form-data" class="mb-4">
          <input type="hidden" name="add_member" value="1">
          <div class="row g-3">
              <div class="col-md-4"><input type="text" class="form-control" name="nama" placeholder="Nama anggota" required></div>
              <div class="col-md-4"><input type="text" class="form-control" name="jabatan" placeholder="Jabatan" required></div>
              <div class="col-md-2"><input type="number" class="form-control" name="urutan" placeholder="Urutan" value="0" required></div>
              <div class="col-md-2"><input type="file" class="form-control" name="foto" accept="image/*"></div>
          </div>
          <button type="submit" class="btn btn-primary mt-2">Tambah Anggota</button>
      </form>

      <!-- Daftar anggota -->
      <table class="table table-bordered table-striped">
          <thead>
              <tr>
                  <th>Foto</th>
                  <th>Nama</th>
                  <th>Jabatan</th>
                  <th>Urutan</th>
                  <th>Aksi</th>
              </tr>
          </thead>
          <tbody>
          <?php if ($members && $members->num_rows > 0): ?>
              <?php while($row = $members->fetch_assoc()): ?>
              <tr>
                  <td><?php if($row['foto']): ?><img src="../uploads/<?= htmlspecialchars($row['foto']); ?>" alt="" style="height:50px;"><?php endif; ?></td>
                  <td><?= htmlspecialchars($row['nama']); ?></td>
                  <td><?= htmlspecialchars($row['jabatan']); ?></td>
                  <td><?= (int)$row['urutan']; ?></td>
                  <td>
                      <!-- Tombol Edit (modal) -->
                      <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editMemberModal<?= $row['id'] ?>">Edit</button>
                      <!-- Tombol Hapus (langsung) -->
                      <form method="post" style="display:inline;" onsubmit="return confirm('Yakin hapus anggota ini?');">
                          <input type="hidden" name="delete_member" value="<?= $row['id'] ?>">
                          <button class="btn btn-sm btn-danger">Hapus</button>
                      </form>
                  </td>
              </tr>

              <!-- Modal Edit Member -->
              <div class="modal fade" id="editMemberModal<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <form method="post" enctype="multipart/form-data">
                      <input type="hidden" name="edit_member" value="<?= $row['id'] ?>">
                      <div class="modal-header">
                        <h5 class="modal-title">Edit Anggota</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <div class="mb-3">
                          <label class="form-label">Nama</label>
                          <input type="text" class="form-control" name="nama" value="<?= htmlspecialchars($row['nama']); ?>" required>
                        </div>
                        <div class="mb-3">
                          <label class="form-label">Jabatan</label>
                          <input type="text" class="form-control" name="jabatan" value="<?= htmlspecialchars($row['jabatan']); ?>" required>
                        </div>
                        <div class="mb-3">
                          <label class="form-label">Urutan</label>
                          <input type="number" class="form-control" name="urutan" value="<?= (int)$row['urutan']; ?>" required>
                        </div>
                        <div class="mb-3">
                          <label class="form-label">Foto</label>
                          <input type="file" class="form-control" name="foto" accept="image/*">
                          <?php if($row['foto']): ?>
                          <img src="../uploads/<?= htmlspecialchars($row['foto']); ?>" alt="" style="height:50px; margin-top:5px;">
                          <?php endif; ?>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>

              <?php endwhile; ?>
          <?php else: ?>
              <tr><td colspan="5" class="text-center">Belum ada anggota.</td></tr>
          <?php endif; ?>
          </tbody>
      </table>
    </div>
  </div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
