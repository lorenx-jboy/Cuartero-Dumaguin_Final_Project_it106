<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

$token = $_GET['token'] ?? '';
$valid = false;
if ($token) {
    $stmt = $conn->prepare('SELECT * FROM users WHERE password_reset_token = :t LIMIT 1');
    $stmt->execute(['t' => $token]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && (!empty($user['password_reset_expires_at']) && strtotime($user['password_reset_expires_at']) > time())) {
        $valid = true;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $token = $_POST['token'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    if ($password === '' || $confirm === '') {
        $error = 'Please fill all fields.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $stmt = $conn->prepare('SELECT * FROM users WHERE password_reset_token = :t LIMIT 1');
        $stmt->execute(['t' => $token]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && (!empty($user['password_reset_expires_at']) && strtotime($user['password_reset_expires_at']) > time())) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $upd = $conn->prepare('UPDATE users SET password = :p, password_reset_token = NULL, password_reset_expires_at = NULL WHERE id = :id');
            $upd->execute(['p' => $hash, 'id' => $user['id']]);
            $_SESSION['success'] = 'Password has been reset. Please login.';
            header('Location: login.php');
            exit();
        } else {
            $error = 'Invalid or expired token.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fff; color: #333; font-family: 'Segoe UI', sans-serif; }
        .card { max-width: 450px; margin: 60px auto; padding: 30px; border-radius: 12px; background-color: #fff; border: 2px solid #FFD700; box-shadow: 0 0 15px rgba(255,215,0,0.5); }
        h2 { color: #FFD700; text-align: center; margin-bottom: 25px; font-weight: 700; }
        .form-control { border: 1px solid #FFD700; }
        .form-control:focus { border-color: #e6c200; box-shadow: 0 0 5px #FFD700; }
        .btn-primary { background-color: #FFD700; border-color: #FFD700; color: #fff; font-weight: 600; width: 100%; }
        .btn-primary:hover { background-color: #e6c200; border-color: #e6c200; }
        .alert-danger { background-color: #ffe6b3; color: #b36b00; border-color: #FFD700; }
    </style>
</head>
<body>
<div class="card">
    <h2>Reset Password</h2>
    <?php if(!$valid && $_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
        <div class="alert alert-danger">Invalid or expired token.</div>
    <?php endif; ?>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if($valid || $_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <form method="post" novalidate>
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token()); ?>">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
        <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" class="form-control" name="password" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" class="form-control" name="confirm_password" required>
        </div>
        <button type="submit" class="btn btn-primary">Reset Password</button>
    </form>
    <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
