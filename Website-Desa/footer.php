<?php
require_once "config/database.php";
$kontak = $conn->query("SELECT * FROM kontak_footer LIMIT 1")->fetch_assoc();
?>

<footer class="bg-primary text-light mt-auto">
    <div class="container py-4">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold">Kampung Fanindi</h5>
                <p>Kami adalah desa yang menjunjung tinggi nilai budaya, gotong royong, dan pembangunan berkelanjutan.</p>
            </div>

            <div class="col-md-4 mb-3">
                <h5 class="fw-bold">Kontak</h5>
                <ul class="list-unstyled">
                    <li><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($kontak['alamat'] ?? '-') ?></li>
                    <li><i class="bi bi-telephone"></i> <?= htmlspecialchars($kontak['telp'] ?? '-') ?></li>
                    <li><i class="bi bi-envelope"></i> <?= htmlspecialchars($kontak['email'] ?? '-') ?></li>
                </ul>
            </div>

            <div class="col-md-4 mb-3">
                <h5 class="fw-bold">Ikuti Kami</h5>
                <a href="<?= htmlspecialchars($kontak['facebook'] ?? '#') ?>" class="text-light me-3"><i class="bi bi-facebook"></i></a>
                <a href="<?= htmlspecialchars($kontak['instagram'] ?? '#') ?>" class="text-light me-3"><i class="bi bi-instagram"></i></a>
                <a href="<?= htmlspecialchars($kontak['whatsapp'] ?? '#') ?>" class="text-light me-3"><i class="bi bi-whatsapp"></i></a>
            </div>
        </div>

        <hr class="bg-light">

        <div class="text-center py-2">
            &copy; <?= date('Y') ?> Kampung Fanindi. All Rights Reserved.
        </div>
    </div>
</footer>
