<?php
require_once __DIR__ . '/../../../includes/auth.php';
require_role('staff');
require_once __DIR__ . '/../../../config/database.php';

$user = current_user();
$church_id = $user['church_id']; // Church of the logged-in staff

// --- FILTERS ---
$status_filter = $_GET['status'] ?? '';
$name_filter   = $_GET['name'] ?? '';
$church_filter = $_GET['church'] ?? '';
$from_date     = $_GET['from_date'] ?? '';
$to_date       = $_GET['to_date'] ?? '';

// Fetch requests sent TO this church
$query = "
    SELECT sr.*, 
           c.church_name AS from_church_name,
           u.username AS sender_username
    FROM sacrament_requests sr
    LEFT JOIN churches c ON sr.sender_church_id = c.id
    LEFT JOIN users u ON sr.user_id = u.id
    WHERE sr.receiver_church_id = :church_id
";

$params = [':church_id' => $church_id];

if ($status_filter !== '') {
    $query .= " AND sr.status = :status";
    $params[':status'] = $status_filter;
}

if ($name_filter !== '') {
    $query .= " AND sr.full_name LIKE :name";
    $params[':name'] = "%$name_filter%";
}

if ($church_filter !== '') {
    $query .= " AND c.church_name LIKE :church";
    $params[':church'] = "%$church_filter%";
}

if ($from_date !== '' && $to_date !== '') {
    $query .= " AND DATE(sr.created_at) BETWEEN :from_date AND :to_date";
    $params[':from_date'] = $from_date;
    $params[':to_date'] = $to_date;
}

$query .= " ORDER BY sr.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../../../includes/header.php';
?>

<h1 class="mb-4">Incoming Requests (From Other Churches)</h1>

<!-- POP-UP ALERT -->
<?php if(isset($_GET['success'])): ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    let msg = "";
    <?php if($_GET['success'] === 'approved'): ?>
        msg = "Request approved successfully!";
    <?php elseif($_GET['success'] === 'rejected'): ?>
        msg = "Request rejected successfully!";
    <?php endif; ?>
    if(msg) alert(msg);
});
</script>
<?php endif; ?>

<!-- FILTER BAR -->
<div class="card p-3 mb-4 theme-t2">
    <form method="GET" class="row g-2">
        <div class="col-md-2">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">All</option>
                <option value="pending"   <?= $status_filter=='pending'?'selected':'' ?>>Pending</option>
                <option value="approved"  <?= $status_filter=='approved'?'selected':'' ?>>Approved</option>
                <option value="rejected"  <?= $status_filter=='rejected'?'selected':'' ?>>Rejected</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($name_filter) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Sender Church</label>
            <input type="text" name="church" class="form-control" value="<?= htmlspecialchars($church_filter) ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label">From Date</label>
            <input type="date" name="from_date" class="form-control" value="<?= $from_date ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label">To Date</label>
            <input type="date" name="to_date" class="form-control" value="<?= $to_date ?>">
        </div>
        <div class="col-12 mt-3">
            <button class="btn btn-primary"><i class="bi bi-funnel"></i> Apply Filters</button>
            <a href="incoming_requests.php" class="btn btn-secondary">Reset</a>
        </div>
    </form>
</div>

<!-- TABLE -->
<table class="table table-dark table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Sacrament</th>
            <th>Sender Church</th>
            <th>Sender Staff</th>
            <th>Purpose</th>
            <th>Witness</th>
            <th>Remarks</th>
            <th>Status</th>
            <th>Sent At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($requests as $i => $r): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($r['full_name']) ?></td>
            <td><?= htmlspecialchars($r['sacrament_type']) ?></td>
            <td><?= htmlspecialchars($r['from_church_name'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($r['sender_username'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($r['purpose']) ?></td>
            <td><?= htmlspecialchars($r['witness']) ?></td>
            <td><?= htmlspecialchars($r['remarks']) ?></td>
            <td>
                <?php if ($r['status'] == 'pending'): ?>
                    <span class="badge bg-warning text-dark">Pending</span>
                <?php elseif ($r['status'] == 'approved'): ?>
                    <span class="badge bg-success">Approved</span>
                <?php else: ?>
                    <span class="badge bg-danger">Rejected</span>
                <?php endif; ?>
            </td>
            <td><?= date('M d, Y H:i', strtotime($r['created_at'])) ?></td>
            <td>
                <?php if($r['status'] == 'pending'): ?>
                <div class="btn-group">
                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal<?= $r['id'] ?>">
                        <i class="bi bi-eye"></i> View
                    </button>
                    <a href="approve_request.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-success"
                       onclick="return confirm('Approve this request?');">
                        <i class="bi bi-check2-circle"></i> Approve
                    </a>
                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal<?= $r['id'] ?>">
                        <i class="bi bi-x-circle"></i> Reject
                    </button>
                </div>
                <?php else: ?>
                    <button class="btn btn-sm btn-secondary" disabled>No Actions</button>
                <?php endif; ?>
            </td>
        </tr> 

        <!-- VIEW MODAL -->
        <div class="modal fade" id="viewModal<?= $r['id'] ?>">
            <div class="modal-dialog modal-lg">
                <div class="modal-content theme-t2 p-3">
                    <h4>Request Details</h4>
                    <hr>
                    <p><strong>Name:</strong> <?= htmlspecialchars($r['full_name']) ?></p>
                    <p><strong>Sacrament:</strong> <?= htmlspecialchars($r['sacrament_type']) ?></p>
                    <p><strong>Purpose:</strong> <?= htmlspecialchars($r['purpose']) ?></p>
                    <p><strong>Witness:</strong> <?= htmlspecialchars($r['witness']) ?></p>
                    <p><strong>Remarks:</strong></p>
                    <div class="p-2 bg-light rounded"><?= nl2br(htmlspecialchars($r['remarks'])) ?></div>
                    <?php if (!empty($r['file_path'])): ?>
                        <hr>
                        <iframe src="/csrms/uploads/<?= $r['file_path'] ?>" class="w-100" height="400"></iframe>
                    <?php endif; ?>
                    <?php if ($r['status'] == 'rejected' && !empty($r['reject_message'])): ?>
                        <hr>
                        <p><strong>Rejection Notes:</strong></p>
                        <div class="p-2 bg-danger rounded"><?= nl2br(htmlspecialchars($r['reject_message'])) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- REJECT MODAL -->
        <div class="modal fade" id="rejectModal<?= $r['id'] ?>">
            <div class="modal-dialog">
                <div class="modal-content theme-t2 p-3">
                    <h5>Reject Request</h5>
                    <hr>
                    <form action="reject_request.php" method="POST">
                        <input type="hidden" name="id" value="<?= $r['id'] ?>">
                        <div class="mb-3">
                            <label class="form-label">Rejection Notes / Message</label>
                            <textarea name="reject_message" class="form-control" required></textarea>
                        </div>
                        <button class="btn btn-danger">Submit Rejection</button>
                    </form>
                </div>
            </div>
        </div>

        <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../../../includes/footer.php'; ?>
