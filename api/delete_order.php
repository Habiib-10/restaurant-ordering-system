
<?php
include '../includes/db_config.php';
header('Content-Type: application/json');

if (isset($_GET['id'])) {
    $id = $conn->real_escape_string($_GET['id']);
    
    // Tirtir dalabka
    $sql = "DELETE FROM orders WHERE id = '$id'";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "ID missing"]);
}
?>