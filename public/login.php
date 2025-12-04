<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = "Please fill all fields.";
    } else {
        $user = find_user_by_email($email);

        if ($user && password_verify($password, $user['password'])) {

            if (!empty($user['status']) && $user['status'] === 'disabled') {
                $error = "Account disabled. Please contact the administrator.";
            } else {
                $_SESSION['user'] = [
                    'id'        => $user['id'],
                    'username'  => $user['username'],
                    'full_name' => $user['full_name'],
                    'role'      => $user['role'],
                    'church_id' => $user['church_id'] // 🔥 required for staff & admin routing
                ];

                log_action($_SESSION['user']['id'], 'login', 'User logged in.');

                redirect_by_role($_SESSION['user']['role'] ?? 'user');
            }

        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #111;
            font-family: 'Segoe UI', sans-serif;
            color: #fff;
        }

        .login-container {
            max-width: 420px;
            margin: 80px auto;
        }

        .login-card {
            background: #1a1a1a;
            border: 1px solid #d4af37;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 0 18px rgba(212,175,55,0.35);
        }

        h2 {
            color: #d4af37;
            text-align: center;
            font-weight: 700;
            margin-bottom: 30px;
        }

        .form-control {
            background: #111;
            border: 1px solid #d4af37;
            color: #fff;
        }

        .form-control:focus {
            border-color: #f5d76e;
            box-shadow: 0 0 6px #d4af37;
            background: #111;
            color: #fff;
        }

        .btn-gold {
            background: #d4af37;
            color: #000;
            width: 100%;
            padding: 10px;
            font-weight: 600;
            border-radius: 8px;
            border: none;
        }

        .btn-gold:hover {
            background: #f5d76e;
            color: #000;
        }

        .alert-danger, .alert-success {
            border-radius: 8px;
            border: 1px solid #d4af37;
        }

        .alert-danger {
            background: rgba(255, 0, 0, 0.15);
            color: #ff9999;
        }

        .alert-success {
            background: rgba(212,175,55,0.15);
            color: #f5d76e;
        }

        a {
            color: #d4af37;
        }

        a:hover {
            color: #f5d76e;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-card">

        <h2>Login</h2>

        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success mb-3">
                <?= $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if(isset($error)): ?>
            <div class="alert alert-danger mb-3">
                <?= $error; ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()); ?>">

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button class="btn btn-gold mt-2">Login</button>
        </form>

        <div class="text-center mt-3">
            <a href="forgot_password.php">Forgot Password?</a><br>
            <a href="register.php">Don't have an account? Register here</a>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
