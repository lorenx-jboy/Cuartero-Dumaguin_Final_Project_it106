<?php
require_once __DIR__ . '/../../../includes/auth.php';
require_role(['admin']);
require_once __DIR__ . '/../../../config/database.php';

$id = $_GET['id'] ?? 0;

$user = current_user();
$church_id = $user['church_id'];

// Fetch record that is approved by priest and pending church approval
$stmt = $pdo->prepare("
    SELECT sr.*, u.full_name AS priest_name
    FROM sacrament_records sr
    LEFT JOIN users u ON sr.priest_id = u.id
    WHERE sr.id = ?
      AND sr.church_id = ?
      AND sr.priest_approval = 'approved'
      AND sr.church_approval = 'pending'
");
$stmt->execute([$id, $church_id]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) {
    die("Record not found or unauthorized.");
}

// Church final approval process
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];

    if ($action === 'approve') {
        $update = $pdo->prepare("
            UPDATE sacrament_records
            SET church_approval = 'approved'
            WHERE id = ?
        ");
    } else {
        $update = $pdo->prepare("
            UPDATE sacrament_records
            SET church_approval = 'declined'
            WHERE id = ?
        ");
    }

    $update->execute([$id]);

    header("Location: church_records.php?success=church_updated");
    exit;
}
?>

<?php include __DIR__ . '/../../../includes/header.php'; ?>

<a href="church_records.php" class="btn btn-secondary mt-3">Back</a>

<div class="container mt-4">
    <h3 class="mb-3">Church Final Approval</h3>

    <div class="card p-4 shadow">

        <h4 class="mb-3">Record Details</h4>
        <p><strong>Name:</strong> <?= htmlspecialchars($record['full_name']) ?></p>
        <p><strong>Sacrament:</strong> <?= htmlspecialchars($record['sacrament_type']) ?></p>
        <p><strong>Purpose:</strong> <?= htmlspecialchars($record['purpose']) ?></p>
        <p><strong>Approved by Priest:</strong> <?= htmlspecialchars($record['priest_name']) ?></p>

        <hr>

        <form method="POST">
            <button name="action" value="approve" class="btn btn-success w-100 mb-2">
                Approve (Final)
            </button>
            <button name="action" value="decline" class="btn btn-danger w-100">
                Decline
            </button>
        </form>

    </div>
</div>

<?php include __DIR__ . '/../../../includes/footer.php'; ?>
