<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header('Location: login.php');
    exit;
}

require 'db.php';

// Query mengambil laporan barang hilang yang diunggah oleh pengguna
$stmt_lost = $pdo->prepare("SELECT * FROM lost_items WHERE user_id = ?");
$stmt_lost->execute([$_SESSION['user_id']]);
$lost_reports = $stmt_lost->fetchAll();

// Query mengambil laporan barang ditemukan yang diunggah oleh pengguna
$stmt_found = $pdo->prepare("SELECT * FROM found_items WHERE user_id = ?");
$stmt_found->execute([$_SESSION['user_id']]);
$found_reports = $stmt_found->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background: linear-gradient(to bottom right, #f3f4f6, #ffffff);
        }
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
        .card {
            border: none;
            border-radius: 12px;
            background: linear-gradient(to top left, #ffffff, #f8f9fa);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        .card .card-body {
            padding: 1.5rem;
        }
        .btn-custom1 {
            background: linear-gradient(to right,#2575fc, #d156cb );
            color: #fff;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .btn-custom2 {
            background: linear-gradient(to right, #29ac33, #2575fc);
            color: #fff;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            background: linear-gradient(to right, #2575fc, #6a11cb);
        }
        footer {
            background: linear-gradient(45deg, #d156cb, #2575fc, #29ac33);
            color: #d1d5db;
            padding: 1rem 0;
            font-size: 0.875rem;
            text-align: center;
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
                            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="container mt-5 pt-4">
        <h2 class="text-center mb-5">Welcome, <?= htmlspecialchars($_SESSION['username'] ?? 'User'); ?>!</h2>

        <!-- Lost and Found Cards -->
        <div class="row mb-4">
            <div class="col-lg-6 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-search fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Lost Items</h5>
                        <a href="lost_items.php" class="btn btn-custom1 w-100">View All Lost Items</a>
                        <a href="report_lost.php" class="btn btn-outline-primary mt-2 w-100"><i class="fas fa-plus-circle"></i> Report Lost Item</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-box fa-3x text-success mb-3"></i>
                        <h5 class="card-title">Found Items</h5>
                        <a href="found_items.php" class="btn btn-custom2 w-100">View All Found Items</a>
                        <a href="report_found.php" class="btn btn-outline-success mt-2 w-100"><i class="fas fa-plus-circle"></i> Report Found Item</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lost Items Section -->
        <h3 class="mb-3">Your Lost Items</h3>
        <div class="row">
            <?php if ($lost_reports): ?>
                <?php foreach ($lost_reports as $report): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($report['item_name']); ?></h5>
                                <p class="card-text"><?= htmlspecialchars($report['description']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted">No lost items reported yet.</p>
            <?php endif; ?>
        </div>

        <!-- Found Items Section -->
        <h3 class="mt-4 mb-3">Your Found Items</h3>
        <div class="row">
            <?php if ($found_reports): ?>
                <?php foreach ($found_reports as $report): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($report['item_name']); ?></h5>
                                <p class="card-text"><?= htmlspecialchars($report['description']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted">No found items reported yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; <?= date('Y'); ?> Lost & Found System. All Rights Reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
