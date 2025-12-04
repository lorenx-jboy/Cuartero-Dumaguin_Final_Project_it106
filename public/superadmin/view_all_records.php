<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('superadmin');
require_once __DIR__ . '/../../config/database.php';

include __DIR__ . '/../../includes/sidebar_superadmin.php'; // sidebar

// --- Filters ---
$status_filter = $_GET['status'] ?? '';
$church_filter = $_GET['church'] ?? '';
$name_filter   = $_GET['name'] ?? '';
$sacrament_filter = $_GET['sacrament'] ?? '';
$from_date = $_GET['from_date'] ?? '';
$to_date = $_GET['to_date'] ?? '';

// --- Base query ---
$query = "
    SELECT sr.*, u.full_name AS sender_name, c.church_name AS church_name
    FROM sacrament_records sr
    LEFT JOIN users u ON sr.staff_id = u.id
    LEFT JOIN churches c ON sr.church_id = c.id
    WHERE 1
";
$params = [];

// --- Apply filters ---
if ($status_filter !== '') {
    $query .= " AND sr.church_approval = :status";
    $params[':status'] = $status_filter;
}
if ($church_filter !== '') {
    $query .= " AND c.church_name LIKE :church";
    $params[':church'] = "%$church_filter%";
}
if ($name_filter !== '') {
    $query .= " AND sr.full_name LIKE :name";
    $params[':name'] = "%$name_filter%";
}
if ($sacrament_filter !== '') {
    $query .= " AND sr.sacrament_type LIKE :sacrament";
    $params[':sacrament'] = "%$sacrament_filter%";
}
if ($from_date !== '' && $to_date !== '') {
    $query .= " AND DATE(sr.created_at) BETWEEN :from_date AND :to_date";
    $params[':from_date'] = $from_date;
    $params[':to_date'] = $to_date;
}

$query .= " ORDER BY sr.created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div style="margin-left:260px;" class="container py-4">
    <h2 class="mb-4">All Church Records</h2>

    <!-- FILTER FORM -->
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-2">
            <input type="text" name="church" class="form-control" placeholder="Church" value="<?= htmlspecialchars($church_filter) ?>">
        </div>
        <div class="col-md-2">
            <input type="text" name="name" class="form-control" placeholder="Full Name" value="<?= htmlspecialchars($name_filter) ?>">
        </div>
        <div class="col-md-2">
            <input type="text" name="sacrament" class="form-control" placeholder="Sacrament" value="<?= htmlspecialchars($sacrament_filter) ?>">
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">All Status</option>
                <option value="pending" <?= $status_filter=='pending'?'selected':'' ?>>Pending</option>
                <option value="approved" <?= $status_filter=='approved'?'selected':'' ?>>Approved</option>
                <option value="rejected" <?= $status_filter=='rejected'?'selected':'' ?>>Rejected</option>
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" name="from_date" class="form-control" value="<?= htmlspecialchars($from_date) ?>">
        </div>
        <div class="col-md-2">
            <input type="date" name="to_date" class="form-control" value="<?= htmlspecialchars($to_date) ?>">
        </div>
        <div class="col-12">
            <button class="btn btn-primary">Apply Filters</button>
            <a href="view_all_records.php" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <!-- RECORDS TABLE -->
    <table class="table table-dark table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Sacrament</th>
                <th>Church</th>
                <th>Status</th>
                <th>Sent By</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($records as $i => $r): ?>
            <tr>
                <td><?= $i+1 ?></td>
                <td><?= htmlspecialchars($r['full_name']) ?></td>
                <td><?= htmlspecialchars($r['sacrament_type']) ?></td>
                <td><?= htmlspecialchars($r['church_name']) ?></td>
                <td>
                    <?php
                        $color = $r['church_approval']=='pending'?'warning':($r['church_approval']=='approved'?'success':'danger');
                        echo "<span class='badge bg-$color'>".ucfirst($r['church_approval'])."</span>";
                    ?>
                </td>
                <td><?= htmlspecialchars($r['sender_name'] ?? '-') ?></td>
                <td><?= date('M d, Y H:i', strtotime($r['created_at'])) ?></td>
                <td>
                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal<?= $r['id'] ?>">View</button>
                </td>
            </tr>

            <!-- VIEW MODAL -->
            <div class="modal fade" id="viewModal<?= $r['id'] ?>" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content p-3 theme-t2">
                        <h4>Record Details</h4>
                        <hr>
                        <p><strong>Name:</strong> <?= htmlspecialchars($r['full_name']) ?></p>
                        <p><strong>Sacrament:</strong> <?= htmlspecialchars($r['sacrament_type']) ?></p>
                        <p><strong>Message:</strong></p>
                        <div class="p-2 bg-dark rounded"><?= nl2br(htmlspecialchars($r['message'] ?? '-')) ?></div>

                        
                         <?= htmlspecialchars($r['id']) ?> 
                        <?= htmlspecialchars($r['full_name']) ?>
                        <?= htmlspecialchars($r['date_of_birth']) ?>
                        <?= htmlspecialchars($r['place_of_birth']) ?>
                        <?= htmlspecialchars($r['father_name']) ?>
                        <?= htmlspecialchars($r['mother_name']) ?>
                        <?= htmlspecialchars($r['sacrament_type']) ?>
                        <?= htmlspecialchars($r['purpose']) ?>
                        <?= htmlspecialchars($r['witness']) ?>
                        <?= htmlspecialchars($r['status']) ?>
                        <?= htmlspecialchars($r['staff_id']) ?>
                        <?= htmlspecialchars($r['church_id']) ?>
                        <?= htmlspecialchars($r['certificate_file']) ?>
                        <?= htmlspecialchars($r['sent_to_priest_at'] ?? '') ?>
                        <?= htmlspecialchars($r['sent_by_staff'] ?? '') ?>
                        <?= htmlspecialchars($r['created_at']) ?>
                        <?= htmlspecialchars($r['priest_approval'] ?? '') ?>
                        <?= htmlspecialchars($r['priest_remarks'] ?? '') ?>
                        <?= htmlspecialchars($r['updated_at'] ?? '') ?>
                        <?= htmlspecialchars($r['priest_id'] ?? '') ?>
                        <?= htmlspecialchars($r['church_approval']) ?>
                        <?= htmlspecialchars($r['message'] ?? '') ?>
                        <?= htmlspecialchars($r['reject_message'] ?? '') ?>

                        <?php if($r['church_approval']=='rejected' && !empty($r['reject_message'])): ?>
                            <p class="mt-3"><strong>Rejection Notes:</strong></p>
                            <div class="p-2 bg-danger rounded"><?= nl2br(htmlspecialchars($r['reject_message'])) ?></div>
                        <?php endif; ?>

                        <hr>
                        <?php if(!empty($r['certificate_file'])): ?>
                            <p><strong>Attached File:</strong></p>
                            
                            <!-- <iframe src="/csrms/public/staff/church_records/uploads/<?= $r['certificate_file'] ?>" class="w-100" height="450"></iframe> -->
                             certificate:  <?= $r['certificate_file'] ?>
                            <iframe src="csrms/public/staff/church_records/uploads/<?= $r['certificate_file'] ?>" class="w-100" height="450"></iframe>

                                
                        <?php else: ?>
                            <p>No file uploaded.</p>
                        <?php endif; ?>
                       

                    </div>

                                

                </div>
            </div>

            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
