
<?php
session_start();
include '../includes/db_config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    // Baar isticmaalaha
    $sql = "SELECT * FROM users WHERE username = '$user' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
    
        if ($pass == $row['password']) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            echo json_encode(["status" => "success", "role" => $row['role']]);
        } else {
            echo json_encode(["status" => "error", "message" => "Password-ku waa khalad!"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Username-ka lama helin!"]);
    }
}
?>