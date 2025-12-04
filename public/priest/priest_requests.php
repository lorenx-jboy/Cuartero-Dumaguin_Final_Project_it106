<?php
require_once "../../config/database.php";
require_once "../../includes/auth.php";
require_role('priest');

$priest = current_user();
$priest_id = $priest['id'];
$church_id = $priest['church_id'];

// Fetch all pending records for this priest
$stmt = $pdo->prepare("
    SELECT sr.*, u.full_name AS staff_name
    FROM sacrament_records sr
    LEFT JOIN users u ON sr.staff_id = u.id
    WHERE sr.church_id = ?
      AND sr.priest_id = ?
      AND sr.priest_approval = 'pending'
    ORDER BY sr.sent_to_priest_at DESC
");
$stmt->execute([$church_id, $priest_id]);
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../../includes/priest_sidebar.php';
?>

<div class="container mt-4">
    <h3>Pending Priest Approvals</h3>
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Full Name</th>
                <th>Sacrament</th>
                <th>Staff</th>
                <th>File</th>
                <th>Sent At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($records as $i => $r): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($r['full_name']) ?></td>
                    <td><?= htmlspecialchars($r['sacrament_type']) ?></td>
                    <td><?= htmlspecialchars($r['staff_name'] ?? '-') ?></td>
                    <td>
                        <?php if(!empty($r['certificate_file'])): ?>
                            <a href="download_file.php?file=<?= urlencode($r['certificate_file']) ?>" class="btn btn-sm btn-success">Download</a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><?= !empty($r['sent_to_priest_at']) ? date('M d, Y H:i', strtotime($r['sent_to_priest_at'])) : '-' ?></td>
                    <td>
                        <!-- View whole information + file -->
                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal<?= $r['id'] ?>">View</button>
                        <a href="approve_record.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-primary">Approve</a>
                        <a href="reject_record.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-danger">Reject</a>

                        <!-- Modal -->
                        <div class="modal fade" id="viewModal<?= $r['id'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Record Details</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>Full Name:</strong> <?= htmlspecialchars($r['full_name']) ?></p>
                                        <p><strong>Date of Birth:</strong> <?= htmlspecialchars($r['date_of_birth']) ?></p>
                                        <p><strong>Place of Birth:</strong> <?= htmlspecialchars($r['place_of_birth']) ?></p>
                                        <p><strong>Father's Name:</strong> <?= htmlspecialchars($r['father_name']) ?></p>
                                        <p><strong>Mother's Name:</strong> <?= htmlspecialchars($r['mother_name']) ?></p>
                                        <p><strong>Sacrament Type:</strong> <?= htmlspecialchars($r['sacrament_type']) ?></p>
                                        <p><strong>Purpose:</strong> <?= htmlspecialchars($r['purpose']) ?></p>
                                        <p><strong>Witness:</strong> <?= htmlspecialchars($r['witness']) ?></p>
                                        <p><strong>Sent By:</strong> <?= htmlspecialchars($r['staff_name'] ?? '-') ?></p>

                                        <?php if(!empty($r['certificate_file'])): ?>
                                            <p><strong>Certificate File:</strong> 
                                                <a href="download_file.php?file=<?= urlencode($r['certificate_file']) ?>" target="_blank" class="btn btn-sm btn-info">View File</a>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
