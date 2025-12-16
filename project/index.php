<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lost & Found System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Welcome to Lost & Found System</h1>
        <div class="d-flex justify-content-center mt-4">
            <a href="login.php" class="btn btn-primary mx-2">Login</a>
            <a href="register.php" class="btn btn-secondary mx-2">Register</a>
        </div>
    </div>
</body>
</html>
