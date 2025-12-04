<?php
session_start();

// Correct paths (go up 3 folders)
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../includes/auth.php';

require_role('priest'); // Only priest can approve

// Get logged-in priest
$priest = current_user();
$priest_id = $priest['id'] ?? null;
$church_id = $priest['church_id'] ?? null;

if (!$priest_id || !$church_id) {
    die("Error: Priest authentication failed.");
}

// Validate request ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid request.");
}

$request_id = intval($_GET['id']);

// Check if record exists AND belongs to the priest’s church
$stmt = $pdo->prepare("
    SELECT * FROM sacrament_requests 
    WHERE id = :id AND receiver_church_id = :church_id
");
$stmt->execute([
    ':id' => $request_id,
    ':church_id' => $church_id
]);

$request = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$request) {
    die("Record not found or not allowed.");
}

if ($request['status'] === 'approved') {
    header("Location: church_record.php?msg=already_approved");
    exit;
}

// Approve
$stmt = $pdo->prepare("
    UPDATE sacrament_requests
    SET status = 'approved',
        priest_id = :priest_id,
        updated_at = NOW()
    WHERE id = :id
");
$stmt->execute([
    ':priest_id' => $priest_id,
    ':id'        => $request_id
]);

header("Location: church_record.php?success=approved");
exit;

?>
