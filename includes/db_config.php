<?php
session_start();
include 'includes/db_config.php';

// Haddii qofku horay u soo galay, si toos ah Dashboard-ka ugu dir
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    // Halkan waxaa laga qaadanayaa Role-ka uu qofku doortay (Staff ama Customer)
    $role = mysqli_real_escape_string($conn, $_POST['role']); 

    if ($password !== $confirm_password) {
        $error = "Password-yada isma laha!";
    } else {
        $check_user = $conn->query("SELECT * FROM users WHERE username = '$username'");
        if ($check_user->num_rows > 0) {
            $error = "Username-kan horay ayaa loo qaatay!";
        } else {
            // FIIRO GAAR AH: Waxaa lagu talinayaa isticmaalka password_hash($password, PASSWORD_DEFAULT)
            $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
            
            if ($conn->query($sql)) {
                $success = "Account $role waa la sameeyey! Hadda waad gali kartaa.";
            } else {
                $error = "Cillad ayaa dhacday: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Restaurant System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
            padding: 20px 0;
        }
        .register-card {
            width: 450px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            padding: 40px;
        }
        .btn-success {
            background: #28a745;
            border: none;
            padding: 12px;
            border-radius: 10px;
            transition: 0.3s;
        }
        .btn-success:hover {
            background: #218838;
            transform: translateY(-2px);
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #ddd;
        }
        .input-group-text {
            border-radius: 10px 0 0 10px;
        }
    </style>
</head>
<body>

<div class="register-card">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-dark">Create Account</h3>
        <p class="text-muted small">Ku biir nidaamka dalbashada cuntada</p>
    </div>

    <?php if ($error != ""): ?>
        <div class="alert alert-danger py-2 small text-center"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success != ""): ?>
        <div class="alert alert-success py-2 small text-center"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label class="small fw-bold text-secondary">Username</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                <input type="text" name="username" class="form-control border-start-0" placeholder="Username-kaaga" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="small fw-bold text-secondary">Doorkaaga (Role)</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="fas fa-user-tag text-muted"></i></span>
                <select name="role" class="form-select border-start-0" required>
                    <option value="" selected disabled>Dooro doorkaaga...</option>
                    <option value="Customer">Customer (Macaamiil)</option>
                    <option value="Staff">Staff (Shaqaale)</option>
                </select>
            </div>
        </div>
        
        <div class="mb-3">
            <label class="small fw-bold text-secondary">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                <input type="password" name="password" class="form-control border-start-0" placeholder="••••••••" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="small fw-bold text-secondary">Confirm Password</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="fas fa-shield-alt text-muted"></i></span>
                <input type="password" name="confirm_password" class="form-control border-start-0" placeholder="••••••••" required>
            </div>
        </div>

        <button type="submit" class="btn btn-success w-100 fw-bold shadow-sm">CREATE ACCOUNT</button>
    </form>

    <div class="text-center mt-4">
        <p class="small text-muted mb-0">Horay ma u lahayd account? <a href="login.php" class="text-decoration-none fw-bold" style="color: #764ba2;">Login Here</a></p>
    </div>
</div>

</body>
</html>