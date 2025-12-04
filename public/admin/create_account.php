<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('admin'); 
require_once __DIR__ . '/../../config/database.php';

$admin = current_user();
$admin_church_id = $admin['church_id'];
$message = "";
$is_superadmin = ($admin['role'] === 'superadmin');

// ------------------------------
// Fetch churches ONLY IF superadmin
// ------------------------------
if ($is_superadmin) {
    $stmt = $pdo->prepare("SELECT id, church_name FROM churches ORDER BY church_name ASC");
    $stmt->execute();
    $churches = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// ------------------------------
// Handle Account Creation
// ------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // If admin creates → force same church
    $church_id = $is_superadmin ? $_POST['church_id'] : $admin_church_id;

    // Insert account
    $stmt = $pdo->prepare("
        INSERT INTO users (username, full_name, email, password, role, church_id)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$username, $full_name, $email, $password, $role, $church_id]);

    $new_user_id = $pdo->lastInsertId();

    // If priest, add priest record
    if ($role === 'priest') {
        $addPriest = $pdo->prepare("INSERT INTO priests (user_id, church_id) VALUES (?, ?)");
        $addPriest->execute([$new_user_id, $church_id]);
    }

    $message = "Account created successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Account</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body { background: #f5f7fa; font-family: 'Segoe UI'; }
        .content-area { margin-left: 260px; padding: 25px; }
    </style>
</head>
<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content-area">

    <div class="container-fluid">
        <h3 class="mb-4"><i class="bi bi-person-plus-fill me-2"></i>Create Account</h3>

        <?php if ($message): ?>
            <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="card p-4 shadow-sm">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="">-- Select Role --</option>
                        <option value="staff">Staff</option>
                        <option value="priest">Priest</option>
                       
                    </select>
                </div>

                <!-- CHURCH SELECTION -->
                <?php if ($is_superadmin): ?>
                    <!-- Superadmin: choose any church -->
                    <div class="mb-3">
                        <label class="form-label">Church</label>
                        <select name="church_id" class="form-select" required>
                            <?php foreach ($churches as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['church_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                <?php else: ?>
                    <!-- Admin: fixed church -->
                    <input type="hidden" name="church_id" value="<?= $admin_church_id ?>">
                    <div class="mb-3">
                        <label class="form-label">Church</label>
                        <input type="text" class="form-control" value="Your Church Only" disabled>
                    </div>
                <?php endif; ?>

                <button class="btn btn-primary w-100">Create Account</button>
            </form>

        </div>
    </div>

</div>

</body>
</html>
