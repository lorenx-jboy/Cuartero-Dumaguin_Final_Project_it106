<?php
// public/staff/account_settings.php
require_once __DIR__ . '/../../includes/auth.php';
require_role('staff');
include __DIR__ . '/../../includes/header.php';

$user = current_user();
$uid = $user['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $username   = trim($_POST['username'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $full_name  = trim($_POST['full_name'] ?? '');
    $church_id  = intval($_POST['church_id'] ?? 0);
    $change_pwd = !empty($_POST['password']);

    if ($username === '' || $email === '' || $full_name === '') {
        $error = "All fields except password are required.";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = :email AND id != :id LIMIT 1");
        $check->execute(['email' => $email, 'id' => $uid]);

        if ($check->fetch()) {
            $error = "Email already in use.";
        } else {
            if ($change_pwd) {
                $pwd = trim($_POST['password']);
                if (strlen($pwd) < 6) {
                    $error = "Password must be at least 6 characters.";
                } else {
                    $hash = password_hash($pwd, PASSWORD_DEFAULT);
                    $u = $conn->prepare("
                        UPDATE users SET
                            username = :username,
                            email = :email,
                            full_name = :full_name,
                            church_id = :church_id,
                            password = :pwd
                        WHERE id = :id
                    ");
                    $u->execute([
                        'username'  => $username,
                        'email'     => $email,
                        'full_name' => $full_name,
                        'church_id' => $church_id,
                        'pwd'       => $hash,
                        'id'        => $uid
                    ]);
                }
            } else {
                $u = $conn->prepare("
                    UPDATE users SET
                        username = :username,
                        email = :email,
                        full_name = :full_name,
                        church_id = :church_id
                    WHERE id = :id
                ");
                $u->execute([
                    'username'  => $username,
                    'email'     => $email,
                    'full_name' => $full_name,
                    'church_id' => $church_id,
                    'id'        => $uid
                ]);
            }

            $fresh = find_user_by_id($uid);
            set_user_session($fresh);
            $_SESSION['success'] = "Account updated successfully.";
            header("Location: account_settings.php");
            exit();
        }
    }
}
?>

<style>
    .settings-card {
        background: #0d1b3e6e;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 0 12px rgba(21, 73, 169, 0.08);
    }
    .settings-label {
        font-weight: 600;
        margin-bottom: 6px;
    }
</style>

<div class="container mt-4">

    <h1 class="mb-4"><i class="bi bi-gear me-2"></i> Account Settings</h1>
    <p class="text-muted mb-4">Update your personal information and password below.</p>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="settings-card">

        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>">

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="settings-label">Full Name</label>
                    <input name="full_name" class="form-control"
                        value="<?= htmlspecialchars($user['full_name'] ?? '') ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="settings-label">Username</label>
                    <input name="username" class="form-control"
                        value="<?= htmlspecialchars($user['username'] ?? '') ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="settings-label">Email</label>
                    <input type="email" name="email" class="form-control"
                        value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="settings-label">Church ID</label>
                    <input type="number" name="church_id" class="form-control"
                        value="<?= htmlspecialchars($user['church_id'] ?? 0) ?>" required>
                </div>

                <div class="col-12">
                    <label class="settings-label">New Password (optional)</label>
                    <input type="password" name="password" class="form-control"
                        placeholder="Leave empty to keep current password">
                </div>
            </div>

            <div class="text-end mt-4">
                <button class="btn btn-primary px-4">
                    <i class="bi bi-check-circle me-1"></i> Save Changes
                </button>
            </div>
        </form>

    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
