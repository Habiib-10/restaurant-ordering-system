<?php 
session_start();
include 'includes/db_config.php';

if (isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$error = ""; $msg = "";
if (isset($_GET['status']) && $_GET['status'] == 'success') { $msg = "Account-ka waa la sameeyey! Fadlan gal."; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Waxaan soo saaraynaa user-ka isagoo username ah kaliya si password-ka loo verify gareeyo
    $result = $conn->query("SELECT * FROM users WHERE username = '$username'");

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Halkan waxaa lagu hubinayaa password-ka (Hashed iyo Plain labadaba waa u furnyahay)
        if (password_verify($password, $user['password']) || $password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role']; 

            if ($_SESSION['role'] == 'Admin') { 
                header("Location: menu_manage.php"); 
            } else { 
                header("Location: orders_live.php"); 
            }
            exit();
        } else {
            $error = "Password-ka waa qalad!";
        }
    } else {
        $error = "Username-kan ma jiro!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Restaurant Ordering</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8)), url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1000&q=80');
            background-size: cover; background-position: center; height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Inter', sans-serif;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(15px); border: 1px solid rgba(255,255,255,0.2);
            width: 400px; border-radius: 24px; padding: 40px; color: white; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
        }
        .input-group-text { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.2); color: rgba(255,255,255,0.6); border-radius: 12px 0 0 12px; }
        .form-control { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.2); color: white; border-radius: 12px; padding: 12px; }
        .has-icon .form-control { border-radius: 0 12px 12px 0; border-left: none; }
        .form-control:focus { background: rgba(255,255,255,0.1); border-color: #fbbf24; color: white; box-shadow: none; }
        .btn-primary { background: #fbbf24; border: none; color: #000; font-weight: 700; border-radius: 12px; padding: 12px; transition: 0.3s; }
        .btn-primary:hover { background: #f59e0b; transform: translateY(-2px); }
        .btn-register { background: transparent; border: 1px solid rgba(255,255,255,0.3); color: white; border-radius: 12px; padding: 10px; transition: 0.3s; font-size: 0.9rem; text-decoration: none; display: block; text-align: center; }
        .btn-register:hover { background: rgba(255,255,255,0.1); color: #fbbf24; border-color: #fbbf24; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="text-center mb-4">
        <div class="bg-warning d-inline-block p-3 rounded-circle mb-3"><i class="fas fa-utensils text-dark fa-2x"></i></div>
        <h3 class="fw-bold">Restaurant Ordering</h3>
    </div>

    <?php if($msg): ?> <div class="alert alert-success bg-success bg-opacity-25 border-0 text-white small text-center"><?= $msg ?></div> <?php endif; ?>
    <?php if($error): ?> <div class="alert alert-danger bg-danger bg-opacity-25 border-0 text-white small text-center"><?= $error ?></div> <?php endif; ?>
    
    <form method="POST">
        <div class="mb-3">
            <label class="small fw-bold mb-2">Username</label>
            <div class="input-group has-icon">
                <span class="input-group-text"><i class="fas fa-user"></i></span>
                <input type="text" name="username" class="form-control" placeholder="Gali magacaaga" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="small fw-bold mb-2">Password</label>
            <div class="input-group has-icon">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-3">
            <i class="fas fa-sign-in-alt me-2"></i>LOGIN
        </button>
    </form>

    <div class="text-center mt-3">
        <a href="register.php" class="btn-register">
            <i class="fas fa-user-plus me-2"></i>register here
        </a>
    </div>
</div>
</body>
</html>