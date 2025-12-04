<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('superadmin');
require_once __DIR__ . '/../../config/database.php';

$activePage = 'dashboard';
$superadmin = current_user();

// Include sidebar
include __DIR__ . '/../../includes/sidebar_superadmin.php';

// Fetch stats safely
try {
    $total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
} catch (PDOException $e) {
    $total_users = 0;
}

try {
    $total_churches = $pdo->query("SELECT COUNT(*) FROM churches")->fetchColumn();
} catch (PDOException $e) {
    $total_churches = 0;
}

try {
    $total_records = $pdo->query("SELECT COUNT(*) FROM sacrament_records")->fetchColumn();
} catch (PDOException $e) {
    $total_records = 0;
}
?>

<div id="page-content-wrapper" class="w-100 p-4">

    <h1 class="mb-4">SuperAdmin Dashboard</h1>
    <p>Welcome, <strong><?= htmlspecialchars($superadmin['username']) ?></strong>!</p>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card p-3 text-center shadow-sm" style="background: rgba(255,215,0,0.1); border:1px solid #FFD700; border-radius:12px;">
                <h5>Total Users</h5>
                <h2><?= $total_users ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 text-center shadow-sm" style="background: rgba(0,123,255,0.1); border:1px solid #007bff; border-radius:12px;">
                <h5>Total Churches</h5>
                <h2><?= $total_churches ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 text-center shadow-sm" style="background: rgba(40,167,69,0.1); border:1px solid #28a745; border-radius:12px;">
                <h5>Total Records</h5>
                <h2><?= $total_records ?></h2>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
