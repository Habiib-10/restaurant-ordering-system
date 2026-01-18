
<?php
session_start();
// Halkan waxaad dhigi kartaa hubinta Login-ka hadhow
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Ordering | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<aside class="sidebar">
    <div class="p-4 text-center">
        <h3 style="color: #ffc107;"><i class="fas fa-utensils me-2"></i>Admin</h3>
    </div>
    <nav class="mt-2">
        <a href="index.php" class="nav-link"><i class="fas fa-chart-line me-2"></i> Overview</a>
        <a href="menu_manage.php" class="nav-link"><i class="fas fa-list me-2"></i> Manage Menu</a>
        <a href="orders_live.php" class="nav-link"><i class="fas fa-shopping-cart me-2"></i> Live Orders</a>
        <a href="history.php" class="nav-link"><i class="fas fa-history me-2"></i> Sales History</a>
        <hr class="mx-3 opacity-25" style="color:white">
        <a href="api/logout.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </nav>
</aside>

<main class="main-content">