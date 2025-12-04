<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('superadmin');
require_once __DIR__ . '/../../config/database.php';

if($_SERVER['REQUEST_METHOD']=='POST') {
    $id = $_POST['id'];
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("UPDATE users SET full_name=?, email=?, role=?, status=? WHERE id=?");
    $stmt->execute([$full_name, $email, $role, $status, $id]);
    header("Location: manage_accounts.php?success=1");
    exit;
}
