<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../config/mailer.php'; // assumes a send_mail($to,$subject,$body) function

if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    if ($email === '') {
        $error = 'Please enter your email.';
    } else {
        $user = find_user_by_email($email);
        if ($user) {
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', time() + 3600); // 1 hour
            $stmt = $conn->prepare('UPDATE users SET password_reset_token = :t, password_reset_expires_at = :e WHERE id = :id');
            $stmt->execute(['t' => $token, 'e' => $expires, 'id' => $user['id']]);

            $link = sprintf('%s://%s/csrms/public/reset_password.php?token=%s',
                (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http',
                $_SERVER['HTTP_HOST'] ?? 'localhost',
                urlencode($token)
            );
            $subject = 'Password Reset Request';
            $body = "Hello,\n\nWe received a request to reset your password. Click the link below to reset it:\n$link\n\nIf you didn't request this, you can ignore this email.";
            try { send_mail($email, $subject, nl2br(htmlentities($body))); } catch (Throwable $e) { /* ignore */ }
        }
        // Always show success to avoid user enumeration
        $_SESSION['success'] = 'If that email exists, a reset link has been sent.';
        header('Location: forgot_password.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fff; color: #333; font-family: 'Segoe UI', sans-serif; }
        .card { max-width: 450px; margin: 60px auto; padding: 30px; border-radius: 12px; background-color: #fff; border: 2px solid #FFD700; box-shadow: 0 0 15px rgba(255,215,0,0.5); }
        h2 { color: #FFD700; text-align: center; margin-bottom: 25px; font-weight: 700; }
        .form-control { border: 1px solid #FFD700; }
        .form-control:focus { border-color: #e6c200; box-shadow: 0 0 5px #FFD700; }
        .btn-primary { background-color: #FFD700; border-color: #FFD700; color: #fff; font-weight: 600; width: 100%; }
        .btn-primary:hover { background-color: #e6c200; border-color: #e6c200; }
        .alert-success { background-color: #fff4cc; color: #996600; border-color: #FFD700; }
        .alert-danger { background-color: #ffe6b3; color: #b36b00; border-color: #FFD700; }
        a { color: #FFD700; }
        a:hover { color: #e6c200; text-decoration: none; }
    </style>
</head>
<body>
<div class="card">
    <h2>Forgot Password</h2>
    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="post" novalidate>
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token()); ?>">
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" required>
        </div>
        <button type="submit" class="btn btn-primary">Send Reset Link</button>
    </form>
    <p class="mt-3"><a href="login.php">Back to Login</a></p>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
