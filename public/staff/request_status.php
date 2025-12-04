<?php
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_role('staff');

$user = current_user();
$staff_id = $user['id'] ?? null;

if (!$staff_id) die("Unable to identify logged-in staff.");

$stmt = $pdo->prepare("
    SELECT r.*, u.full_name AS priest_name, c.church_name
    FROM sacrament_requests r
    LEFT JOIN users u ON r.priest_id = u.id
    LEFT JOIN churches c ON r.church_id = c.id
    WHERE r.user_id = :staff_id
    ORDER BY r.id DESC
");
$stmt->execute([':staff_id' => $staff_id]);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h1 class="mb-4">My Certificate Requests</h1>

    <?php if (empty($requests)): ?>
        <p>You have not submitted any requests yet.</p>
    <?php else: ?>
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>#</th>
                            <th>Church</th>
                            <th>Full Name</th>
                            <th>Sacrament</th>
                            <th>Purpose</th>
                            <th>Status</th>
                            <th>Approved By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $r): 
                            // safe values / fallbacks
                            $id = $r['id'];
                            $church_name = $r['church_name'] ?? '-';
                            $full_name = $r['full_name'] ?? '-';
                            $sacrament = $r['sacrament_type'] ?? '-';
                            $purpose = $r['purpose'] ?? '-';
                            $status = $r['status'] ?? 'pending';
                            $priest_name = $r['priest_name'] ?? '-';
                            // message fallback: message (if older code) or remarks (sacrament_requests uses remarks)
                            $message = trim($r['message'] ?? $r['remarks'] ?? '');
                            // reject message fallback (column name in DB is reject_message)
                            $reject_message = trim($r['reject_message'] ?? '');
                            // timestamps: use updated_at or created_at as fallback
                            $processed_at = '';
                            if ($status === 'approved' || $status === 'rejected') {
                                $processed_at = !empty($r['updated_at']) ? $r['updated_at'] : (!empty($r['created_at']) ? $r['created_at'] : '');
                            }
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($id) ?></td>
                            <td><?= htmlspecialchars($church_name) ?></td>
                            <td><?= htmlspecialchars($full_name) ?></td>
                            <td><?= htmlspecialchars($sacrament) ?></td>
                            <td><?= htmlspecialchars($purpose) ?></td>

                            <td>
                                <?php
                                    if ($status === 'pending') {
                                        echo "<span class='badge bg-warning'>Pending</span>";
                                    } elseif ($status === 'approved') {
                                        echo "<span class='badge bg-success'>Approved</span>";
                                    } else {
                                        echo "<span class='badge bg-danger'>Rejected</span>";
                                    }
                                ?>
                            </td>

                            <td><?= htmlspecialchars($priest_name) ?></td>

                            <td>
                                <button class="btn btn-sm btn-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#viewModal<?= $id ?>">
                                    View
                                </button>
                            </td>
                        </tr>

                        <!-- VIEW MODAL -->
                        <div class="modal fade" id="viewModal<?= $id ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content theme-t2 p-4">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Request Details (#<?= htmlspecialchars($id) ?>)</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-2">
                                                <strong>Full Name</strong>
                                                <div class="text-muted"><?= htmlspecialchars($full_name) ?></div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <strong>Sacrament</strong>
                                                <div class="text-muted"><?= htmlspecialchars($sacrament) ?></div>
                                            </div>

                                            <div class="col-md-6 mb-2">
                                                <strong>Purpose</strong>
                                                <div class="text-muted"><?= nl2br(htmlspecialchars($purpose)) ?></div>
                                            </div>

                                            <div class="col-md-6 mb-2">
                                                <strong>Requested Church</strong>
                                                <div class="text-muted"><?= htmlspecialchars($church_name) ?></div>
                                            </div>

                                            <div class="col-md-6 mb-2">
                                                <strong>Status</strong>
                                                <div class="text-muted">
                                                    <?php if ($status === 'pending'): ?>
                                                        <span class="badge bg-warning">Pending</span>
                                                    <?php elseif ($status === 'approved'): ?>
                                                        <span class="badge bg-success">Approved</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">Rejected</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <div class="col-md-6 mb-2">
                                                <strong>Processed By (Priest)</strong>
                                                <div class="text-muted"><?= htmlspecialchars($priest_name) ?></div>
                                            </div>

                                            <?php if (!empty($processed_at)): ?>
                                            <div class="col-md-6 mb-2">
                                                <strong>Processed At</strong>
                                                <div class="text-muted"><?= date("M d, Y H:i", strtotime($processed_at)) ?></div>
                                            </div>
                                            <?php endif; ?>
                                        </div>

                                        <hr>

                                        <p><strong>Staff Message / Notes</strong></p>
                                        <div class="p-2 bg-light rounded mb-3 text-break">
                                            <?= nl2br(htmlspecialchars($message ?: '-')) ?>
                                        </div>

                                        <?php if ($status === 'rejected' && $reject_message !== ''): ?>
                                            <p><strong>Rejection Notes from Receiving Church</strong></p>
                                            <div class="p-2 bg-danger rounded mb-3 text-break">
                                                <?= nl2br(htmlspecialchars($reject_message)) ?>
                                            </div>
                                        <?php endif; ?>

                                        <?php
                                            // If there's an attached file column name in sacrament_requests (e.g. certificate_file),
                                            // show a link to preview/download if present. We check both possible names just in case.
                                            $file_col = $r['certificate_file'] ?? ($r['file_path'] ?? '');
                                            if (!empty($file_col)):
                                                // compute public path (adjust if your uploads path differs)
                                                $file_url = '/csrms/uploads/' . rawurlencode($file_col);
                                        ?>
                                            <p><strong>Attached File</strong></p>
                                            <div class="mb-3">
                                                <a class="btn btn-sm btn-info" href="<?= $file_url ?>" target="_blank">View</a>
                                                <a class="btn btn-sm btn-success" href="<?= $file_url ?>" download>Download</a>
                                            </div>
                                        <?php else: ?>
                                            <p><strong>Attached File:</strong> <span class="text-muted">No file uploaded.</span></p>
                                        <?php endif; ?>

                                    </div>

                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- end modal -->

                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
