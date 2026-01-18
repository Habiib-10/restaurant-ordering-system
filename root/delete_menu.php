
<?php
include 'includes/db_config.php';

// Hubi in ID-ga cuntada la soo diray
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Tirtir cuntada ku jirta Menu-ga
    $delete = $conn->query("DELETE FROM menu WHERE id = '$id'");

    if ($delete) {
        // Markii la tirtiro, dib ugu celi bogga Menu Manage
        header("Location: menu_manage.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    // Haddii ID la waayo, iska celi
    header("Location: menu_manage.php");
    exit();
}
?>