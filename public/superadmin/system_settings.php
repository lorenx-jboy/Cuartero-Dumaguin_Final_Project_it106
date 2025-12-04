<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('superadmin');
$activePage = 'settings';
include __DIR__ . '/../../includes/sidebar_superadmin.php';
?>

<div id="page-content-wrapper" class="w-100 p-4">
    <h1>System Settings</h1>
    <p>Here you can configure global system settings. (Placeholder)</p>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
