<?php
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_role('staff');

$errors = [];
$success = "";

// Current logged-in staff
$user = current_user();
$staff_id = $user['id'] ?? null;
$sender_church = $user['church_id'] ?? null;

if (!$staff_id || !$sender_church) {
    die("Unable to detect logged-in staff or church.");
}

// Default form values
$form_data = [
    'church_id'      => '',
    'church_search'  => '',
    'full_name'      => '',
    'dob'            => '',
    'birth_place'    => '',
    'father_name'    => '',
    'mother_name'    => '',
    'purpose'        => '',
    'sacrament_type' => '',
    'witness'        => '',
    'notes'          => ''
];

// Fetch ALL churches for dropdown
$churches = $pdo->query("SELECT id, church_name, location FROM churches ORDER BY church_name ASC")
                ->fetchAll(PDO::FETCH_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Collect POST values
    foreach ($form_data as $key => $val) {
        if (isset($_POST[$key])) {
            $form_data[$key] = trim($_POST[$key]);
        }
    }

    // Ensure church_id is numeric
    $form_data['church_id'] = isset($form_data['church_id']) ? (int)$form_data['church_id'] : 0;

    // Validations
    if (empty($form_data['church_id'])) $errors[] = "Please select a church.";
    if (empty($form_data['full_name'])) $errors[] = "Full Name is required.";
    if (empty($form_data['sacrament_type'])) $errors[] = "Sacrament Type is required.";

    // Validate church_id exists in DB
    if ($form_data['church_id'] > 0) {
        $stmt_check = $pdo->prepare("SELECT id FROM churches WHERE id = :id");
        $stmt_check->execute([':id' => $form_data['church_id']]);
        if (!$stmt_check->fetch()) {
            $errors[] = "Selected church does not exist!";
        }
    }

    if (empty($errors)) {

        // Get one priest/staff from the receiving church
        $stmt = $pdo->prepare("
            SELECT id FROM users 
            WHERE church_id = :cid 
            AND role IN ('priest','staff') 
            ORDER BY role = 'priest' DESC 
            LIMIT 1
        ");
        $stmt->execute([':cid' => $form_data['church_id']]);
        $receiver = $stmt->fetch(PDO::FETCH_ASSOC);

        // Insert request safely with proper FK handling
        $stmt = $pdo->prepare("
            INSERT INTO sacrament_requests 
            (sender_church_id, receiver_church_id, church_id, user_id, priest_id,
             full_name, dob, birth_place, father_name, mother_name,
             purpose, sacrament_type, witness, remarks, status, created_at)
            VALUES 
            (:sender_church, :receiver_church, :church_id, :user_id, :priest_id,
             :full_name, :dob, :birth_place, :father_name, :mother_name,
             :purpose, :sacrament_type, :witness, :remarks, 'pending', NOW())
        ");

        $stmt->execute([
            ':sender_church'   => $sender_church,
            ':receiver_church' => $form_data['church_id'],
            ':church_id'       => $form_data['church_id'], // FK column
            ':user_id'         => $staff_id,
            ':priest_id'       => $receiver['id'] ?? null,
            ':full_name'       => $form_data['full_name'],
            ':dob'             => $form_data['dob'] ?: null,
            ':birth_place'     => $form_data['birth_place'] ?: null,
            ':father_name'     => $form_data['father_name'] ?: null,
            ':mother_name'     => $form_data['mother_name'] ?: null,
            ':purpose'         => $form_data['purpose'] ?: null,
            ':sacrament_type'  => $form_data['sacrament_type'],
            ':witness'         => $form_data['witness'] ?: null,
            ':remarks'         => $form_data['notes'] ?: null
        ]);

        // Set success message and clear form
        $success = "Request sent successfully!";
        foreach ($form_data as $key => $val) {
            $form_data[$key] = '';
        }
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h1 class="mb-4">Request Certificate From Another Church</h1>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <i class="bi bi-envelope-plus me-2"></i> Send Request
        </div>

        <div class="card-body">

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $err): ?>
                        <p class="mb-0"><?= htmlspecialchars($err) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Search Church</label>
                    <input type="text" id="churchSearch" class="form-control mb-2"
                           placeholder="Search by name or location..."
                           value="<?= htmlspecialchars($form_data['church_search']) ?>">
                    <select name="church_id" id="churchSelect" class="form-select" required>
                        <option value="">-- Select Church --</option>
                        <?php foreach ($churches as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $form_data['church_id']==$c['id']?'selected':'' ?>>
                                <?= htmlspecialchars($c['church_name'] . ' | ' . $c['location']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <hr>

                <div class="mb-3">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="full_name" class="form-control"
                           value="<?= htmlspecialchars($form_data['full_name']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="dob" class="form-control"
                           value="<?= htmlspecialchars($form_data['dob']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Place of Birth</label>
                    <input type="text" name="birth_place" class="form-control"
                           value="<?= htmlspecialchars($form_data['birth_place']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Father's Name</label>
                    <input type="text" name="father_name" class="form-control"
                           value="<?= htmlspecialchars($form_data['father_name']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Mother's Name</label>
                    <input type="text" name="mother_name" class="form-control"
                           value="<?= htmlspecialchars($form_data['mother_name']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Purpose</label>
                    <input type="text" name="purpose" class="form-control"
                           value="<?= htmlspecialchars($form_data['purpose']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Sacrament Type *</label>
                    <select name="sacrament_type" class="form-select" required>
                        <option value="">-- Select --</option>
                        <option value="Baptism" <?= $form_data['sacrament_type']=='Baptism'?'selected':'' ?>>Baptism</option>
                        <option value="Confirmation" <?= $form_data['sacrament_type']=='Confirmation'?'selected':'' ?>>Confirmation</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Witness</label>
                    <input type="text" name="witness" class="form-control"
                           value="<?= htmlspecialchars($form_data['witness']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Additional Notes</label>
                    <textarea name="notes" class="form-control" rows="3"><?= htmlspecialchars($form_data['notes']) ?></textarea>
                </div>

                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-send-check me-2"></i> Send Request
                </button>
            </form>
        </div>

        <div class="card-footer text-center text-muted">
            This request will automatically appear on the selected church's incoming requests.
        </div>
    </div>
</div>

<script>
// Simple search filter for church dropdown
const searchInput = document.getElementById('churchSearch');
const churchSelect = document.getElementById('churchSelect');
searchInput.addEventListener('input', function () {
    const filter = this.value.toLowerCase();
    for (let i = 0; i < churchSelect.options.length; i++) {
        const txt = churchSelect.options[i].text.toLowerCase();
        churchSelect.options[i].style.display = txt.includes(filter) ? 'block' : 'none';
    }
});
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
