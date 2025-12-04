<?php
require_once __DIR__ . '/../../../includes/auth.php';
require_role('staff');
require_once __DIR__ . '/../../../config/database.php';

$user = current_user();
$staff_id = $user['id'];

/* =======================
   SAFE CHURCH CHECK
   ======================= */
if (!isset($user['church_id']) || empty($user['church_id'])) {
    echo "<div style='padding:15px;background:#ffdddd;border-left:4px solid red;margin:10px 0;'>
            <b>ERROR:</b> No <code>church_id</code> found in your session.<br>
            This means your login.php did NOT save church_id in the session.<br><br>
            <b>Solution:</b> Add this in your login.php:<br>
            <code>\$_SESSION['user']['church_id'] = \$row['church_id'];</code>
          </div>";
    exit;
}

$church_id = $user['church_id'];

/* =======================
   FETCH CHURCH INFO
   ======================= */
$stmt = $pdo->prepare("SELECT * FROM churches WHERE id = :id");
$stmt->execute([':id' => $church_id]);
$church = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$church) {
    die("Church information not found for this staff. (church_id = $church_id)");
}

/* =======================
   INSERT RECORD
   ======================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = [
        'church_id'      => $church_id,
        'staff_id'       => $staff_id,
        'full_name'      => $_POST['full_name'],
        'date_of_birth'  => $_POST['date_of_birth'],
        'place_of_birth' => $_POST['place_of_birth'],
        'father_name'    => $_POST['father_name'],
        'mother_name'    => $_POST['mother_name'],
        'sacrament_type' => $_POST['sacrament_type'],
        'purpose'        => $_POST['purpose'],
        'witness'        => $_POST['witness']
    ];

    $stmt = $pdo->prepare("
        INSERT INTO sacrament_records 
        (church_id, staff_id, full_name, date_of_birth, place_of_birth, 
         father_name, mother_name, sacrament_type, purpose, witness, created_at)
        VALUES 
        (:church_id, :staff_id, :full_name, :date_of_birth, :place_of_birth,
         :father_name, :mother_name, :sacrament_type, :purpose, :witness, NOW())
    ");

    $stmt->execute($data);

    header('Location: church_records.php');
    exit;
}

include __DIR__ . '/../../../includes/header.php';
?>

<a href="javascript:history.back()" class="btn btn-secondary mb-3">
    <i class="bi bi-arrow-left-circle"></i> Back
</a>

<h1>Add New Church Record</h1>

<div class="alert alert-info">
    <strong>Church:</strong> <?= htmlspecialchars($church['church_name']) ?><br>
    <strong>Location:</strong> <?= htmlspecialchars($church['location'] ?? 'Not provided') ?>
</div>

<form method="post" class="mb-3">

    <div class="mb-3">
        <label class="form-label">Full Name *</label>
        <input type="text" name="full_name" class="form-control" required>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Date of Birth</label>
            <input type="date" name="date_of_birth" class="form-control">
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Place of Birth</label>
            <input type="text" name="place_of_birth" class="form-control">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Father's Name</label>
        <input type="text" name="father_name" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Mother's Name</label>
        <input type="text" name="mother_name" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Sacrament Type *</label>
        <select name="sacrament_type" class="form-select" required>
            <option value="">Select Sacrament</option>
            <option value="Baptism">Baptism</option>
            <option value="Confirmation">Confirmation</option>
            
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Purpose</label>
        <input type="text" name="purpose" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Witness / Person</label>
        <input type="text" name="witness" class="form-control">
    </div>

    <button class="btn btn-primary w-100">
        <i class="bi bi-save"></i> Save Record
    </button>

</form>

<?php include __DIR__ . '/../../../includes/footer.php'; ?>
