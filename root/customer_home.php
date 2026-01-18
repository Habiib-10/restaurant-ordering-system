<?php
session_start();
include 'includes/db_config.php';

// AMNIGA: Hubi inuu yahay Customer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Customer') {
    if (isset($_SESSION['role']) && $_SESSION['role'] == 'Staff') {
        header("Location: index.php");
    } else {
        header("Location: login.php");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Home | Restaurant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f3f4f6; font-family: 'Inter', sans-serif; }
        .welcome-card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .btn-custom { border-radius: 12px; padding: 15px; font-weight: 600; transition: all 0.2s; }
        .btn-custom:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center text-center">
        <div class="col-md-8">
            <div class="card welcome-card p-5 bg-white">
                <i class="fas fa-utensils text-warning fa-4x mb-4"></i>
                <h1 class="fw-bold text-dark">Welcome, <?php echo $_SESSION['username']; ?>!</h1>
                <p class="text-muted mb-5">Ku soo dhawaaw qaybta macaamiisha. Dooro waxa aad rabto maanta.</p>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <a href="menu_view.php" class="btn btn-warning w-100 btn-custom">
                            <i class="fas fa-book-open me-2"></i> Eeg Menu-ga
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="my_orders.php" class="btn btn-dark w-100 btn-custom">
                            <i class="fas fa-shopping-bag me-2"></i> Dalabaadkayga
                        </a>
                    </div>
                </div>
                
                <hr class="my-5">
                <a href="logout.php" class="text-danger fw-bold text-decoration-none">
                    <i class="fas fa-sign-out-alt"></i> Logout System
                </a>
            </div>
        </div>
    </div>
</div>
</body>
</html>