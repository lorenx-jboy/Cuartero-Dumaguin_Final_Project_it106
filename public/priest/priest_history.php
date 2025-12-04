<?php
require_once "../../config/database.php";
require_once "../../includes/auth.php";
require_role('priest');

$priest = current_user();
$priest_id = $priest['id'];
$church_id = $priest['church_id'];

// Fetch all approved or rejected records handled by this priest
$stmt = $pdo->prepare("
    SELECT sr.*, u.full_name AS staff_name
    FROM sacrament_records sr
    LEFT JOIN users u ON sr.staff_id = u.id
    WHERE sr.priest_id = ?
      AND sr.church_id = ?
      AND sr.priest_approval IN ('approved', 'rejected')
    ORDER BY sr.sent_to_priest_at DESC
");
$stmt->execute([$priest_id, $church_id]);
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../../includes/priest_sidebar.php';
?>

<div class="container mt-4">
    <h3>Priest Approval History</h3>
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Full Name</th>
                <th>Sacrament</th>
                <th>Staff</th>
                <th>Status</th>
                <th>Remarks</th>
                <th>Sent At</th>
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
                        <?php
                        $status_colors = [
                            'approved' => 'success',
                            'rejected' => 'danger'
                        ];
                        ?>
                        <span class="badge bg-<?= $status_colors[$r['priest_approval']] ?? 'secondary' ?>">
                            <?= ucfirst($r['priest_approval']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if(!empty($r['priest_remarks'])): ?>
                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#remarksModal<?= $r['id'] ?>">
                                View
                            </button>

                            <!-- Modal -->
                            <div class="modal fade" id="remarksModal<?= $r['id'] ?>" tabindex="-1" aria-labelledby="remarksLabel<?= $r['id'] ?>" aria-hidden="true">
                              <div class="modal-dialog">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="remarksLabel<?= $r['id'] ?>">Priest Remarks</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                  <div class="modal-body">
                                    <?= nl2br(htmlspecialchars($r['priest_remarks'])) ?>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                  </div>
                                </div>
                              </div>
                            </div>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><?= !empty($r['sent_to_priest_at']) ? date('M d, Y H:i', strtotime($r['sent_to_priest_at'])) : '-' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
