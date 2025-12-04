<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('superadmin');
require_once __DIR__ . '/../../config/database.php';

if (!isset($_GET['id'])) {
    die("Invalid request.");
}

$id = $_GET['id'];

// Fetch data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) die("User not found.");

$activePage = 'accounts';
include __DIR__ . '/../../includes/sidebar_superadmin.php';

// UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    // If password is filled → update
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET full_name=?, email=?, role=?, password=? WHERE id=?");
        $stmt->execute([$full_name, $email, $role, $password, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET full_name=?, email=?, role=? WHERE id=?");
        $stmt->execute([$full_name, $email, $role, $id]);
    }

    header("Location: manage_accounts.php?updated=1");
    exit;
}
?>

<div id="page-content-wrapper" class="p-4">
    <h2>Edit Account</h2>

    <form method="POST" class="mt-3">

        <div class="mb-3">
            <label>Full Name</label>
            <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-select" required>
                <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                <option value="priest" <?= $user['role'] == 'priest' ? 'selected' : '' ?>>Priest</option>
                <option value="staff" <?= $user['role'] == 'staff' ? 'selected' : '' ?>>Staff</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Password (leave blank to keep current)</label>
            <input type="password" name="password" minlength="6" class="form-control">
        </div>

        <button class="btn btn-primary">Update Account</button>
        <a href="manage_accounts.php" class="btn btn-secondary">Cancel</a>

    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
