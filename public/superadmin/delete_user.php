<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('superadmin');
require_once __DIR__ . '/../../config/database.php';

if($_SERVER['REQUEST_METHOD']=='POST') {
    $id = $_POST['id'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
    $stmt->execute([$id]);
    header("Location: manage_accounts.php?deleted=1");
    exit;
}
