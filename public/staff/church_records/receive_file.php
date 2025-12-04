<?php
require_once __DIR__ . '/../../../includes/auth.php';
require_role('staff');

$user = current_user();
$staff_church_id = $user['church_id'] ?? null;

// Fetch all records sent TO this church
$sql = "SELECT o.*, u.full_name AS sender_name, c.church_name AS from_church_name
        FROM other_church_records o
        LEFT JOIN users u ON o.from_staff = u.id
        LEFT JOIN churches c ON o.from_church_id = c.id
        WHERE o.to_church_id = :church_id
        ORDER BY o.sent_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([':church_id' => $staff_church_id]);
$received_records = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../../../includes/header.php';
?>

<h1>Received Records</h1>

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
            <th>From Church</th>
            <th>Message</th>
            <th>File</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($received_records as $i => $r): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($r['full_name']) ?></td>
            <td><?= htmlspecialchars($r['sacrament_type']) ?></td>
            <td><?= !empty($r['date_of_birth']) ? date('M d, Y', strtotime($r['date_of_birth'])) : '-' ?></td>
            <td><?= htmlspecialchars($r['father_name'] ?? '-') ?></td>
            <td><?= htmlspecialchars($r['mother_name'] ?? '-') ?></td>
            <td><?= htmlspecialchars($r['witness'] ?? '-') ?></td>
            <td><?= htmlspecialchars($r['from_church_name']) ?></td>
            <td><?= htmlspecialchars($r['message'] ?? '-') ?></td>
            <td>
                <?php if(!empty($r['certificate_file']) && file_exists(__DIR__ . '/uploads/' . $r['certificate_file'])): ?>
                    <a href="/csrms/public/staff/church_records/uploads/<?= htmlspecialchars($r['certificate_file']) ?>" target="_blank" class="btn btn-sm btn-info mb-1">View</a>
                    <a href="/csrms/public/staff/church_records/uploads/<?= htmlspecialchars($r['certificate_file']) ?>" download class="btn btn-sm btn-success mb-1">Download</a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
            <td>
                <?php
                $status_colors = [
                    'pending' => 'warning',
                    'approved' => 'success',
                    'rejected' => 'danger'
                ];
                $color = $status_colors[$r['status']] ?? 'secondary';
                ?>
                <span class="badge bg-<?= $color ?>"><?= ucfirst($r['status']) ?></span>
            </td>
            <td>
                <?php if($r['status'] === 'pending'): ?>
                    <a href="update_receive_status.php?id=<?= $r['id'] ?>&action=view" class="btn btn-sm btn-info mb-1">View</a>
                    <a href="update_receive_status.php?id=<?= $r['id'] ?>&action=approved" class="btn btn-sm btn-success mb-1">Mark Received</a>
                    <!-- Reject button triggers modal -->
                    <button class="btn btn-sm btn-danger mb-1" data-bs-toggle="modal" data-bs-target="#rejectModal<?= $r['id'] ?>">Reject</button>

                    <!-- REJECT MODAL -->
                    <div class="modal fade" id="rejectModal<?= $r['id'] ?>" tabindex="-1">
                      <div class="modal-dialog">
                        <form method="POST" action="update_receive_status.php?action=reject" onsubmit="return confirm('Are you sure you want to reject this record?');">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title text-danger">Reject Record</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                              <input type="hidden" name="id" value="<?= $r['id'] ?>">
                              <div class="mb-3">
                                  <label>Rejection Notes / Message</label>
                                  <textarea name="reject_message" class="form-control" rows="3" required></textarea>
                              </div>
                            </div>
                            <div class="modal-footer">
                              <button type="submit" class="btn btn-danger">Reject</button>
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                          </div>
                        </form>
                      </div>
                    </div>
                <?php else: ?>
                    <style>
                        .action{
                            color:white;
                        }
                    </style>
                    <span class="action" class="text-muted">No Actions</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php include __DIR__ . '/../../../includes/footer.php'; ?>
