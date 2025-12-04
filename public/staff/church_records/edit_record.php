<?php
require_once __DIR__ . '/../../../includes/auth.php';
require_role('staff');

$id = $_GET['id'] ?? null;
if(!$id) exit('Record not specified.');

// Fetch record assigned to this staff
$staff_id = $_SESSION['user']['id'];
$stmt = $conn->prepare("SELECT * FROM sacrament_records WHERE id=:id AND staff_id=:staff");
$stmt->execute([':id'=>$id, ':staff'=>$staff_id]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$record) exit('Record not found or not assigned to you.');

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $full_name = $_POST['full_name'] ?? '';
    $father_name = $_POST['father_name'] ?? '';
    $mother_name = $_POST['mother_name'] ?? '';
    $sponsor_name = $_POST['sponsor'] ?? '';
    $remarks = $_POST['remarks'] ?? '';
    $status = $_POST['status'] ?? '';

    $stmt = $conn->prepare("UPDATE sacrament_records 
        SET full_name=:full_name, father_name=:father, mother_name=:mother, sponsor_name=:sponsor,
            remarks=:remarks, status=:status
        WHERE id=:id AND staff_id=:staff");
    $stmt->execute([
        ':full_name' => $full_name,
        ':father' => $father_name,
        ':mother' => $mother_name,
        ':sponsor' => $sponsor_name,
        ':remarks' => $remarks,
        ':status' => $status,
        ':id' => $id,
        ':staff' => $staff_id
    ]);

    header("Location: view_record.php?id=$id");
    exit();
}

include __DIR__ . '/../../../includes/header.php';
?>

<a href="javascript:history.back()" class="btn btn-secondary mb-3">
    <i class="bi bi-arrow-left-circle me-1"></i> Back
</a>

<h1>Edit Record</h1>
<form method="post">
    <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($record['full_name'] ?? '') ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Father</label>
        <input type="text" name="father_name" class="form-control" value="<?= htmlspecialchars($record['father_name'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Mother</label>
        <input type="text" name="mother_name" class="form-control" value="<?= htmlspecialchars($record['mother_name'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Sponsor</label>
        <input type="text" name="sponsor" class="form-control" value="<?= htmlspecialchars($record['sponsor_name'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Remarks</label>
        <textarea name="remarks" class="form-control"><?= htmlspecialchars($record['remarks'] ?? '') ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            <option value="pending" <?= ($record['status'] ?? '')=='pending'?'selected':'' ?>>Pending</option>
            <option value="approved" <?= ($record['status'] ?? '')=='approved'?'selected':'' ?>>Approved</option>
            <option value="rejected" <?= ($record['status'] ?? '')=='rejected'?'selected':'' ?>>Rejected</option>
        </select>
    </div>
    <button class="btn btn-primary">Save Changes</button>
</form>

<?php include __DIR__ . '/../../../includes/footer.php'; ?>
