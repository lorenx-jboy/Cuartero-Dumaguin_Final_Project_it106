<?php
session_start(); // <- MUST be first line
require_once __DIR__ . '/../../config/database.php'; // $pdo or $conn
require_once __DIR__ . '/../../includes/auth.php'; 
require_role('staff'); 

$errors = [];
$success = "";

// Preserve form values after submission for better UX
$form_data = [
    'church_name' => '',
    'church_address' => '',
    'contact_person' => '',
    'contact_number' => ''
];

// --- HANDLE FORM SUBMISSION ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = current_user();
    $staff_id = $user['id'] ?? null;

    if (!$staff_id) {
        $errors[] = "Unable to identify logged-in staff.";
    }

    $form_data['church_name']    = trim($_POST['church_name'] ?? '');
    $form_data['church_address'] = trim($_POST['church_address'] ?? '');
    $form_data['contact_person'] = trim($_POST['contact_person'] ?? '');
    $form_data['contact_number'] = trim($_POST['contact_number'] ?? '');

    if (empty($form_data['church_name'])) $errors[] = "Church name is required.";
    if (empty($form_data['church_address'])) $errors[] = "Church address is required.";

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO other_church_requests 
            (staff_id, church_name, church_address, contact_person, contact_number) 
            VALUES (:staff_id, :church_name, :church_address, :contact_person, :contact_number)");
        $stmt->execute([
            ':staff_id'        => $staff_id,
            ':church_name'     => $form_data['church_name'],
            ':church_address'  => $form_data['church_address'],
            ':contact_person'  => $form_data['contact_person'],
            ':contact_number'  => $form_data['contact_number']
        ]);
        $success = "Church request submitted successfully!";
        $form_data = ['church_name'=>'','church_address'=>'','contact_person'=>'','contact_number'=>''];
    }
}

// --- FETCH CHURCHES ---
$churches = [];
try {
    $check = $pdo->query("SHOW TABLES LIKE 'churches'");
    if ($check->rowCount() > 0) {
        $colCheck = $pdo->query("SHOW COLUMNS FROM churches");
        $cols = array_column($colCheck->fetchAll(PDO::FETCH_ASSOC), 'Field');
        if (in_array('church_name', $cols) && in_array('church_address', $cols)) {
            $churchStmt = $pdo->query("SELECT id, church_name, church_address FROM churches ORDER BY church_name ASC");
            $churches = $churchStmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
} catch (Exception $e) {
    $churches = [];
}

// --- SEARCH FILTER ---
$search = $_GET['search'] ?? '';

// --- FETCH SACRAMENT REQUESTS WITH USERS & CHURCHES ---
$sql = "SELECT sr.*, u.full_name AS user_full_name, c.church_name 
        FROM sacrament_requests sr
        LEFT JOIN users u ON sr.user_id = u.id
        LEFT JOIN churches c ON sr.church_id = c.id
        WHERE 1";

if (!empty($search)) {
    $sql .= " AND (u.full_name LIKE :s OR c.church_name LIKE :s OR sr.sacrament_type LIKE :s)";
}

$sql .= " ORDER BY sr.created_at DESC";

$stmt = $pdo->prepare($sql);
if (!empty($search)) {
    $stmt->execute([':s' => "%$search%"]);
} else {
    $stmt->execute();
}
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../../includes/header.php';
?>

<div id="page-content-wrapper" class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Requests from Other Churches</h2>
            <small class="text-muted">View, request, and track certificates from external parishes.</small>
        </div>

        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#requestModal">
            Request Certificate
        </button>
    </div>

    <form method="GET" class="mb-3">
        <div class="input-group w-50">
            <input type="text" name="search" class="form-control" placeholder="Search request..."
                   value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-dark" type="submit">Search</button>
        </div>
    </form>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Full Name</th>
                            <th>Sacrament</th>
                            <th>Church</th>
                            <th>Requested At</th>
                            <th>Status</th>
                            <th>Certificate</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($requests)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">No requests found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($requests as $i => $r): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= htmlspecialchars($r['user_full_name'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($r['sacrament_type']) ?></td>
                                <td><?= htmlspecialchars($r['church_name'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($r['created_at']) ?></td>
                                <td>
                                    <span class="badge <?= $r['status']=='approved'?'bg-success':($r['status']=='pending'?'bg-warning':'bg-danger') ?>">
                                        <?= ucfirst($r['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!empty($r['certificate_file']) && $r['status'] == 'approved'): ?>
                                        <a href="/csrms/uploads/<?= $r['certificate_file'] ?>" class="btn btn-sm btn-success" download>Download</a>
                                    <?php else: ?>
                                        <span class="text-muted">Not available</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- REQUEST MODAL -->
<div class="modal fade" id="requestModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Request Certificate from Another Church</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Church Name *</label>
                        <input type="text" name="church_name" class="form-control" required
                               value="<?= htmlspecialchars($form_data['church_name']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Church Address *</label>
                        <input type="text" name="church_address" class="form-control" required
                               value="<?= htmlspecialchars($form_data['church_address']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact Person</label>
                        <input type="text" name="contact_person" class="form-control"
                               value="<?= htmlspecialchars($form_data['contact_person']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact Number</label>
                        <input type="text" name="contact_number" class="form-control"
                               value="<?= htmlspecialchars($form_data['contact_number']) ?>">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary w-100">Submit Request</button>
                </div>
            </form>

        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
