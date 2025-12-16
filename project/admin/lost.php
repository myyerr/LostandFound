<?php
// Memulai sesi untuk memeriksa apakah pengguna telah login
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php'); // Jika pengguna belum login, arahkan ke halaman login
    exit;
}

// Menyertakan file konfigurasi database
require '../db.php';

// Menangani permintaan pencarian (tidak digunakan jika ingin dihapus)
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Menangani permintaan penghapusan data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id']) && isset($_POST['item_type'])) {
    $item_id = filter_var($_POST['item_id'], FILTER_SANITIZE_NUMBER_INT); // Memastikan ID hanya berupa angka
    $item_type = $_POST['item_type']; // Jenis barang: 'lost' (hilang) atau 'found' (ditemukan)

    // Tentukan tabel berdasarkan tipe barang
    if ($item_type === 'lost') {
        $table_name = 'lost_items'; // Tabel barang hilang
        $id_column = 'lost_id';
    } elseif ($item_type === 'found') {
        $table_name = 'found_items'; // Tabel barang ditemukan
        $id_column = 'found_id';
    } else {
        die('Tipe item tidak valid.'); // Jika tipe barang tidak valid, hentikan proses
    }

    // Validasi ulang ID barang
    if (!ctype_digit($item_id) || $item_id <= 0) {
        die('Terjadi kesalahan: ID barang tidak valid.'); // Hentikan jika ID tidak valid
    }

    try {
        // Menghapus barang dari tabel yang sesuai
        $stmt = $pdo->prepare("DELETE FROM `$table_name` WHERE `$id_column` = :item_id");
        if (!$stmt->execute(['item_id' => $item_id])) {
            throw new Exception('Gagal menghapus barang.'); // Jika gagal, lempar pesan error
        }
        header("Location: {$_SERVER['PHP_SELF']}?search=" . urlencode($search)); // Arahkan ulang ke halaman saat ini
        exit;
    } catch (Exception $e) {
        die('Terjadi kesalahan: ' . $e->getMessage()); // Tampilkan pesan error jika terjadi masalah
    }
}

// Mengambil data barang hilang dari database
$stmt = $pdo->prepare("SELECT * FROM lost_items ORDER BY lost_date DESC");
$stmt->execute();
$lost_items = $stmt->fetchAll(); // Simpan data barang hilang dalam variabel

// Mengambil nama barang dan jumlahnya untuk grafik
$stmt = $pdo->prepare("SELECT item_name, COUNT(*) as count FROM lost_items GROUP BY item_name");
$stmt->execute();
$chart_data = $stmt->fetchAll();

// Memproses data untuk grafik
$item_names = [];
$item_counts = [];
foreach ($chart_data as $data) {
    $item_names[] = $data['item_name'];
    $item_counts[] = $data['count'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Hilang</title>
    <!-- Memuat pustaka Bootstrap untuk styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Memuat pustaka Chart.js untuk membuat grafik -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Gaya untuk elemen kartu */
        .card {
            max-width: 18rem; 
            margin: auto; 
        }

        .card img {
            height: 150px;
            object-fit: cover; 
        }

        .card-body {
            font-size: 0.9rem; 
        }

        .card-footer {
            font-size: 0.8rem; 
        }

        .col-md-4 {
            padding: 0.5rem; 
        }

        .container {
            max-width: 1200px; 
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Barang Hilang</h2>

        <!-- Tombol kembali ke halaman admin -->
        <div class="mb-3">
            <a href="admin.php" class="btn btn-secondary">Kembali</a>
        </div>

        <!-- Grafik batang -->
        <canvas id="myChart" width="200" height="80"></canvas>

        <!-- Menampilkan daftar barang hilang -->
        <div class="row mt-4">
            <?php if (count($lost_items) > 0): ?>
                <?php foreach ($lost_items as $item): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <!-- Gambar barang -->
                            <img src="../<?= htmlspecialchars($item['photo_url'] ?? 'placeholder.jpg'); ?>" class="card-img-top img-placeholder" alt="Foto Barang">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($item['item_name']); ?></h5>
                                <p class="card-text"><?= htmlspecialchars($item['description']); ?></p>
                                <p class="text-muted">
                                    <strong>Lokasi:</strong> <?= htmlspecialchars($item['location']); ?><br>
                                    <strong>Tanggal Hilang:</strong> <?= htmlspecialchars($item['lost_date']); ?>
                                </p>
                            </div>
                            <div class="card-footer text-end">
                                <!-- Form untuk menghapus barang -->
                                <form method="POST" action="" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');">
                                    <input type="hidden" name="item_id" value="<?= htmlspecialchars($item['lost_id']); ?>">
                                    <input type="hidden" name="item_type" value="lost">
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center text-muted">Tidak ada barang ditemukan.</p>
            <?php endif; ?>
        </div>
    </div>

    <script>
    // Mengambil data PHP ke JavaScript
    const itemNames = <?= json_encode($item_names); ?>;
    const itemCounts = <?= json_encode($item_counts); ?>;

    // Membuat grafik batang menggunakan Chart.js
    const ctx = document.getElementById('myChart').getContext('2d');
    const myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: itemNames,
            datasets: [{
                label: 'Jumlah Barang',
                data: itemCounts,
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'orange',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
    </script>

    <!-- Memuat pustaka Bootstrap untuk interaksi -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
