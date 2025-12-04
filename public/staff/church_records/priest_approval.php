<?php
session_start();
require_once __DIR__ . '/../../../includes/auth.php';
require_role(['staff', 'admin']);
require_once __DIR__ . '/../../../config/database.php';

// Get Record ID
$id = $_GET['id'] ?? 0;

// Logged-in staff
$user = current_user();
$church_id = $user['church_id'];
$staff_id = $user['id'];

// 1. Validate the record belongs to staff’s church
$stmt = $pdo->prepare("
    SELECT * FROM sacrament_records
    WHERE id = ? AND church_id = ?
");
$stmt->execute([$id, $church_id]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) {
    die("Record not found or unauthorized.");
}

// 2. Fetch ALL priests in this church
$stmt = $pdo->prepare("
    SELECT u.id AS user_id, u.full_name
    FROM users u
    INNER JOIN priests p ON p.user_id = u.id
    WHERE u.role = 'priest' AND p.church_id = ?
");
$stmt->execute([$church_id]);
$priests = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. If form submitted → send to selected priest
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected_priest = $_POST['priest_id'] ?? 0;

    if (!$selected_priest) {
        die("Please select a priest.");
    }

    // Update sacrament record
    $update = $pdo->prepare("
        UPDATE sacrament_records
        SET 
            priest_approval = 'pending',
            priest_id = ?,
            sent_to_priest_at = NOW(),
            sent_by_staff = ?,
            priest_remarks = NULL
        WHERE id = ?
    ");
    $update->execute([$selected_priest, $staff_id, $id]);

    // Redirect to staff list
    header("Location: church_records.php?success=request_sent");
    exit;
}
?>

<?php include __DIR__ . '/../../../includes/header.php'; ?>

<a href="church_records.php" class="btn btn-secondary mt-3">Back</a>

<div class="container mt-4">
    <h3 class="mb-3">Review Record Before Sending to Priest</h3>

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

        <?php if (!empty($record['certificate_file'])): ?>
            <p><strong>Certificate File:</strong>
                <a href="/csrms/uploads/<?= htmlspecialchars($record['certificate_file']) ?>" target="_blank">
                    View File
                </a>
            </p>
        <?php endif; ?>

        <hr>

        <h5>Select Priest</h5>

        <form method="POST">

            <select name="priest_id" class="form-select mb-3" required>
                <option value="">-- Choose Priest --</option>
                <?php foreach ($priests as $p): ?>
                    <option value="<?= $p['user_id'] ?>">
                        <?= htmlspecialchars($p['full_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button class="btn btn-primary w-100">
                Send to Priest for Approval
            </button>
        </form>

    </div>
</div>

<?php include __DIR__ . '/../../../includes/footer.php'; ?>
