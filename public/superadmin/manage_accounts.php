<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('superadmin');
require_once __DIR__ . '/../../config/database.php';

$activePage = 'accounts';
include __DIR__ . '/../../includes/sidebar_superadmin.php';

// Fetch accounts with church name
$accounts = $pdo->query("
    SELECT u.*, c.church_name 
    FROM users u 
    LEFT JOIN churches c ON u.church_id = c.id
")->fetchAll(PDO::FETCH_ASSOC);

// Fetch churches for dropdown
$churches = $pdo->query("SELECT id, church_name FROM churches")->fetchAll(PDO::FETCH_ASSOC);

// Delete
if(isset($_GET['delete'])){
    $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_accounts.php?deleted=1");
    exit;
}

// Create new account
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['username'];
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $church_id = ($_POST['role'] === "superadmin") ? null : $_POST['church_id'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("
        INSERT INTO users (username, full_name, email, password, role, status, church_id, created_at) 
        VALUES (?, ?, ?, ?, ?, 'active', ?, NOW())
    ");
    $stmt->execute([$username, $full_name, $email, $password, $role, $church_id]);

    header("Location: manage_accounts.php?created=1");
    exit;
}
?>

<div id="page-content-wrapper" class="p-4">

<h1>Manage Accounts</h1>

<?php if(isset($_GET['created'])): ?>
<div class="alert alert-success">Account created successfully!</div>
<?php endif; ?>

<?php if(isset($_GET['deleted'])): ?>
<div class="alert alert-danger">Account deleted successfully!</div>
<?php endif; ?>

<?php if(isset($_GET['updated'])): ?>
<div class="alert alert-info">Account updated successfully!</div>
<?php endif; ?>

<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createModal">Create Account</button>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Church</th>
            <th>Status</th>
            <th width="180">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($accounts as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['username']) ?></td>
            <td><?= htmlspecialchars($u['full_name']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= ucfirst($u['role']) ?></td>
            <td><?= $u['church_name'] ?: "—" ?></td>
            <td><?= $u['status'] ?></td>
            <td>
                <a href="edit_account.php?id=<?= $u['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="manage_accounts.php?delete=<?= $u['id'] ?>" 
                   onclick="return confirm('Delete this account?')" 
                   class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</div>

<!-- CREATE ACCOUNT MODAL -->
<div class="modal fade" id="createModal">
<div class="modal-dialog">
<div class="modal-content">

<form method="POST">

    <div class="modal-header">
        <h5 class="modal-title">Create Account</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>

    <div class="modal-body">

        <div class="mb-2">
            <label>Username</label>
            <input type="text" name="username" required class="form-control">
        </div>

        <div class="mb-2">
            <label>Full Name</label>
            <input type="text" name="full_name" required class="form-control">
        </div>

        <div class="mb-2">
            <label>Email</label>
            <input type="email" name="email" required class="form-control">
        </div>

        <div class="mb-2">
            <label>Password</label>
            <input type="password" name="password" required minlength="6" class="form-control">
        </div>

        <div class="mb-2">
            <label>Role</label>
            <select name="role" id="roleSelect" class="form-select" required>
                <option value="admin">Admin</option>
                <option value="priest">Priest</option>
                <option value="staff">Staff</option>
                <option value="superadmin">Super Admin</option>
            </select>
        </div>

        <div class="mb-2" id="churchDropdown">
            <label>Church</label>
            <select name="church_id" class="form-select">
                <option value="">-- Select Church --</option>
                <?php foreach($churches as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= $c['church_name'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

    </div>

    <div class="modal-footer">
        <button class="btn btn-primary">Create</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
    </div>

</form>

</div>
</div>
</div>

<script>
// Hide church when role = superadmin
document.getElementById('roleSelect').addEventListener('change', function() {
    if (this.value === 'superadmin') {
        document.getElementById('churchDropdown').style.display = 'none';
    } else {
        document.getElementById('churchDropdown').style.display = 'block';
    }
});
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
