<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require '../db.php';
$username = $_SESSION['name'];

// Hitung total barang hilang
$stmtLost = $pdo->query("SELECT COUNT(*) AS total FROM lost_items");
$lostCount = $stmtLost->fetch(PDO::FETCH_ASSOC)['total'];

// Hitung total barang ditemukan
$stmtFound = $pdo->query("SELECT COUNT(*) AS total FROM found_items");
$foundCount = $stmtFound->fetch(PDO::FETCH_ASSOC)['total'];

// Hitung total pengguna
$stmtUsers = $pdo->query("SELECT COUNT(*) AS total FROM users");
$userCount = $stmtUsers->fetch(PDO::FETCH_ASSOC)['total'];

$lost_data = $pdo->query("SELECT item_name, COUNT(*) as total FROM lost_items GROUP BY item_name")->fetchAll();
$found_data = $pdo->query("SELECT item_name, COUNT(*) as total FROM found_items GROUP BY item_name")->fetchAll();
$users_data = $pdo->query("SELECT * FROM users")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .navbar {
            background: linear-gradient(45deg, #d156cb, #2575fc, #29ac33);
            padding: 0.75rem 1rem;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.75rem;
            color: #fff;
        }
        .navbar-nav .nav-link {
            color: #fff;
            font-size: 1rem;
        }
        .navbar-nav .nav-link:hover {
            color: #f0f0f0;
        }
        .card:hover {
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }

        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333; 
            border-color: #bd2130;
        }

        footer {
            background: linear-gradient(45deg, #d156cb, #2575fc, #29ac33);
            color: #d1d5db;
            padding: 1rem 0;
            font-size: 0.875rem;
            text-align: center;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-map-marker-alt"></i> Lost & Found</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?= htmlspecialchars($_SESSION['name'] ?? ''); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-5">
        <div class="row">

            <!-- Card Barang Hilang -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title text-danger"><?= $lostCount; ?> Barang</h5>
                        <p class="card-text">Total Barang Hilang</p>
                        <a href="lost.php" class="btn btn-danger w-100">Kelola Barang Hilang</a>
                    </div>
                </div>
            </div>

            <!-- Card Barang Ditemukan -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title text-success"><?= $foundCount; ?> Barang</h5>
                        <p class="card-text">Total Barang Ditemukan</p>
                        <a href="found.php" class="btn btn-success w-100">Kelola Barang Ditemukan</a>
                    </div>
                </div>
            </div>

            <!-- Card Pengguna -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title text-info"><?= $userCount; ?> Pengguna</h5>
                        <p class="card-text">Total Pengguna</p>
                        <a href="user.php" class="btn btn-info w-100">Kelola Pengguna</a>
                    </div>
                </div>
            </div>
            <!-- Grafik -->
            <div class="container mt-2">
                <div class="row mt-3">
                <!-- Grafik Barang Hilang -->
                    <div class="col-lg-6 col-md-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title text-center">Grafik Barang Hilang</h5>
                                <canvas id="lostChart" width="400" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                    <!-- Grafik Barang Ditemukan -->
                    <div class="col-lg-6 col-md-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title text-center">Grafik Barang Ditemukan</h5>
                                <canvas id="foundChart" width="400" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Grafik Barang Hilang
        const lostChartData = <?= json_encode($lost_data); ?>;
        const lostLabels = lostChartData.map(data => data.item_name);
        const lostCounts = lostChartData.map(data => data.total);

        const ctxLost = document.getElementById('lostChart').getContext('2d');
        new Chart(ctxLost, {
            type: 'bar',
            data: {
                labels: lostLabels,
                datasets: [{
                    label: 'Barang Hilang',
                    data: lostCounts,
                    backgroundColor: 'rgba(255, 99, 132, 0.5)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            }
        });

        // Grafik Barang Ditemukan
        const foundChartData = <?= json_encode($found_data); ?>;
        const foundLabels = foundChartData.map(data => data.item_name);
        const foundCounts = foundChartData.map(data => data.total);

        const ctxFound = document.getElementById('foundChart').getContext('2d');
        new Chart(ctxFound, {
            type: 'bar',
            data: {
                labels: foundLabels,
                datasets: [{
                    label: 'Barang Ditemukan',
                    data: foundCounts,
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            }
        });
        </script>

        <footer>
            <p>&copy; <?= date('Y'); ?> Sistem Lost & Found. Semua Hak Cipta Dilindungi.</p>
        </footer>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
