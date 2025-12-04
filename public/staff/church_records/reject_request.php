<?php
require_once __DIR__ . '/../../../includes/auth.php';
require_role('staff');
require_once __DIR__ . '/../../../config/database.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: incoming_requests.php?error=invalid");
    exit;
}

$id = $_POST['id'];
$reject_message = trim($_POST['reject_message']);

// Update status to rejected + save message
$stmt = $pdo->prepare("
    UPDATE sacrament_requests
    SET status = 'rejected',
        reject_message = :msg
    WHERE id = :id
");
$stmt->execute([
    ':msg' => $reject_message,
    ':id'  => $id
]);

header("Location: incoming_requests.php?success=rejected");
exit;
