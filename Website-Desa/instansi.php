<?php
require_once "config/database.php";
include "header.php";

$table = 'instansi';

// Ambil semua data
$all = $conn->query("SELECT id, judul, isi, DATE_FORMAT(tanggal,'%d %M %Y') as tgl, tempat, gambar, file FROM $table ORDER BY tanggal DESC");
if (!$all) {
    die("Query $table gagal: " . $conn->error);
}

// Ambil detail jika ada id
$detail = null;
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT id, judul, isi, tanggal, tempat, gambar, file FROM $table WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result_detail = $stmt->get_result();
    if ($result_detail && $result_detail->num_rows > 0) {
        $detail = $result_detail->fetch_assoc();
    }
}
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <?php if ($detail): ?>
                <h2><?= htmlspecialchars($detail['judul']); ?></h2>

                <?php if (!empty($detail['gambar'])): ?>
                    <div class="image-with-text">
                        <img src="uploads/<?= htmlspecialchars($detail['gambar']); ?>" alt="<?= htmlspecialchars($detail['judul']); ?>">
                        <div class="text-overlay"><?= htmlspecialchars($detail['judul']); ?></div>
                    </div>
                <?php endif; ?>

                <p><small><i><?= date('d M Y', strtotime($detail['tanggal'])); ?></i></small></p>
                <p><?= nl2br(htmlspecialchars($detail['isi'])); ?></p>

                <?php if (!empty($detail['tempat']) && strpos($detail['tempat'], ',') !== false): 
                    list($lat, $lng) = explode(',', $detail['tempat']);
                ?>
                <div id="map" style="height:300px; margin-bottom:20px;"></div>
                <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY"></script>
                <script>
                    let map = new google.maps.Map(document.getElementById('map'), {
                        center: { lat: <?= (float)$lat ?>, lng: <?= (float)$lng ?> },
                        zoom: 14
                    });
                    let marker = new google.maps.Marker({
                        position: { lat: <?= (float)$lat ?>, lng: <?= (float)$lng ?> },
                        map: map
                    });
                </script>
                <?php endif; ?>

                <a href="<?= $table ?>.php" class="btn btn-secondary btn-sm">← Kembali ke daftar <?= $table ?></a>
            <?php else: ?>
                <h3>Silakan pilih <?= $table ?> di daftar samping</h3>
            <?php endif; ?>
        </div>

        <div class="col-md-4">
            <h4>Daftar <?= ucfirst($table) ?></h4>
            <ul class="list-group">
                <?php if ($all->num_rows > 0): ?>
                    <?php while ($row = $all->fetch_assoc()): ?>
                        <li class="list-group-item">
                            <a href="<?= $table ?>.php?id=<?= $row['id']; ?>">
                                <strong><?= htmlspecialchars($row['judul']); ?></strong><br>
                                <?php if(!empty($row['tgl'])): ?>
                                    <small><i><?= $row['tgl']; ?><?php if(!empty($row['tempat'])) echo ' - '.htmlspecialchars($row['tempat']); ?></i></small><br>
                                <?php endif; ?>
                                <span class="text-muted"><?= substr(strip_tags($row['isi']), 0, 60); ?>...</span>
                            </a>
                        </li>
                    <?php endwhile; ?>
                <?php else: ?>
                    <li class="list-group-item">Belum ada <?= $table ?>.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<style>
.image-with-text {
    position: relative;
    width: 100%;
    max-width: 600px;
    margin-bottom: 20px;
}
.image-with-text img {
    width: 100%;
    height: auto;
    display: block;
}
.text-overlay {
    position: absolute;
    bottom: 10px;
    left: 50%;
    transform: translateX(-50%);
    background-color: rgba(0, 0, 0, 0.5);
    color: #fff;
    padding: 8px 16px;
    border-radius: 5px;
    font-size: 1.2rem;
    white-space: nowrap;
}
</style>

<?php include 'footer.php'; ?>
