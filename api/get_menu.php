
<?php
include '../includes/db_config.php';

$sql = "SELECT * FROM menu ORDER BY id DESC";
$result = $conn->query($sql);

$menu = [];
while($row = $result->fetch_assoc()) {
    $menu[] = $row;
}

header('Content-Type: application/json');
echo json_encode($menu);
?>