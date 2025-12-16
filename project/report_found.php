<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_name = $_POST['item_name'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $found_date = $_POST['found_date'];

    // Proses unggah file
    $photo_url = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $upload_dir = 'images/';
        $photo_url = $upload_dir . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], $photo_url);
    }

    $stmt = $pdo->prepare("INSERT INTO found_items (user_id, item_name, description, location, found_date, photo_url) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $item_name, $description, $location, $found_date, $photo_url]);
    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Barang Ditemukan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #2575fc, #29ac33);
            font-family: Arial, sans-serif;
        }
        .card {
            max-width: 600px;
            margin: 50px auto;
            border: none;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 20px;
        }
        .card-header {
            background: white;
            font-size: 1.5rem;
            font-weight: bold;
            text-align: center;
            padding: 15px;
        }
        .btn-custom {
            background: linear-gradient(to right, #ff7e5f, #feb47b);
            color: #fff;
            font-weight: bold;
            border: none;
            padding: 10px;
            transition: background-color 0.3s ease;
            border-radius: 25px;
        }
        .btn-custom:hover {
            background: linear-gradient(to right, #feb47b, #ff7e5f); 
            transform: scale(1.02); 
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2); 
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">Laporan Barang Ditemukan</div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="item_name" class="form-label">Nama Barang</label>
                        <input type="text" name="item_name" class="form-control" placeholder="Contoh: Dompet, Handphone" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Berikan deskripsi rinci tentang barang yang ditemukan" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="location" class="form-label">Lokasi Ditemukan</label>
                        <input type="text" name="location" class="form-control" placeholder="Contoh: Taman, Kantor" required>
                    </div>
                    <div class="mb-3">
                        <label for="found_date" class="form-label">Tanggal Ditemukan</label>
                        <input type="datetime-local" name="found_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="photo" class="form-label">Foto (Opsional)</label>
                        <input type="file" name="photo" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-custom w-100">Kirim Laporan</button>
                </form><br>
            <div class="mb-3">
                <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
            </div>
            </div>
        </div>
    </div>
</body>
</html>
