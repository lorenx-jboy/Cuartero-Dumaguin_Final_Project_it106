<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

$token = $_GET['token'] ?? '';
$verified = false;
if ($token) {
    $stmt = $conn->prepare('SELECT * FROM users WHERE email_verification_token = :t LIMIT 1');
    $stmt->execute(['t' => $token]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user) {
        $upd = $conn->prepare('UPDATE users SET email_verification_token = NULL, email_verified_at = NOW(), status = COALESCE(status, "active") WHERE id = :id');
        $upd->execute(['id' => $user['id']]);
        $verified = true;
        log_action($user['id'], 'verify_email', 'Email verified');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Email Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fff; color: #333; font-family: 'Segoe UI', sans-serif; }
        .card { max-width: 500px; margin: 80px auto; padding: 30px; border-radius: 12px; background-color: #fff; border: 2px solid #28a745; box-shadow: 0 0 15px rgba(40,167,69,0.25); }
        h2 { color: #28a745; text-align: center; margin-bottom: 25px; font-weight: 700; }
        a { color: #FFD700; }
        a:hover { color: #e6c200; text-decoration: none; }
    </style>
</head>
<body>
<div class="card">
    <h2><?php echo $verified ? 'Email Verified' : 'Invalid Verification'; ?></h2>
    <?php if($verified): ?>
        <p>Your email has been verified. You can now log in.</p>
        <p><a href="login.php">Go to Login</a></p>
    <?php else: ?>
        <p>The verification link is invalid or has already been used.</p>
        <p><a href="/csrms/public/index.php">Back to Home</a></p>
    <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
