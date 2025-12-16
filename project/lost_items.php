<?php
session_start();
// Periksa apakah sesi user_id ada. Jika tidak, arahkan ke halaman login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require 'db.php';

$user_id = $_SESSION['user_id']; // Ambil user_id dari sesi

// Query pencarian
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Ambil data barang hilang dengan filter pencarian (jika ada)
if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM lost_items WHERE item_name LIKE :search OR description LIKE :search OR location LIKE :search ORDER BY lost_date DESC");
    $stmt->execute(['search' => "%$search%"]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM lost_items ORDER BY lost_date DESC");
    $stmt->execute();
}

$lost_items = $stmt->fetchAll();

// Proses penghapusan item
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id']; // Pastikan ID adalah integer
    // Periksa apakah user yang login adalah pemilik item
    $stmt = $pdo->prepare("SELECT user_id FROM lost_items WHERE lost_id = :lost_id");
    $stmt->execute(['lost_id' => $delete_id]);
    $item = $stmt->fetch();

    if ($item && $item['user_id'] == $user_id) {
        // Hapus item jika pemiliknya adalah user yang login
        $stmt = $pdo->prepare("DELETE FROM lost_items WHERE lost_id = :lost_id");
        $stmt->execute(['lost_id' => $delete_id]);
        header('Location: lost_items.php'); // Redirect setelah penghapusan
        exit;
    } else {
        echo "Anda tidak memiliki hak untuk menghapus barang ini.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Hilang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Tambahkan gaya CSS Anda di sini */
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Barang Hilang</h2>

        <!-- Form pencarian -->
        <form method="GET" class="d-flex search-bar mb-4">
            <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama, deskripsi, atau lokasi" value="<?= htmlspecialchars($search); ?>">
            <button type="submit" class="btn btn-primary ms-2">Cari</button>
        </form>

        <div class="row g-4">
            <!-- Periksa apakah ada barang hilang -->
            <?php if (count($lost_items) > 0): ?>
                <!-- Tampilkan data barang hilang -->
                <?php foreach ($lost_items as $item): ?>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="image-placeholder">
                                <?php if (!$item['photo_url']): ?>
                                    <div class="placeholder-text text-center text-muted">Tidak Ada Gambar</div>
                                <?php else: ?>
                                    <img src="<?= htmlspecialchars($item['photo_url']); ?>" class="card-img-top" alt="Gambar Barang">
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($item['item_name']); ?></h5>
                                <p class="card-text"><?= htmlspecialchars($item['description']); ?></p>
                                <p class="text-muted">
                                    <strong>Terakhir Dilihat:</strong> <?= htmlspecialchars($item['location']); ?><br>
                                    <strong>Tanggal Hilang:</strong> <?= htmlspecialchars($item['lost_date']); ?>
                                </p>

                                <!-- Tombol Hapus (hanya untuk pemilik) -->
                                <?php if ($item['user_id'] == $user_id): ?>
                                    <a href="?delete_id=<?= $item['lost_id']; ?>" class="btn btn-danger">Hapus</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="mt-3">
                    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                </div>
            <?php else: ?>
                <p class="text-center text-muted">Tidak ada barang hilang yang ditemukan.</p>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
