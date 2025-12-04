<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('superadmin');
require_once __DIR__ . '/../../config/database.php';

$activePage = 'logs';
include __DIR__ . '/../../includes/sidebar_superadmin.php';

$logs = $pdo->query("SELECT * FROM system_logs ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div id="page-content-wrapper" class="w-100 p-4">
    <h1>System Logs</h1>
    <table class="table table-sm">
        <thead>
            <tr><th>ID</th><th>Admin ID</th><th>Action</th><th>Details</th><th>Date</th></tr>
        </thead>
        <tbody>
            <?php foreach($logs as $l): ?>
            <tr>
                <td><?= $l['id'] ?></td>
                <td><?= $l['admin_id'] ?></td>
                <td><?= htmlspecialchars($l['action']) ?></td>
                <td><?= htmlspecialchars($l['details']) ?></td>
                <td><?= $l['created_at'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
