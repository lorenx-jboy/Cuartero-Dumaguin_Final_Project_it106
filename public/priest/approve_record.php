<?php 
session_start();
require_once "../../config/database.php";
require_once "../../includes/auth.php";
require_role('priest');

$priest = current_user();
$priest_id = $priest['id'];
$church_id = $priest['church_id'];

if (!isset($_GET['id'])) {
    die("Invalid request.");
}

$record_id = intval($_GET['id']);

$stmt = $pdo->prepare("
    SELECT * FROM sacrament_records
    WHERE id = ? 
      AND church_id = ?
      AND priest_id = ?
      AND priest_approval = 'pending'
");
$stmt->execute([$record_id, $church_id, $priest_id]);

$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) {
    die("Record not found or unauthorized.");
}

// Approve the record
$update = $pdo->prepare("
    UPDATE sacrament_records
    SET priest_approval = 'approved',
        priest_remarks = 'Approved'
    WHERE id = ?
");
$update->execute([$record_id]);

header("Location: priest_requests.php?success=approved");
exit;
?>
