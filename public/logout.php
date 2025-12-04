<?php
session_start();
require_once '../includes/auth.php';

if (is_logged_in()) {
    log_action($_SESSION['user']['id'], 'logout', 'User logged out');
}

$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
}
session_destroy();

header('Location: /csrms/public/login.php');
exit();
