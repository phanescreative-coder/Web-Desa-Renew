<?php
require_once "../config/database.php";
require_once "../helpers/auth.php";
require_login();

// Ambil data kontak
$kontak = $conn->query("SELECT * FROM kontak_footer LIMIT 1")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $alamat = $_POST['alamat'] ?? '';
    $email = $_POST['email'] ?? '';
    $telp = $_POST['telp'] ?? '';
    $fb = $_POST['facebook'] ?? '';
    $ig = $_POST['instagram'] ?? '';
    $tw = $_POST['twitter'] ?? '';

    if ($kontak) {
        $stmt = $conn->prepare("UPDATE kontak_footer SET alamat=?, email=?, telp=?, facebook=?, instagram=?, whatsapp=? WHERE id=?");
        $stmt->bind_param("ssssssi", $alamat, $email, $telp, $fb, $ig, $tw, $kontak['id']);
    } else {
        $stmt = $conn->prepare("INSERT INTO kontak_footer (alamat,email,telp,facebook,instagram,twitter) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssssss", $alamat, $email, $telp, $fb, $ig, $tw);
    }
    $stmt->execute();
    header("Location: footer.php");
    exit;
}
?>

<form method="post" class="container mt-5">
    <h3>Edit Kontak Footer</h3>
    <div class="mb-3">
        <label>Alamat</label>
        <input type="text" class="form-control" name="alamat" value="<?= htmlspecialchars($kontak['alamat'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($kontak['email'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label>Telepon</label>
        <input type="text" class="form-control" name="telp" value="<?= htmlspecialchars($kontak['telp'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label>Facebook</label>
        <input type="text" class="form-control" name="facebook" value="<?= htmlspecialchars($kontak['facebook'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label>Instagram</label>
        <input type="text" class="form-control" name="instagram" value="<?= htmlspecialchars($kontak['instagram'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label>Twitter</label>
        <input type="text" class="form-control" name="whatsapp" value="<?= htmlspecialchars($kontak['whatsapp'] ?? '') ?>">
    </div>
    <button class="btn btn-primary">Simpan</button>
</form>
