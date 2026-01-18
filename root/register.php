<?php 
session_start();
include 'includes/db_config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    $allowed_roles = ['Staff', 'Customer'];

    if (!in_array($role, $allowed_roles)) {
        $error = "Fadlan dooro door (Role) sax ah!";
    } elseif ($password !== $confirm_password) {
        $error = "Password-yada isma laha!";
    } else {
        $check_user = $conn->query("SELECT * FROM users WHERE username = '$username'");
        if ($check_user->num_rows > 0) {
            $error = "Username-kan horay ayaa loo qaatay!";
        } else {
            $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
            if ($conn->query($sql)) {
                header("Location: login.php?status=success");
                exit();
            } else {
                $error = "Cillad: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Restaurant Ordering</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8)), url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1000&q=80');
            background-size: cover; background-position: center; height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Inter', sans-serif;
            margin: 0;
        }
        .register-card {
            background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(15px); border: 1px solid rgba(255,255,255,0.2);
            width: 450px; border-radius: 24px; padding: 35px; color: white; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
        }
        .input-group-text {
            background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.2); color: rgba(255,255,255,0.6); border-radius: 12px 0 0 12px;
        }
        .form-control, .form-select {
            background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.2); color: white; border-radius: 12px; padding: 10px;
        }
        .has-icon .form-control, .has-icon .form-select { border-radius: 0 12px 12px 0; border-left: none; }
        .form-control:focus, .form-select:focus { background: rgba(255,255,255,0.1); border-color: #fbbf24; color: white; box-shadow: none; }
        .input-group:focus-within .input-group-text { border-color: #fbbf24; color: #fbbf24; }
        
        .form-select option { background: #1e293b; color: white; }

        .btn-primary { background: #fbbf24; border: none; color: #000; font-weight: 700; border-radius: 12px; padding: 12px; transition: 0.3s; }
        .btn-primary:hover { background: #f59e0b; transform: translateY(-2px); }
        
        .btn-back-login { background: transparent; border: 1px solid rgba(255,255,255,0.3); color: white; border-radius: 12px; padding: 8px; transition: 0.3s; font-size: 0.85rem; text-decoration: none; display: block; text-align: center; }
        .btn-back-login:hover { background: rgba(255,255,255,0.1); color: #fbbf24; border-color: #fbbf24; }
    </style>
</head>
<body>

<div class="register-card">
    <div class="text-center mb-4">
        <div class="bg-warning d-inline-block p-3 rounded-circle mb-3"><i class="fas fa-user-plus text-dark fa-2x"></i></div>
        <h3 class="fw-bold">Create Account</h3>
    </div>

    <?php if($error): ?> 
        <div class="alert alert-danger bg-danger bg-opacity-25 border-0 text-white small text-center py-2"><?= $error ?></div> 
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="small fw-bold mb-1">Username</label>
            <div class="input-group has-icon">
                <span class="input-group-text"><i class="fas fa-user"></i></span>
                <input type="text" name="username" class="form-control" placeholder="Dooro username" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="small fw-bold mb-1"> Your Role</label>
            <div class="input-group has-icon">
                <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                <select name="role" class="form-select" required>
                    <option value="Customer">Customer</option>
                    <option value="Staff">Staff</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="small fw-bold mb-1">Password</label>
            <div class="input-group has-icon">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="small fw-bold mb-1">Confirm Password</label>
            <div class="input-group has-icon">
                <span class="input-group-text"><i class="fas fa-shield-alt"></i></span>
                <input type="password" name="confirm_password" class="form-control" placeholder="••••••••" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-3">
            <i class="fas fa-check-circle me-2"></i>CREATE ACCOUNT
        </button>
    </form>

    <div class="text-center mt-2">
        <a href="login.php" class="btn-back-login">
            <i class="fas fa-arrow-left me-2"></i>Back to Login
        </a>
    </div>
</div>

</body>
</html>