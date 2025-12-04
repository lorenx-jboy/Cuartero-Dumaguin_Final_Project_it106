<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('superadmin');
require_once __DIR__ . '/../../config/database.php';

$activePage = 'account';
include __DIR__ . '/../../includes/sidebar_superadmin.php';

$superadmin = current_user();
$errors = [];
$success = '';

// Generate CSRF token
$csrf_token = csrf_token();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (!$full_name || !$email) {
        $errors[] = "Full Name and Email are required.";
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$full_name, $email, $superadmin['id']]);

            // Refresh session
            $updated_user = find_user_by_id($superadmin['id']);
            set_user_session($updated_user);

            $success = "Account updated successfully!";
        } catch (Exception $e) {
            $errors[] = "Error updating account: " . $e->getMessage();
        }
    }
}
?>

<div id="page-content-wrapper" class="w-100 p-4">
    <h1>Account Settings</h1>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $err) echo "<p>$err</p>"; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

        <div class="mb-3">
            <label>Full Name</label>
            <input type="text" name="full_name" class="form-control" 
                   value="<?= htmlspecialchars($superadmin['full_name'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" 
                   value="<?= htmlspecialchars($superadmin['email'] ?? '') ?>" required>
        </div>

        <button class="btn btn-primary">Update Account</button>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
