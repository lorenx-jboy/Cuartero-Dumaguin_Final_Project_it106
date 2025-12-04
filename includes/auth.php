<?php
require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---------------- CSRF ----------------
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(400);
            exit('Invalid CSRF token.');
        }
    }
}

// ---------------- Session ----------------
function is_logged_in() {
    return !empty($_SESSION['user']);
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: /csrms/public/login.php');
        exit();
    }
}

// ---------------- Roles ----------------
function require_role($roles) {
    require_login();
    $user = current_user();
    $roles = is_array($roles) ? $roles : [$roles];

    if ($user && strtolower($user['role']) === 'superadmin') return;

    if (!$user || !in_array(strtolower($user['role']), array_map('strtolower', $roles))) {
        redirect_by_role($user['role'] ?? null);
        exit();
    }
}

function redirect_by_role($role) {
    switch(strtolower($role)) {
        case 'admin':
            header('Location: /csrms/public/admin/dashboard.php'); break;
        case 'priest':
            header('Location: /csrms/public/priest/dashboard.php'); break;
        case 'staff':
            header('Location: /csrms/public/staff/dashboard.php'); break;
        case 'superadmin':
            header('Location: /csrms/public/superadmin/dashboard.php'); break;
        default:
            header('Location: /csrms/public/users/dashboard.php'); break;
    }
    exit();
}

// ---------------- DB Helpers ----------------
function find_user_by_email($email) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
    $stmt->execute(['email' => $email]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

function find_user_by_id($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

function set_user_session($user) {
    $_SESSION['user'] = [
        'id'        => (int)$user['id'],
        'username'  => $user['username'] ?? '',
        'email'     => $user['email'] ?? '',
        'full_name' => $user['full_name'] ?? '',
        'role'      => $user['role'] ?? 'users', // default
        'status'    => $user['status'] ?? 'active',
        'church_id' => $user['church_id'] ?? null,
    ];
}

// ---------------- Logging ----------------
function log_action($user_id, $action, $details = null) {
    global $pdo;
    try {
        $stmt = $pdo->prepare('INSERT INTO system_logs (admin_id, action, details, created_at) VALUES (:admin_id, :action, :details, NOW())');
        $stmt->execute([
            'admin_id' => $user_id,
            'action' => $action,
            'details' => $details
        ]);
    } catch(Throwable $e) {}
}
