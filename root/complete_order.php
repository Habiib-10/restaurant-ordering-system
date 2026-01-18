
<?php
include 'includes/db_config.php';

// Hubi in ID-ga dalabka la soo diray
if (isset($_GET['id'])) {
    $order_id = $_GET['id'];

    // Ku beddel status-ka dalabka 'Completed'
    // Tani waxay ka saaraysaa Live Orders, waxayna u raraysaa History
    $update = $conn->query("UPDATE orders SET status = 'Completed' WHERE id = '$order_id'");

    if ($update) {
        // Markii uu guulaysto, dib ugu celi bogga Live Orders
        header("Location: orders_live.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    // Haddii ID la waayo, dib u celi
    header("Location: orders_live.php");
    exit();
}
?>