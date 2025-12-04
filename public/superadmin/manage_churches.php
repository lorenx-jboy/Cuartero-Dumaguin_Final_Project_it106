<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('superadmin');
require_once __DIR__ . '/../../config/database.php';

$activePage = 'churches';
include __DIR__ . '/../../includes/sidebar_superadmin.php';

// Fetch all churches
$churches = $pdo->query("
    SELECT c.id, c.church_name, c.location, u.full_name AS priest_name
    FROM churches c
    LEFT JOIN users u ON c.priest_id = u.id
    ORDER BY c.id DESC
")->fetchAll(PDO::FETCH_ASSOC);

// Fetch all priests for dropdowns
$priests = $pdo->query("SELECT id, full_name FROM users WHERE role='priest'")->fetchAll(PDO::FETCH_ASSOC);
?>

<div id="page-content-wrapper" class="w-100 p-4">
    <h1>Manage Churches</h1>

    <!-- ADD NEW CHURCH -->
    <div class="mb-3">
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addChurchModal">
            <i class="bi bi-plus-circle me-1"></i> Add New Church
        </button>
    </div>

    <!-- CHURCHES TABLE -->
    <table class="table table-hover table-sm">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Location</th>
                <th>Priest</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($churches as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= htmlspecialchars($c['church_name']) ?></td>
                <td><?= htmlspecialchars($c['location']) ?></td>
                <td><?= htmlspecialchars($c['priest_name']) ?></td>
                <td>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editChurchModal<?= $c['id'] ?>">Edit</button>
                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteChurchModal<?= $c['id'] ?>">Delete</button>
                </td>
            </tr>

            <!-- EDIT MODAL -->
            <div class="modal fade" id="editChurchModal<?= $c['id'] ?>" tabindex="-1">
                <div class="modal-dialog">
                    <form method="POST" action="edit_church.php">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Church</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                <div class="mb-2">
                                    <label>Name</label>
                                    <input type="text" name="church_name" class="form-control" value="<?= htmlspecialchars($c['church_name']) ?>" required>
                                </div>
                                <div class="mb-2">
                                    <label>Location</label>
                                    <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($c['location']) ?>" required>
                                </div>
                                <div class="mb-2">
                                    <label>Assign Priest (optional)</label>
                                    <select name="priest_id" class="form-select">
                                        <option value="">-- None --</option>
                                        <?php foreach($priests as $p): ?>
                                            <option value="<?= $p['id'] ?>" <?= $c['priest_name'] == $p['full_name'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($p['full_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">Save Changes</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- DELETE MODAL -->
            <div class="modal fade" id="deleteChurchModal<?= $c['id'] ?>" tabindex="-1">
                <div class="modal-dialog">
                    <form method="POST" action="delete_church.php">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title text-danger">Confirm Delete</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                Are you sure you want to delete <strong><?= htmlspecialchars($c['church_name']) ?></strong>?
                                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-danger">Delete</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- ADD NEW CHURCH MODAL -->
<div class="modal fade" id="addChurchModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="add_church.php">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Church</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label>Name</label>
                        <input type="text" name="church_name" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label>Location</label>
                        <input type="text" name="location" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label>Assign Priest (optional)</label>
                        <select name="priest_id" class="form-select">
                            <option value="">-- None --</option>
                            <?php foreach($priests as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['full_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Add Church</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
