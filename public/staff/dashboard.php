<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('staff');
require_once __DIR__ . '/../../config/database.php';

$staff = current_user();
$church_id = $staff['church_id'];

/* =======================================================
   FETCH CHURCH INFO
======================================================= */
$stmt = $pdo->prepare("
    SELECT church_name, location, contact_person, contact_number
    FROM churches
    WHERE id = ?
");
$stmt->execute([$church_id]);
$church = $stmt->fetch(PDO::FETCH_ASSOC);

/* =======================================================
   FETCH STATS
======================================================= */

// 1. Church Records Total
$stmt = $pdo->prepare("
    SELECT 
        COUNT(*) AS total_records,
        SUM(CASE WHEN sacrament_type='Baptism' THEN 1 ELSE 0 END) AS baptisms,
        SUM(CASE WHEN sacrament_type='Confirmation' THEN 1 ELSE 0 END) AS confirmations
    FROM sacrament_records
    WHERE church_id = :cid
");
$stmt->execute([':cid' => $church_id]);
$records_stats = $stmt->fetch(PDO::FETCH_ASSOC);

// 2. Pending Requests Received
$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM sacrament_requests
    WHERE receiver_church_id = :cid AND status = 'pending'
");
$stmt->execute([':cid' => $church_id]);
$pending_requests = $stmt->fetchColumn();

// 3. Recent Requests (last 7 days)
$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM sacrament_requests
    WHERE receiver_church_id = :cid AND created_at >= NOW() - INTERVAL 7 DAY
");
$stmt->execute([':cid' => $church_id]);
$recent_requests = $stmt->fetchColumn();

/* =======================================================
   MONTHLY CHART DATA
======================================================= */
$stmt = $pdo->prepare("
    SELECT 
        MONTH(created_at) AS month,
        SUM(CASE WHEN sacrament_type='Baptism' THEN 1 ELSE 0 END) AS baptisms,
        SUM(CASE WHEN sacrament_type='Confirmation' THEN 1 ELSE 0 END) AS confirmations
    FROM sacrament_records
    WHERE church_id = :cid AND YEAR(created_at) = YEAR(NOW())
    GROUP BY MONTH(created_at)
");
$stmt->execute([':cid' => $church_id]);
$chart_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$months = [];
$chart_baptism = [];
$chart_confirmation = [];
foreach ($chart_data as $row) {
    $months[] = date("M", mktime(0, 0, 0, $row['month'], 10));
    $chart_baptism[] = $row['baptisms'];
    $chart_confirmation[] = $row['confirmations'];
}

/* =======================================================
   LATEST 5 RECORDS
======================================================= */
$stmt = $pdo->prepare("
    SELECT full_name, sacrament_type, created_at 
    FROM sacrament_records
    WHERE church_id = :cid
    ORDER BY created_at DESC
    LIMIT 5
");
$stmt->execute([':cid' => $church_id]);
$latest_records = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =======================================================
   LATEST 5 REQUESTS RECEIVED
======================================================= */
$stmt = $pdo->prepare("
    SELECT full_name, sacrament_type, status, created_at 
    FROM sacrament_requests
    WHERE receiver_church_id = :cid
    ORDER BY created_at DESC
    LIMIT 5
");
$stmt->execute([':cid' => $church_id]);
$latest_requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../../includes/header.php';
?>

<h1 class="mb-3">Dashboard</h1>
<p>Welcome back, <strong><?= htmlspecialchars($staff['username']) ?></strong>!</p>

<!-- Church Info Card -->
<div class="card mb-4 p-3 theme-t2">
    <h5><?= htmlspecialchars($church['church_name'] ?? "Your Parish") ?></h5>
    <p><?= htmlspecialchars($church['location'] ?? "No location available.") ?></p>
    <div class="d-flex justify-content-between">
        <div>Phone<br><strong><?= htmlspecialchars($church['contact_number'] ?? "N/A") ?></strong></div>
        <div>Email<br><strong><?= htmlspecialchars($staff['email'] ?? "N/A") ?></strong></div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['icon'=>'bi-file-earmark-text-fill','label'=>'Total Records','value'=>$records_stats['total_records'],'color'=>'text-warning'],
        ['icon'=>'bi-droplet-fill','label'=>'Baptisms','value'=>$records_stats['baptisms'],'color'=>'text-info'],
        ['icon'=>'bi-bookmark-check-fill','label'=>'Confirmations','value'=>$records_stats['confirmations'],'color'=>'text-success'],
        ['icon'=>'bi-clock-fill','label'=>'Pending Requests','value'=>$pending_requests,'color'=>'text-danger'],
        ['icon'=>'bi-lightning-fill','label'=>'Recent Requests (7d)','value'=>$recent_requests,'color'=>'text-primary'],
    ];
    foreach($cards as $card):
    ?>
    <div class="col-md-3">
        <div class="card p-3 text-center theme-t2">
            <i class="bi <?= $card['icon']; ?> fs-2 <?= $card['color']; ?>"></i>
            <div><?= $card['label']; ?></div>
            <h3><?= $card['value']; ?></h3>
        </div>
    </div>
    <?php endforeach; ?>
</div>


<!-- Latest Records + Requests -->
<div class="row g-3">
    <!-- Latest Records -->
    <div class="col-md-6">
        <div class="card p-3 theme-t2">
            <h5>Latest Records</h5>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Sacrament</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($latest_records as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['full_name']) ?></td>
                        <td><?= htmlspecialchars($r['sacrament_type']) ?></td>
                        <td><?= date("M d, Y", strtotime($r['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Latest Requests -->
    <div class="col-md-6">
        <div class="card p-3 theme-t2">
            <h5>Latest Requests</h5>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Sacrament</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($latest_requests as $rq): ?>
                    <tr>
                        <td><?= htmlspecialchars($rq['full_name']) ?></td>
                        <td><?= htmlspecialchars($rq['sacrament_type']) ?></td>
                        <td><?= htmlspecialchars(ucfirst($rq['status'])) ?></td>
                        <td><?= date("M d, Y", strtotime($rq['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>



<?php include __DIR__ . '/../../includes/footer.php'; ?>
