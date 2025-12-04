<?php
require_once __DIR__ . '/../../../includes/auth.php';
require_role('staff');

$action = $_GET['action'] ?? null;

// ===========================
// Determine ID
// ===========================
if ($action === 'reject' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Reject via POST
    $record_id = intval($_POST['id'] ?? 0);
    $reject_message = trim($_POST['reject_message'] ?? '');
    if ($record_id <= 0) die("Invalid record ID.");
    if ($reject_message === '') die("Rejection message is required.");
} else {
    // Other actions via GET
    $record_id = intval($_GET['id'] ?? 0);
    if ($record_id <= 0 || !$action) die("Invalid request.");
}

// Allowed actions
$valid_actions = ['view', 'approved', 'reject'];
if (!in_array($action, $valid_actions)) die("Invalid action.");

// Fetch record
$stmt = $pdo->prepare("SELECT * FROM other_church_records WHERE id = ?");
$stmt->execute([$record_id]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$record) die("Record not found.");

// ===========================
// ACTION 1: VIEW RECORD
// ===========================
if ($action === 'view') {
    include __DIR__ . '/../../../includes/header.php';
    ?>

    <div class="container mt-4">
        <h2>View Record</h2>
        <a href="receive_file.php" class="btn btn-secondary mb-3">Back</a>

        <div class="card bg-dark text-white p-4">
            <h4><?= htmlspecialchars($record['full_name']) ?></h4>
            <p><strong>Sacrament:</strong> <?= htmlspecialchars($record['sacrament_type']) ?></p>
            <p><strong>Date of Birth:</strong> <?= htmlspecialchars($record['date_of_birth']) ?></p>
            <p><strong>Father:</strong> <?= htmlspecialchars($record['father_name']) ?></p>
            <p><strong>Mother:</strong> <?= htmlspecialchars($record['mother_name']) ?></p>
            <p><strong>Witness:</strong> <?= htmlspecialchars($record['witness']) ?></p>
            <p><strong>Message:</strong> <?= htmlspecialchars($record['message']) ?></p>

            <hr>

            <h5>Attached File / Status</h5>
            <?php if ($record['status'] === 'rejected' && !empty($record['reject_message'])): ?>
                <p class="text-danger"><strong>Rejected Message:</strong> <?= htmlspecialchars($record['reject_message']) ?></p>
            <?php elseif (!empty($record['certificate_file'])): ?>
                <a class="btn btn-info mb-2" target="_blank"
                   href="/csrms/public/staff/church_records/uploads/<?= htmlspecialchars($record['certificate_file']) ?>">View File</a>
                <a class="btn btn-success" download
                   href="/csrms/public/staff/church_records/uploads/<?= htmlspecialchars($record['certificate_file']) ?>">Download File</a>
            <?php else: ?>
                <p>No file attached.</p>
            <?php endif; ?>
        </div>
    </div>

    <?php
    include __DIR__ . '/../../../includes/footer.php';
    exit;
}

// ===========================
// ACTION 2: APPROVE (RECEIVED)
// ===========================
if ($action === 'approved') {
    $stmt = $pdo->prepare("
        UPDATE other_church_records 
        SET status = 'approved', received_at = NOW() 
        WHERE id = ?
    ");
    $stmt->execute([$record_id]);

    header("Location: receive_file.php?success=approved");
    exit;
}

// ===========================
// ACTION 3: REJECT
// ===========================
if ($action === 'reject') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        die("Invalid request method for rejection.");
    }

    // Delete attached file if exists
    if (!empty($record['certificate_file'])) {
        $file_path = __DIR__ . '/uploads/' . $record['certificate_file'];
        if (file_exists($file_path)) unlink($file_path);
    }

    // Update record: status = rejected, store reject_message, remove file
    $stmt = $pdo->prepare("
        UPDATE other_church_records 
        SET status = 'rejected', certificate_file = NULL, reject_message = :msg, received_at = NOW()
        WHERE id = :id
    ");
    $stmt->execute([
        ':msg' => $reject_message,
        ':id' => $record_id
    ]);

    header("Location: receive_file.php?success=rejected");
    exit;
}
