<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../../config/database.php';

$current_user = current_user();
$church_id = $current_user['church_id'];

// ------------------------------
// COUNT PRIESTS
// ------------------------------
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM priests p
    INNER JOIN users u ON p.user_id = u.id
    WHERE p.church_id = ?
");
$stmt->execute([$church_id]);
$total_priests = $stmt->fetchColumn();

// ------------------------------
// COUNT STAFF
// ------------------------------
$stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = 'staff' AND church_id = ?");
$stmt->execute([$church_id]);
$total_staff = $stmt->fetchColumn();

// ------------------------------
// COUNT PENDING
// ------------------------------
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM sacrament_records
    WHERE church_id = ? AND church_approval = 'pending'
");
$stmt->execute([$church_id]);
$pending_records = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', sans-serif;
        }
        .content-area {
            margin-left: 260px; 
            padding: 20px;
        }
        .card-stats {
            border-radius: 12px;
            transition: transform 0.2s;
        }
        .card-stats:hover {
            transform: scale(1.05);
        }
        .stat-icon {
            font-size: 2.5rem;
        }
    </style>
</head>
<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content-area">
    <div class="container-fluid">

        <div class="text-center mb-4">
            <h2>Welcome, <?= htmlspecialchars($current_user['full_name']) ?> (Admin)</h2>
            <p class="text-muted">Church ID: <?= htmlspecialchars($church_id) ?></p>
        </div>

        <!-- Dashboard Stats -->
        <div class="row g-4 mb-5">

            <div class="col-md-4">
                <div class="card shadow-sm card-stats text-center p-4 bg-light">
                    <i class="bi bi-person-badge-fill text-primary stat-icon"></i>
                    <h4 class="mt-2"><?= $total_priests ?></h4>
                    <p class="mb-0">Priests</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm card-stats text-center p-4 bg-light">
                    <i class="bi bi-people-fill text-success stat-icon"></i>
                    <h4 class="mt-2"><?= $total_staff ?></h4>
                    <p class="mb-0">Staff Members</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm card-stats text-center p-4 bg-light">
                    <i class="bi bi-clock-history text-warning stat-icon"></i>
                    <h4 class="mt-2"><?= $pending_records ?></h4>
                    <p class="mb-0">Pending Records</p>
                </div>
            </div>

        </div>

    </div>
</div>

</body>
</html>
