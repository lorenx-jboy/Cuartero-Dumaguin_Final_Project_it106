<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('superadmin');
require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: manage_churches.php');
    exit;
}

$church_id = intval($_POST['id'] ?? 0);

if ($church_id <= 0) {
    $_SESSION['error'] = "Invalid church ID.";
    header('Location: manage_churches.php');
    exit;
}

// Optional: Check if staff/users are assigned to this church before deleting
$stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM users WHERE church_id = ?");
$stmtCheck->execute([$church_id]);
$count = $stmtCheck->fetchColumn();

if ($count > 0) {
    $_SESSION['error'] = "Cannot delete this church. There are users assigned to it.";
    header('Location: manage_churches.php');
    exit;
}

// Delete church
$stmt = $pdo->prepare("DELETE FROM churches WHERE id = ?");
$stmt->execute([$church_id]);

$_SESSION['success'] = "Church deleted successfully.";
header('Location: manage_churches.php');
exit;
