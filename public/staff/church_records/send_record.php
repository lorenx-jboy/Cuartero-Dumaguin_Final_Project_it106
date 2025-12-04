<?php
session_start();
require_once __DIR__ . '/../../../includes/auth.php';
require_role('staff');
require_once __DIR__ . '/../../../config/database.php';

$user = current_user();
$staff_id = $user['id'];
$staff_church_id = $user['church_id'] ?? null;

if (!$staff_church_id) {
    die("No church assigned to your account.");
}

$record_id = intval($_GET['id'] ?? 0);
if (!$record_id) die("Invalid record ID.");

// Fetch original record from staff's church
$stmt = $pdo->prepare("SELECT * FROM sacrament_records WHERE id = :id AND church_id = :church_id");
$stmt->execute([':id' => $record_id, ':church_id' => $staff_church_id]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) die("Record not found or unauthorized.");

// Fetch all other churches to send to (exclude own)
$stmt = $pdo->prepare("SELECT id, church_name, location FROM churches WHERE id != :id ORDER BY church_name");
$stmt->execute([':id' => $staff_church_id]);
$other_churches = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $to_church = intval($_POST['to_church'] ?? 0);
    $message = trim($_POST['message'] ?? '');

    if (!$to_church) {
        die("Please select a target church.");
    }

    // Handle certificate file copy
    $certificate_file_receiver = null;
    if (!empty($record['certificate_file'])) {
        $source_file = __DIR__ . '/uploads/' . basename($record['certificate_file']);
        if (file_exists($source_file)) {
            $target_folder = __DIR__ . '/uploads/';
            if (!is_dir($target_folder)) mkdir($target_folder, 0755, true);

            $certificate_file_receiver = 'copy_' . time() . '_' . basename($record['certificate_file']);
            copy($source_file, $target_folder . $certificate_file_receiver);
        }
    }

    // Insert into other_church_records
    $insert = $pdo->prepare("
        INSERT INTO other_church_records 
        (original_record_id, full_name, date_of_birth, place_of_birth, father_name, mother_name, 
         sacrament_type, purpose, witness, message, from_church_id, to_church_id, from_staff, certificate_file, status, sent_at)
        VALUES 
        (:original_record_id, :full_name, :dob, :place_of_birth, :father_name, :mother_name,
         :sacrament_type, :purpose, :witness, :message, :from_church, :to_church, :from_staff, :certificate_file, 'pending', NOW())
    ");

    $insert->execute([
        ':original_record_id' => $record['id'],
        ':full_name'          => $record['full_name'],
        ':dob'                => $record['date_of_birth'] ?? null,
        ':place_of_birth'     => $record['place_of_birth'] ?? null,
        ':father_name'        => $record['father_name'] ?? null,
        ':mother_name'        => $record['mother_name'] ?? null,
        ':sacrament_type'     => $record['sacrament_type'] ?? null,
        ':purpose'            => $record['purpose'] ?? null,
        ':witness'            => $record['witness'] ?? null,
        ':message'            => $message,
        ':from_church'        => $staff_church_id,
        ':to_church'          => $to_church,
        ':from_staff'         => $staff_id,
        ':certificate_file'   => $certificate_file_receiver
    ]);

    // Update original record status
    $update = $pdo->prepare("UPDATE sacrament_records SET status = 'sent_to_other_church' WHERE id = :id");
    $update->execute([':id' => $record['id']]);

    header("Location: church_records.php?msg=sent_to_other_church");
    exit;
}

include __DIR__ . '/../../../includes/header.php';
?>

<div class="container mt-4">
    <h1 class="mb-4">Send Record to Another Church</h1>

    <div class="card p-3 shadow-sm">
        <div class="card-header bg-primary text-white">
            <i class="bi bi-send fs-4 me-2"></i> Send Record
        </div>
        <div class="card-body">
            <p><strong>Record:</strong> <?= htmlspecialchars($record['full_name']) ?> (<?= htmlspecialchars($record['sacrament_type']) ?>)</p>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Select Target Church *</label>
                    <select name="to_church" class="form-select" required>
                        <option value="">-- Select Church --</option>
                        <?php foreach($other_churches as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['church_name'].' | '.$c['location']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Message / Notes (Optional)</label>
                    <textarea name="message" class="form-control" rows="3"></textarea>
                </div>

                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-send me-1"></i> Send Record
                </button>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../../includes/footer.php'; ?>
