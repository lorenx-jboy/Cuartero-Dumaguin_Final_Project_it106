<?php
require_once __DIR__ . '/../../../includes/auth.php';
require_role('staff');

$user = current_user();
$staff_church_id = $user['church_id'] ?? null; // Staff's church

$search = $_GET['search'] ?? '';
$sacrament_filter = $_GET['sacrament'] ?? '';
$status_filter = $_GET['status'] ?? '';

// Base query: only this staff's church
$sql = "SELECT * FROM sacrament_records WHERE sacrament_type IN ('Baptism','Confirmation') AND church_id = :church_id";
$params = [':church_id' => $staff_church_id];

// Search by full name
if($search) {
    $sql .= " AND full_name LIKE :search";
    $params[':search'] = "%$search%";
}

// Filter by sacrament type
if($sacrament_filter) {
    $sql .= " AND sacrament_type = :sacrament";
    $params[':sacrament'] = $sacrament_filter;
}

// Filter by status
if($status_filter) {
    $sql .= " AND status = :status";
    $params[':status'] = $status_filter;
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Church Records</h1>
    <a href="add_record.php" class="btn btn-success">
        <i class="bi bi-plus-circle me-1"></i> Add New Record
    </a>
</div>

<form method="get" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="search" class="form-control" placeholder="Search by name" value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="col-md-3">
        <select name="sacrament" class="form-select">
            <option value="">All Sacraments</option>
            <option value="Baptism" <?= $sacrament_filter=='Baptism'?'selected':'' ?>>Baptism</option>
            <option value="Confirmation" <?= $sacrament_filter=='Confirmation'?'selected':'' ?>>Confirmation</option>
        </select>
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">All Status</option>
            <option value="pending" <?= $status_filter=='pending'?'selected':'' ?>>Pending</option>
            <option value="completed" <?= $status_filter=='completed'?'selected':'' ?>>Completed</option>
            <option value="approved" <?= $status_filter=='approved'?'selected':'' ?>>Approved</option>
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>
</form>

<table class="table table-dark table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Sacrament</th>
            <th>Date of Birth</th>
            <th>Father</th>
            <th>Mother</th>
            <th>Witness</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($records as $i => $r): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($r['full_name']) ?></td>
            <td><?= htmlspecialchars($r['sacrament_type']) ?></td>
            <td><?= !empty($r['date_of_birth']) ? date('M d, Y', strtotime($r['date_of_birth'])) : '-' ?></td>
            <td><?= htmlspecialchars($r['father_name'] ?? '-') ?></td>
            <td><?= htmlspecialchars($r['mother_name'] ?? '-') ?></td>
            <td><?= htmlspecialchars($r['witness'] ?? '-') ?></td>
            <td>
                <?php
                $status_colors = [
                    'pending' => 'warning',
                    'completed' => 'success',
                    'approved' => 'info'
                ];
                $color = $status_colors[$r['status']] ?? 'secondary';
                ?>
                <span class="badge bg-<?= $color ?>"><?= ucfirst($r['status']) ?></span>
            </td>
            <td>
                <div class="dropdown">
                    <button class="btn btn-sm btn-primary dropdown-toggle w-100" type="button" id="actionDropdown<?= $r['id'] ?>" data-bs-toggle="dropdown" aria-expanded="false">
                        Actions
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="actionDropdown<?= $r['id'] ?>">
                        <li><a class="dropdown-item text-info" href="view_record.php?id=<?= $r['id'] ?>"><i class="bi bi-eye"></i> View</a></li>
                        <li><a class="dropdown-item text-warning" href="edit_record.php?id=<?= $r['id'] ?>"><i class="bi bi-pencil-square"></i> Edit</a></li>
                        <li><a class="dropdown-item text-success" href="generate_certificate.php?id=<?= $r['id'] ?>"><i class="bi bi-upc-scan"></i> Scanner</a></li>
                        <li><a class="dropdown-item text-secondary" href="upload_certificate.php?id=<?= $r['id'] ?>"><i class="bi bi-upload"></i> Upload File</a></li>

                        <?php if(!empty($r['certificate_file']) && file_exists(__DIR__.'/uploads/'.$r['certificate_file'])): ?>
                            <li><a class="dropdown-item text-primary" href="uploads/<?= $r['certificate_file'] ?>" target="_blank"><i class="bi bi-download"></i> Download File</a></li>
                        <?php endif; ?>
                        <?php if ($r['priest_approval'] === 'pending'): ?>
                            <li>
                                <a class="dropdown-item text-primary fw-bold"
                                href="priest_approval.php?id=<?= $r['id'] ?>">
                                <i class="bi bi-send"></i> Request Priest Approval
                                </a>
                            </li>
                        <?php else: ?>
                            <li class="dropdown-item text-success fw-bold">
                                <i class="bi bi-check-circle"></i> Approved by Priest
                            </li>
                        <?php endif; ?>

                        <li><a class="dropdown-item text-danger fw-bold" href="send_record.php?id=<?= $r['id'] ?>"><i class="bi bi-envelope-paper"></i> Send to Other Church</a></li>
                    </ul>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../../../includes/footer.php'; ?>
