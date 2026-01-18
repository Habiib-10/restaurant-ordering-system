<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Amniga: Hubi haddii uu qofku soo galay
if (!isset($_SESSION['user_id']) && basename($_SERVER['PHP_SELF']) != 'login.php') {
    header("Location: login.php");
    exit();
}

$current_page = basename($_SERVER['PHP_SELF']);
$user_role = $_SESSION['role'] ?? 'Customer';

// Access Control: Customer-ka kaliya orders_live.php ayaa loo oggol yahay
if ($user_role === 'Customer') {
    $customer_allowed = ['orders_live.php', 'logout.php'];
    if (!in_array($current_page, $customer_allowed)) {
        header("Location: orders_live.php");
        exit();
    }
}

// Access Control: Staff looma oggola index.php iyo history.php
if ($user_role === 'Staff') {
    $staff_allowed = ['menu_manage.php', 'orders_live.php', 'logout.php'];
    if (!in_array($current_page, $staff_allowed)) {
        header("Location: orders_live.php?access=denied");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Ordering | <?= $user_role ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --sidebar-bg: #111827;
            --sidebar-hover: #1f2937;
            --accent-color: #ffc107;
            --text-gray: #9ca3af;
            --danger-soft: rgba(239, 68, 68, 0.1);
        }

        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }

        .sidebar {
            width: 260px; height: 100vh; position: fixed; left: 0; top: 0;
            background-color: var(--sidebar-bg); color: white; transition: all 0.3s ease;
            z-index: 1000; display: flex; flex-direction: column;
        }

        .sidebar-brand { padding: 30px 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.05); }

        .nav-menu { padding: 20px 15px; flex-grow: 1; overflow-y: auto; }

        .nav-link {
            color: var(--text-gray); padding: 12px 15px; border-radius: 12px;
            margin-bottom: 5px; display: flex; align-items: center; transition: all 0.2s ease;
            text-decoration: none; font-weight: 500;
        }

        .nav-link i { width: 30px; font-size: 1.1rem; }
        .nav-link:hover { background-color: var(--sidebar-hover); color: var(--accent-color); }
        .nav-link.active { background-color: var(--accent-color); color: #000 !important; box-shadow: 0 4px 12px rgba(255, 193, 7, 0.2); }

        .sidebar-footer { padding: 20px; border-top: 1px solid rgba(255,255,255,0.05); background: rgba(0,0,0,0.2); }

        .btn-logout {
            width: 100%; padding: 12px; border-radius: 12px; background: var(--danger-soft);
            color: #f87171 !important; border: 1px solid rgba(248, 113, 113, 0.2);
            display: flex; align-items: center; justify-content: center; gap: 10px;
            font-weight: 600; text-decoration: none; transition: all 0.3s ease;
        }

        .btn-logout:hover { background: #ef4444; color: white !important; transform: translateY(-2px); }

        .main-content { margin-left: 260px; padding: 20px; }
        .section-label { color: #4b5563; font-size: 0.7rem; text-transform: uppercase; font-weight: 700; letter-spacing: 1.5px; margin: 25px 0 10px 15px; }
    </style>
</head>
<body>

<aside class="sidebar shadow-lg">
    <div class="sidebar-brand">
        <h3 class="text-warning mb-0">
            <i class="fas fa-utensils me-2"></i>Restaurant<span class="text-white">Ordering</span>
        </h3>
        <small class="text-muted small"><?= $user_role ?> Panel</small>
    </div>

    <nav class="nav-menu">
        <?php if ($user_role === 'Admin'): ?>
            <div class="section-label">Main Menu</div>
            <a href="index.php" class="nav-link <?= ($current_page == 'index.php') ? 'active' : ''; ?>">
                <i class="fas fa-chart-pie"></i> Overview
            </a>
        <?php endif; ?>
        
        <div class="section-label">Operations</div>
        
        <?php if ($user_role !== 'Customer'): ?>
            <a href="menu_manage.php" class="nav-link <?= ($current_page == 'menu_manage.php') ? 'active' : ''; ?>">
                <i class="fas fa-list-ul"></i> Manage Menu
            </a>
        <?php endif; ?>
        
        <a href="orders_live.php" class="nav-link <?= ($current_page == 'orders_live.php') ? 'active' : ''; ?>">
            <i class="fas fa-shopping-cart"></i> Live Orders
        </a>

        <?php if ($user_role === 'Admin'): ?>
            <div class="section-label">Reports</div>
            <a href="history.php" class="nav-link <?= ($current_page == 'history.php') ? 'active' : ''; ?>">
                <i class="fas fa-history"></i> Sales History
            </a>
        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <a href="logout.php" class="btn-logout">
            <i class="fas fa-sign-out-alt"></i> 
            <span>Logout System</span>
        </a>
    </div>
</aside>

<main class="main-content">