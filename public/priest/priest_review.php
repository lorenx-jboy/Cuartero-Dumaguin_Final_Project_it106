<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('priest'); // only priests can access
require_once __DIR__ . '/../../config/database.php';

$record_id = $_GET['id'] ?? 0;
$current_user = current_user();
$priest_id = $current_user['id'];
$church_id = $current_user['church_id'];

// Verify priest belongs to this church
$stmt = $pdo->prepare("SELECT * FROM priests WHERE user_id = ? AND church_id = ?");
$stmt->execute([$priest_id, $church_id]);
$priest = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$priest) {
    die("Unauthorized access.");
}

// Fetch sacrament record with staff info
$stmt = $pdo->prepare("
    SELECT sr.*, u.full_name AS staff_name
    FROM sacrament_records sr
    LEFT JOIN users u ON sr.staff_id = u.id
    WHERE sr.id = ? AND sr.church_id = ?
      AND (sr.priest_id = ? OR sr.priest_id IS NULL)
");
$stmt->execute([$record_id, $church_id, $priest_id]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) {
    die("Record not found or unauthorized.");
}

// Auto-assign priest if none assigned
if ($record['priest_id'] === null) {
    $assign = $pdo->prepare("UPDATE sacrament_records SET priest_id = ? WHERE id = ?");
    $assign->execute([$priest_id, $record_id]);
    $record['priest_id'] = $priest_id;
}

// Handle Approve / Reject
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $remarks = $_POST['remarks'] ?? null;

    if ($action === 'approve') {
        $stmt = $pdo->prepare("UPDATE sacrament_records SET priest_approval = 'approved', priest_remarks = NULL WHERE id = ?");
        $stmt->execute([$record_id]);
    } elseif ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE sacrament_records SET priest_approval = 'declined', priest_remarks = ? WHERE id = ?");
        $stmt->execute([$remarks, $record_id]);
    }

    header("Location: priest_dashboard.php?success=updated");
    exit;
}
?>

<?php include __DIR__ . '/../../includes/header.php'; ?>

<div class="container mt-4">
    <a href="priest_dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

    <h3 class="mb-3">Sacrament Record Review</h3>

    <div class="card p-4 shadow">

        <h4 class="mb-3">Record Details</h4>
        <p><strong>Full Name:</strong> <?= htmlspecialchars($record['full_name']) ?></p>
        <p><strong>Date of Birth:</strong> <?= htmlspecialchars($record['date_of_birth']) ?></p>
        <p><strong>Place of Birth:</strong> <?= htmlspecialchars($record['place_of_birth']) ?></p>
        <p><strong>Father's Name:</strong> <?= htmlspecialchars($record['father_name']) ?></p>
        <p><strong>Mother's Name:</strong> <?= htmlspecialchars($record['mother_name']) ?></p>
        <p><strong>Sacrament Type:</strong> <?= htmlspecialchars($record['sacrament_type']) ?></p>
        <p><strong>Purpose:</strong> <?= htmlspecialchars($record['purpose']) ?></p>
        <p><strong>Witness:</strong> <?= htmlspecialchars($record['witness']) ?></p>
        <p><strong>Submitted By (Staff):</strong> <?= htmlspecialchars($record['staff_name']) ?></p>

        <?php if (!empty($record['certificate_file'])): ?>
            <p><strong>Certificate File:</strong> 
                <a href="/csrms/uploads/<?= htmlspecialchars($record['certificate_file']) ?>" target="_blank">View File</a>
            </p>
        <?php endif; ?>

        <hr>
        <h5>Action</h5>

        <form method="POST">
            <div class="mb-3">
                <label for="remarks" class="form-label">Remarks (only for rejection)</label>
                <textarea name="remarks" id="remarks" class="form-control" rows="3"></textarea>
            </div>

            <button type="submit" name="action" value="approve" class="btn btn-success w-100 mb-2">
                Approve
            </button>
            <button type="submit" name="action" value="reject" class="btn btn-danger w-100">
                Reject
            </button>
        </form>

    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

