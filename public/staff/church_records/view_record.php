<?php
require_once __DIR__ . '/../../../includes/auth.php'; // fixed path
require_role('staff');

$id = $_GET['id'] ?? null;
if(!$id) exit('Record not specified.');

// Fetch record
$stmt = $conn->prepare("SELECT * FROM sacrament_records WHERE id=:id");
$stmt->execute([':id'=>$id]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$record) exit('Record not found.');

include __DIR__ . '/../../../includes/header.php'; // fixed path
?>
<a href="javascript:history.back()" class="btn btn-secondary mb-3">
    <i class="bi bi-arrow-left-circle me-1"></i> Back
</a>

<h1>View Record</h1>

<ul class="list-group mb-3">
    <li class="list-group-item"><strong>Name:</strong> <?= htmlspecialchars($record['full_name']) ?></li>
    <li class="list-group-item"><strong>Sacrament:</strong> <?= $record['sacrament_type'] ?></li>
    <li class="list-group-item"><strong>Date of Birth:</strong> <?= $record['date_of_birth'] ?></li>
    <li class="list-group-item"><strong>Father:</strong> <?= htmlspecialchars($record['father_name']) ?></li>
    <li class="list-group-item"><strong>Mother:</strong> <?= htmlspecialchars($record['mother_name']) ?></li>
    <li class="list-group-item"><strong>Witness:</strong> <?= htmlspecialchars($record['witness']) ?></li>
    <li class="list-group-item"><strong>Status:</strong> <?= ucfirst($record['status']) ?></li>
   
</ul>

<a href="edit_record.php?id=<?= $record['id'] ?>" class="btn btn-warning">Edit Record</a>
<a href="generate_certificate.php?id=<?= $record['id'] ?>" class="btn btn-success">Generate Certificate</a>

<?php include __DIR__ . '/../../../includes/footer.php'; // fixed path ?>
