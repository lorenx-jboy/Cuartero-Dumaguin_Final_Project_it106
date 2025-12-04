<?php
require_once __DIR__ . '/../../../includes/auth.php';
require_role('staff');
require_once __DIR__ . '/../../../config/database.php';

if (!isset($_GET['id'])) {
    header("Location: incoming_requests.php?error=invalid");
    exit;
}

$id = $_GET['id'];

// Update status to approved
$stmt = $pdo->prepare("
    UPDATE sacrament_requests 
    SET status = 'approved'
    WHERE id = :id
");
$stmt->execute([':id' => $id]);

header("Location: incoming_requests.php?success=approved");
exit;
