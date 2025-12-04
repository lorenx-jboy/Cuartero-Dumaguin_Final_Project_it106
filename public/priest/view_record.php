<?php
require_once "../../config/database.php";
require_once "../../includes/auth.php";
require_role('priest');

$priest = current_user();
$priest_id = $priest['id'];
$church_id = $priest['church_id'];

$record_id = intval($_GET['id']);

$stmt = $pdo->prepare("
    SELECT sr.*, u.full_name AS staff_name
    FROM sacrament_records sr
    LEFT JOIN users u ON u.id = sr.sent_by_staff
    WHERE sr.id=?
      AND sr.church_id=?
      AND sr.priest_id=?
");
$stmt->execute([$record_id, $church_id, $priest_id]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) die("Record not found.");
?>
<form method="POST" action="reject_record.php">
    <input type="hidden" name="record_id" value="<?= $record['id'] ?>">
    <textarea class="form-control mb-3" name="remarks" placeholder="Add reason..." required></textarea>
    <button class="btn btn-danger w-100">Reject & Send Back</button>
</form>
