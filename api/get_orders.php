
<?php
include '../includes/db_config.php';

$type = $_GET['type'] ?? 'Pending';
$sql = "SELECT * FROM orders WHERE status='$type' ORDER BY id DESC";
$result = $conn->query($sql);

$orders = [];
while($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

echo json_encode($orders);
?>