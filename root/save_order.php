
<?php
include '../includes/db_config.php';

// Hubi in xogtu tahay JSON
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Soo qaado xogta laga soo diray main.js
    $customer = mysqli_real_escape_string($conn, $_POST['customer']);
    $item     = mysqli_real_escape_string($conn, $_POST['item_name']);
    $total    = mysqli_real_escape_string($conn, $_POST['total']);

    // Hubi in xogtu aysan madhnayn
    if (!empty($customer) && !empty($item)) {
        $sql = "INSERT INTO orders (customer_name, item_name, total_price, status) 
                VALUES ('$customer', '$item', '$total', 'Pending')";
        
        if ($conn->query($sql)) {
            echo json_encode(["status" => "success", "message" => "Dalabka waa la gudbiyey"]);
        } else {
            echo json_encode(["status" => "error", "message" => $conn->error]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Fadlan buuxi meelaha banaan"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid Request"]);
}
?>