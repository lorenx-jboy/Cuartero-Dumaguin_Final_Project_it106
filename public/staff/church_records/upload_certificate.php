<?php
require_once __DIR__ . '/../../../includes/auth.php';
require_role('staff');

$id = $_GET['id'] ?? null;
if(!$id) exit('Record not specified.');

// Fetch record assigned to this staff
$staff_id = $_SESSION['user']['id'];
$stmt = $conn->prepare("SELECT * FROM sacrament_records WHERE id=:id AND staff_id=:staff");
$stmt->execute([':id'=>$id, ':staff'=>$staff_id]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$record) exit('Record not found or not assigned to you.');

$message = '';
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['certificate_file'])){
    $file = $_FILES['certificate_file'];
    $allowed = ['pdf','jpg','jpeg','png','docx'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if(in_array($ext, $allowed) && $file['size'] < 50*1024*1024){ // 50MB
        $new_name = 'certificate_'.$id.'_'.time().'.'.$ext;
        $upload_path = __DIR__ . '/uploads/'.$new_name;

        if(!is_dir(__DIR__ . '/uploads')) mkdir(__DIR__ . '/uploads', 0755, true);

        if(move_uploaded_file($file['tmp_name'], $upload_path)){
            $stmt = $conn->prepare("UPDATE sacrament_records SET certificate_file=:file WHERE id=:id");
            $stmt->execute([':file'=>$new_name, ':id'=>$id]);
            $message = 'File uploaded successfully!';
        } else {
            $message = 'Failed to move uploaded file.';
        }
    } else {
        $message = 'Invalid file type or file too large (max 50MB).';
    }

}

include __DIR__ . '/../../../includes/header.php';
?>


<a href="javascript:history.back()" class="btn btn-secondary mb-3">
    <i class="bi bi-arrow-left-circle me-1"></i> Back
</a>

<h1>Upload Certificate</h1>
<?php if($message): ?>
    <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Select Certificate File (PDF, JPG, PNG)</label>
        <input type="file" name="certificate_file" class="form-control" required>
    </div>
    <button class="btn btn-primary">Upload</button>
</form>

<?php include __DIR__ . '/../../../includes/footer.php'; ?>
