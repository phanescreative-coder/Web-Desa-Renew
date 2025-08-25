<?php
include "../config/database.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $urutan = $_POST['urutan'];

    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    $folder = "../uploads/" . $foto;
    move_uploaded_file($tmp, $folder);

    mysqli_query($conn, "INSERT INTO struktur_desa(nama,jabatan,foto,urutan) 
                         VALUES('$nama','$jabatan','$foto','$urutan')");
    header("Location: struktur_desa.php");
}
?>
<h2>Tambah Anggota Struktur</h2>
<form method="post" enctype="multipart/form-data">
  <div class="mb-3">
    <label>Nama</label>
    <input type="text" name="nama" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Jabatan</label>
    <input type="text" name="jabatan" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Foto</label>
    <input type="file" name="foto" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Urutan (angka)</label>
    <input type="number" name="urutan" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-success">Simpan</button>
</form>
