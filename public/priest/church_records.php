<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('priest'); // Priest only

$user = current_user();
$priest_church_id = $user['church_id'] ?? null;

$search = $_GET['search'] ?? '';
$sacrament_filter = $_GET['sacrament'] ?? '';
$status_filter = $_GET['status'] ?? '';

// SAME QUERY AS STAFF BUT VIEW-ONLY
$sql = "SELECT * FROM sacrament_records 
        WHERE sacrament_type IN ('Baptism','Confirmation') 
        AND church_id = :church_id";

$params = [':church_id' => $priest_church_id];

// Search
if ($search) {
    $sql .= " AND full_name LIKE :search";
    $params[':search'] = "%$search%";
}

// Filter by sacrament
if ($sacrament_filter) {
    $sql .= " AND sacrament_type = :sacrament";
    $params[':sacrament'] = $sacrament_filter;
}

// Filter by status
if ($status_filter) {
    $sql .= " AND status = :status";
    $params[':status'] = $status_filter;
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../../includes/priest_sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Church Records</h1>
</div>

<form method="get" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="search" class="form-control" placeholder="Search by name"
               value="<?= htmlspecialchars($search) ?>">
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
            <th>Action</th> <!-- VIEW ONLY -->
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
                ?>
                <span class="badge bg-<?= $status_colors[$r['status']] ?? 'secondary' ?>">
                    <?= ucfirst($r['status']) ?>
                </span>
            </td>

            <td>
                <!-- PRIEST CAN ONLY VIEW -->
                <a class="btn btn-sm btn-info w-100" 
                   href="view_record.php?id=<?= $r['id'] ?>">
                    <i class="bi bi-eye"></i> View
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>


<?php include __DIR__ . '/../../includes/footer.php'; ?>

