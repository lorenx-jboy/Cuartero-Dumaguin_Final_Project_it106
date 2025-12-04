<?php
require_once __DIR__ . '/../../../includes/auth.php';
require_role('staff');
require_once __DIR__ . '/../../../config/database.php';

$user = current_user();

// --- CHECK REQUEST ID ---
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Request ID.");
}

$request_id = $_GET['id'];

// --- FETCH REQUEST TO VERIFY PERMISSION ---
$stmt = $pdo->prepare("
    SELECT * 
    FROM other_church_records 
    WHERE id = :id 
      AND from_staff = :staff_id
    LIMIT 1
");
$stmt->execute([
    ':id' => $request_id,
    ':staff_id' => $user['id']
]);
$request = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$request) {
    die("Request not found or you don't have permission to remove it.");
}

// --- ONLY PENDING REQUESTS CAN BE REMOVED ---
if ($request['status'] !== 'pending') {
    die("You can only remove pending requests.");
}

// --- DELETE REQUEST ---
$delete = $pdo->prepare("DELETE FROM other_church_records WHERE id = :id");
$delete->execute([':id' => $request_id]);

// --- REDIRECT BACK WITH SUCCESS ALERT ---
header("Location: incoming_requests.php?success=removed");
exit;
?>
