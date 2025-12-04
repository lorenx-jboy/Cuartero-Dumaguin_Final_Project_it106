<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

require_role('superadmin');

/* ✅ HANDLE POST FIRST — BEFORE ANY HTML OUTPUT */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $church_id = $_POST['church_id'] ?? null;
    $priest_id = $_POST['priest_id'] ?? null;

    if ($church_id && $priest_id) {
        $stmt = $pdo->prepare("UPDATE churches SET priest_id = ? WHERE id = ?");
        $stmt->execute([$priest_id, $church_id]);
    }

    header("Location: assign_priest.php?success=1");
    exit;
}

/* ✅ FETCH DATA AFTER POST */
$churches = $pdo->query("
    SELECT c.id, c.church_name, u.full_name AS priest_name
    FROM churches c
    LEFT JOIN users u ON c.priest_id = u.id
")->fetchAll(PDO::FETCH_ASSOC);

$priests = $pdo->query("
    SELECT id, full_name 
    FROM users 
    WHERE role = 'priest' AND status = 'active'
")->fetchAll(PDO::FETCH_ASSOC);

/* ✅ SIDEBAR AFTER ALL HEADER OPERATIONS */
$activePage = 'assign';
include __DIR__ . '/../../includes/sidebar_superadmin.php';
?>

<div id="page-content-wrapper" class="w-100 p-4">
    <h1>Assign Priest to Church</h1>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Priest assigned successfully!</div>
    <?php endif; ?>

    <form method="POST" class="mb-4">
        <div class="mb-3">
            <label class="form-label">Church</label>
            <select name="church_id" class="form-select" required>
                <option value="">-- Select Church --</option>
                <?php foreach ($churches as $c): ?>
                    <option value="<?= $c['id'] ?>">
                        <?= htmlspecialchars($c['church_name']) ?> 
                        (Current: <?= htmlspecialchars($c['priest_name'] ?? 'None') ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Priest</label>
            <select name="priest_id" class="form-select" required>
                <option value="">-- Select Priest --</option>
                <?php foreach ($priests as $p): ?>
                    <option value="<?= $p['id'] ?>">
                        <?= htmlspecialchars($p['full_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button class="btn btn-primary">Assign Priest</button>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
