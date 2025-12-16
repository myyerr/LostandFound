<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require 'db.php';

// query pencarian
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// mengambil data barang ditemukan berdasarkan filter pencarian
if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM found_items WHERE item_name LIKE :search OR description LIKE :search OR location LIKE :search ORDER BY found_date DESC");
    $stmt->execute(['search' => "%$search%"]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM found_items ORDER BY found_date DESC");
    $stmt->execute();
}
$found_items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Ditemukan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #2575fc, #29ac33);
            font-family: Arial, sans-serif;
        }

        h2 {
            font-weight: bold;
            color: white;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        .search {
            background: linear-gradient(to right, #ff7e5f, #feb47b); 
            color: white; 
            border: none; 
            font-weight: bold;
            padding: 10px 20px;
            transition: transform 0.2s ease-in-out, background-color 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); 
        }

        .search:hover {
            background: linear-gradient(to right, #feb47b, #ff7e5f); 
            transform: scale(1.05);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2); 
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }

        .img-placeholder {
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            object-fit: cover;
            height: 200px;
        }

        .badge {
            font-size: 0.9rem;
            padding: 5px 10px;
        }

        .search-bar {
            max-width: 600px;
            margin: 20px auto;
        }

        .search-bar .form-control {
            border-radius: 25px 0 0 25px;
        }

        .search-bar .btn {
            border-radius: 0 25px 25px 0;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Barang Ditemukan</h2>
        <!-- Modal Detail -->
        <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="detailModalLabel">Detail Barang</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <img id="modalImage" src="" alt="Gambar Barang" class="img-fluid mb-3">
                        <h5 id="modalTitle"></h5>
                        <p id="modalDescription"></p>
                        <p class="text-muted">
                            <strong>Ditemukan di:</strong> <span id="modalLocation"></span><br>
                            <strong>Tanggal Ditemukan:</strong> <span id="modalLostDate"></span><br>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Pencarian -->
        <form method="GET" class="d-flex search-bar">
            <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama, deskripsi, atau lokasi" value="<?= htmlspecialchars($search); ?>">
            <button type="submit" class="search btn">
                <i class="bi bi-search"></i> Cari
            </button>
        </form>

        <div class="row g-4">
            <?php if (count($found_items) > 0): ?>
                <?php foreach ($found_items as $item): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card" data-bs-toggle="modal" data-bs-target="#detailModal" 
                            onclick="showItemDetails('<?= htmlspecialchars($item['photo_url']); ?>', '<?= htmlspecialchars($item['item_name']); ?>', '<?= htmlspecialchars($item['description']); ?>', '<?= htmlspecialchars($item['location']); ?>', '<?= htmlspecialchars($item['found_date']); ?>', '<?= ucfirst($item['status']); ?>')">
                            <div class="image-placeholder">
                                <?php if (!$item['photo_url']): ?>
                                    <div class="placeholder-text">Tidak Ada Gambar</div>
                                <?php else: ?>
                                    <img src="<?= $item['photo_url']; ?>" class="card-img-top img-placeholder" alt="Foto Barang">
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($item['item_name']); ?></h5>
                                <p class="card-text"><?= htmlspecialchars($item['description']); ?></p>
                                <p class="text-muted">
                                    <strong>Ditemukan di:</strong> <?= htmlspecialchars($item['location']); ?><br>
                                    <strong>Tanggal Ditemukan:</strong> <?= htmlspecialchars($item['found_date']); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            
                <div class="mb-3">
                    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                </div>
            <?php else: ?>
                <p class="text-center text-muted">Tidak ada barang ditemukan.</p>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function showItemDetails(imageUrl, title, description, location, lostDate, status) {
        document.getElementById('modalImage').src = imageUrl || 'placeholder.jpg'; // Gunakan placeholder jika tidak ada gambar
        document.getElementById('modalTitle').textContent = title;
        document.getElementById('modalDescription').textContent = description;
        document.getElementById('modalLocation').textContent = location;
        document.getElementById('modalLostDate').textContent = lostDate;
    }
    </script>
</body>
</html>
