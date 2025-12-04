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

// Fetch record to ensure it's pending and belongs to priest/church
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

// If form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reject_message = trim($_POST['reject_message'] ?? '');

    if (empty($reject_message)) {
        die("Please provide a reason for rejection.");
    }

    $update = $pdo->prepare("
        UPDATE sacrament_records
        SET priest_approval = 'rejected',
            priest_remarks = :reject_message
        WHERE id = :id
    ");
    $update->execute([
        ':reject_message' => $reject_message,
        ':id' => $record_id
    ]);

    header("Location: priest_requests.php?success=rejected");
    exit;
}
?>

<?php include "../../includes/header.php"; ?>

<div class="container mt-4">
    <h3>Reject Sacrament Record</h3>
    <p><strong>Full Name:</strong> <?= htmlspecialchars($record['full_name']) ?></p>
    <p><strong>Sacrament Type:</strong> <?= htmlspecialchars($record['sacrament_type']) ?></p>

    <form method="POST">
        <div class="mb-3">
            <label for="reject_message" class="form-label">Reason for Rejection</label>
            <textarea name="reject_message" id="reject_message" class="form-control" rows="4" required></textarea>
        </div>
        <button class="btn btn-danger">Reject Record</button>
        <a href="priest_requests.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include "../../includes/footer.php"; ?>
