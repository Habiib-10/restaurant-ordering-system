<?php
include '../includes/db_config.php';
header('Content-Type: application/json');

// 1. Total Revenue (Lacagta dalabyada dhammaaday)
$rev_query = $conn->query("SELECT SUM(total_price) as total FROM orders WHERE status='Completed'");
$rev_data = $rev_query->fetch_assoc();

// 2. Sales Count (Tirada dalabyada dhammaaday)
$count_query = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status='Completed'");
$count_data = $count_query->fetch_assoc();

// 3. Active Menu (Tirada raashinka diyaar ka ah menu-ga)
$menu_query = $conn->query("SELECT COUNT(*) as total FROM menu WHERE status='Available'");
$menu_data = $menu_query->fetch_assoc();

echo json_encode([
    "total_revenue" => $rev_data['total'] ?? 0,
    "total_orders" => $count_data['total'] ?? 0,
    "active_menu" => $menu_data['total'] ?? 0
]);
?>