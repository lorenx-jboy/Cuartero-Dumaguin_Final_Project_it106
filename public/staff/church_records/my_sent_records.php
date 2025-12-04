<?php
require_once __DIR__ . '/../../../includes/auth.php';
require_role('staff');
require_once __DIR__ . '/../../../config/database.php';

$user = current_user();

// --- FILTERS ---
$status_filter = $_GET['status'] ?? '';
$name_filter   = $_GET['name'] ?? '';
$church_filter = $_GET['church'] ?? '';
$from_date     = $_GET['from_date'] ?? '';
$to_date       = $_GET['to_date'] ?? '';

// Fetch records sent by this staff
$query = "
    SELECT ocr.*, 
           c.church_name AS to_church_name
    FROM other_church_records ocr
    JOIN churches c ON ocr.to_church_id = c.id
    WHERE ocr.from_staff = :staff_id
";

$params = [':staff_id' => $user['id']];

// STATUS FILTER
if ($status_filter !== '') {

    // Allow filtering for approved (= received OR approved)
    if ($status_filter == 'approved') {
        $query .= " AND (ocr.status = 'received' OR ocr.status = 'approved')";
    } else {
        $query .= " AND ocr.status = :status";
        $params[':status'] = $status_filter;
    }
}

// FILTER: NAME
if ($name_filter !== '') {
    $query .= " AND ocr.full_name LIKE :name";
    $params[':name'] = "%$name_filter%";
}

// FILTER: CHURCH
if ($church_filter !== '') {
    $query .= " AND c.church_name LIKE :church";
    $params[':church'] = "%$church_filter%";
}

// FILTER: DATE RANGE
if ($from_date !== '' && $to_date !== '') {
    $query .= " AND DATE(ocr.sent_at) BETWEEN :from_date AND :to_date";
    $params[':from_date'] = $from_date;
    $params[':to_date'] = $to_date;
}

$query .= " ORDER BY ocr.sent_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../../../includes/header.php';
?>

<h1 class="mb-4">My Sent Records</h1>

<!-- POP-UP ALERT -->
<?php if(isset($_GET['success'])): ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    let msg = "";
    <?php if($_GET['success']=='removed'): ?>
        msg = "Request removed successfully!";
    <?php elseif($_GET['success']=='sent'): ?>
        msg = "Request sent successfully!";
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
            <option value="pending"  <?= ($status_filter=='pending' ? 'selected' : '') ?>>Pending</option>
            <option value="approved" <?= ($status_filter=='approved' ? 'selected' : '') ?>>Approved</option>
            <option value="rejected" <?= ($status_filter=='rejected' ? 'selected' : '') ?>>Rejected</option>
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label">Recipient Church</label>
        <input type="text" name="church" class="form-control" value="<?= htmlspecialchars($church_filter) ?>">
    </div>

    <div class="col-md-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($name_filter) ?>">
    </div>

    <div class="col-md-2">
        <label class="form-label">From Date</label>
        <input type="date" name="from_date" class="form-control" value="<?= htmlspecialchars($from_date) ?>">
    </div>

    <div class="col-md-2">
        <label class="form-label">To Date</label>
        <input type="date" name="to_date" class="form-control" value="<?= htmlspecialchars($to_date) ?>">
    </div>

    <div class="col-12 mt-3">
        <button class="btn btn-primary">
            <i class="bi bi-funnel"></i> Apply Filters
        </button>
        <a href="my_sent_records.php" class="btn btn-secondary">Reset</a>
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
            <th>To Church</th>
            <th>Status</th>
            <th>Sent At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>

        <?php foreach($requests as $i => $r): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($r['full_name']) ?></td>
            <td><?= htmlspecialchars($r['sacrament_type']) ?></td>
            <td><?= htmlspecialchars($r['to_church_name']) ?></td>

            <td>
                <?php if ($r['status'] == 'pending'): ?>
                    <span class="badge bg-warning text-dark">Pending</span>

                <?php elseif ($r['status'] == 'received' || $r['status'] == 'approved'): ?>
                    <span class="badge bg-success">Approved</span>

                <?php elseif ($r['status'] == 'rejected'): ?>
                    <span class="badge bg-danger">Rejected</span>

                <?php else: ?>
                    <span class="badge bg-secondary"><?= htmlspecialchars($r['status']) ?></span>
                <?php endif; ?>
            </td>

            <td><?= date("M d, Y H:i", strtotime($r['sent_at'])) ?></td>

            <td>
                <div class="dropdown">
                    <button class="btn btn-sm btn-primary dropdown-toggle" data-bs-toggle="dropdown">Actions</button>
                    <ul class="dropdown-menu">

                        <!-- VIEW -->
                        <li>
                            <button class="dropdown-item text-info"
                                data-bs-toggle="modal"
                                data-bs-target="#viewModal<?= $r['id'] ?>">
                                <i class="bi bi-eye"></i> View
                            </button>
                        </li>

                        <!-- REMOVE ONLY IF PENDING -->
                        <?php if($r['status']=='pending'): ?>
                        <li>
                            <a class="dropdown-item text-danger"
                               href="remove_request.php?id=<?= $r['id'] ?>"
                               onclick="return confirm('Are you sure you want to remove this request?');">
                               <i class="bi bi-trash"></i> Remove
                            </a>
                        </li>
                        <?php endif; ?>

                    </ul>
                </div>
            </td>
        </tr>

        <!-- VIEW MODAL -->
        <!-- VIEW MODAL -->
<div class="modal fade" id="viewModal<?= $r['id'] ?>">
    <div class="modal-dialog modal-lg">
        <div class="modal-content theme-t2 p-4">

            <h4 class="mb-3">Record Details</h4>
            <hr>

            <div class="row">
                <div class="col-md-6">
                    <p><strong>Full Name:</strong><br><?= htmlspecialchars($r['full_name']) ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Sacrament:</strong><br><?= htmlspecialchars($r['sacrament_type']) ?></p>
                </div>

                <div class="col-md-6">
                    <p><strong>Date of Birth:</strong><br><?= htmlspecialchars($r['date_of_birth']) ?></p>
                </div>

                <div class="col-md-6">
                    <p><strong>Witness:</strong><br><?= htmlspecialchars($r['witness']) ?></p>
                </div>

                <div class="col-md-6">
                    <p><strong>Father:</strong><br><?= htmlspecialchars($r['father_name']) ?></p>
                </div>

                <div class="col-md-6">
                    <p><strong>Mother:</strong><br><?= htmlspecialchars($r['mother_name']) ?></p>
                </div>

                <div class="col-md-6">
                    <p><strong>To Church:</strong><br><?= htmlspecialchars($r['to_church_name']) ?></p>
                </div>

                <div class="col-md-6">
                    <p><strong>Status:</strong><br>
                        <?php if ($r['status'] == 'pending'): ?>
                            <span class="badge bg-warning text-dark">Pending</span>
                        <?php elseif ($r['status'] == 'received' || $r['status'] == 'approved'): ?>
                            <span class="badge bg-success">Approved</span>
                        <?php elseif ($r['status'] == 'rejected'): ?>
                            <span class="badge bg-danger">Rejected</span>
                        <?php endif; ?>
                    </p>
                </div>

                <div class="col-md-6">
                    <p><strong>Sent At:</strong><br><?= date("M d, Y H:i", strtotime($r['sent_at'])) ?></p>
                </div>

                <?php if (!empty($r['received_at'])): ?>
                <div class="col-md-6">
                    <p><strong>Received/Approved At:</strong><br><?= date("M d, Y H:i", strtotime($r['received_at'])) ?></p>
                </div>
                <?php endif; ?>
            </div>

            <hr>

            <p><strong>Message:</strong></p>
            <div class="p-2 bg-light rounded mb-3"><?= nl2br(htmlspecialchars($r['message'])) ?></div>

            <?php if($r['status']=='rejected' && !empty($r['reject_message'])): ?>
                <p><strong>Rejection Notes:</strong></p>
                <div class="p-2 bg-danger rounded mb-3">
                    <?= nl2br(htmlspecialchars($r['reject_message'])) ?>
                </div>
            <?php endif; ?>

            <hr>

            <!-- FILE VIEWER -->
            <p><strong>Attached File:</strong></p>

            <?php if(!empty($r['certificate_file'])): ?>
                <iframe src="/csrms/uploads/<?= $r['certificate_file'] ?>"
                        class="w-100 mb-3"
                        height="450"></iframe>

                <a class="btn btn-success"
                   download
                   href="/csrms/uploads/<?= htmlspecialchars($r['certificate_file']) ?>">
                   <i class="bi bi-download"></i> Download File
                </a>
            <?php else: ?>
                <p>No file uploaded.</p>
            <?php endif; ?>

        </div>
    </div>
</div>


        <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../../../includes/footer.php'; ?>
