
<?php
include '../includes/db_config.php';

// Hubi in xogtu tahay JSON
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ka ilaali system-ka jabsiga (Security)
    $id     = mysqli_real_escape_string($conn, $_POST['id']);
    $name   = mysqli_real_escape_string($conn, $_POST['name']);
    $price  = mysqli_real_escape_string($conn, $_POST['price']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    if (empty($id)) {
        // 1. ADD NEW: Haddii ID ay madhan tahay
        $sql = "INSERT INTO menu (name, price, status) VALUES ('$name', '$price', '$status')";
    } else {
        // 2. UPDATE: Haddii ID ay hore u jirtay
        $sql = "UPDATE menu SET name='$name', price='$price', status='$status' WHERE id='$id'";
    }

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Xogta menu-ga waa la keydiyey"]);
    } else {
        echo json_encode(["status" => "error", "error" => $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid Request"]);
}
?>