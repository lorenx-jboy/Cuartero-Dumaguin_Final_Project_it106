<?php
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_role('priest');

// Logged priest info
$priest = current_user();
$priest_id = $priest['id'];
$church_id = $priest['church_id'];

// Count total requests
$total_requests = $pdo->prepare("SELECT COUNT(*) FROM sacrament_requests WHERE receiver_church_id = :cid");
$total_requests->execute([':cid' => $church_id]);
$total_requests = $total_requests->fetchColumn();

// Count pending requests
$pending_requests = $pdo->prepare("SELECT COUNT(*) FROM sacrament_requests WHERE receiver_church_id = :cid AND status = 'pending'");
$pending_requests->execute([':cid' => $church_id]);
$pending_requests = $pending_requests->fetchColumn();

// Count approved
$approved_requests = $pdo->prepare("SELECT COUNT(*) FROM sacrament_requests WHERE receiver_church_id = :cid AND status = 'approved'");
$approved_requests->execute([':cid' => $church_id]);
$approved_requests = $approved_requests->fetchColumn();

// Fetch recent 10 requests
$recent = $pdo->prepare("
    SELECT sr.*, u.full_name AS staff_name
    FROM sacrament_requests sr
    LEFT JOIN users u ON sr.staff_id = u.id
    WHERE sr.receiver_church_id = :cid
    ORDER BY sr.created_at DESC LIMIT 10
");
$recent->execute([':cid' => $church_id]);
$recent_records = $recent->fetchAll(PDO::FETCH_ASSOC);


include __DIR__ . '/../../includes/priest_sidebar.php';
?>

<style>
.card-hover:hover {
    transform: translateY(-5px);
    transition: .3s;
}
</style>

<div class="container mt-4">

    <h2 class="fw-bold mb-4">📖 Priest Dashboard</h2>

    <div class="row g-3">

        <!-- TOTAL REQUESTS -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 card-hover">
                <div class="card-body text-center">
                    <h5 class="text-secondary">Total Requests</h5>
                    <h2 class="fw-bold text-primary"><?= $total_requests ?></h2>
                </div>
            </div>
        </div>

        <!-- PENDING -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 card-hover">
                <div class="card-body text-center">
                    <h5 class="text-secondary">Pending Approval</h5>
                    <h2 class="fw-bold text-warning"><?= $pending_requests ?></h2>
                </div>
            </div>
        </div>

        <!-- APPROVED -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 card-hover">
                <div class="card-body text-center">
                    <h5 class="text-secondary">Approved Records</h5>
                    <h2 class="fw-bold text-success"><?= $approved_requests ?></h2>
                </div>
            </div>
        </div>

    </div>

    <!-- RECENT REQUESTS -->
    <div class="card mt-4 shadow-sm border-0">
        <div class="card-header bg-primary text-white fw-bold">
            Recent Sacrament Requests
        </div>
        <div class="card-body p-0">
            <table class="table table-striped m-0">
                <thead class="table-light">
                    <tr>
                        <th>Full Name</th>
                        <th>Sacrament</th>
                        <th>Staff Sender</th>
                        <th>Status</th>
                        <th>Date Requested</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($recent_records) === 0): ?>
                        <tr><td colspan="6" class="text-center p-3">No records found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($recent_records as $r): ?>
                            <tr>
                                <td><?= htmlspecialchars($r['full_name']) ?></td>
                                <td><?= htmlspecialchars($r['sacrament_type']) ?></td>
                                <td><?= htmlspecialchars($r['staff_name'] ?? 'N/A') ?></td>
                                <td>
                                    <?php
                                        if ($r['status'] === 'pending') echo '<span class="badge bg-warning">Pending</span>';
                                        elseif ($r['status'] === 'approved') echo '<span class="badge bg-success">Approved</span>';
                                        elseif ($r['status'] === 'declined') echo '<span class="badge bg-danger">Declined</span>';
                                        else echo '<span class="badge bg-secondary">'.htmlspecialchars($r['status']).'</span>';
                                    ?>
                                </td>
                                <td><?= date("M d, Y", strtotime($r['created_at'])) ?></td>
                                <td>
                                    <a href="priest_review.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-primary mb-1 w-100">View</a>
                                    <?php if ($r['status'] === 'pending'): ?>
                                        <a href="priest_approve.php?id=<?= $r['id'] ?>&action=approve" class="btn btn-sm btn-success mb-1 w-100">Approve</a>
                                        <a href="priest_approve.php?id=<?= $r['id'] ?>&action=decline" class="btn btn-sm btn-danger w-100">Decline</a>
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

<?php include __DIR__ . '/../../includes/footer.php'; ?>
