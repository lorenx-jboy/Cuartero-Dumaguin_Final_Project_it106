<?php
session_start();
require_once '../config/database.php'; // PDO connection

$errors = [];
$success = "";

// Preserve form data
$form_data = [
    'full_name' => '',
    'church_name' => '',
    'location' => '',
    'username' => '',
    'email' => ''
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $form_data['full_name']     = trim($_POST['full_name'] ?? '');
    $form_data['church_name']   = trim($_POST['church_name'] ?? '');
    $form_data['location']= trim($_POST['location'] ?? '');
    $form_data['username']      = trim($_POST['username'] ?? '');
    $form_data['email']         = trim($_POST['email'] ?? '');
    $password                    = $_POST['password'] ?? '';
    $confirm_password            = $_POST['confirm_password'] ?? '';
    $role                        = 'user';

    // Validation
    if (!$form_data['full_name'] || !$form_data['church_name'] || !$form_data['location'] || !$form_data['username'] || !$form_data['email'] || !$password || !$confirm_password) {
        $errors[] = "Please fill all required fields.";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    } else {
        // Check email uniqueness
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$form_data['email']]);
        if ($stmt->rowCount() > 0) {
            $errors[] = "Email is already registered.";
        } else {
            // Insert church first (if new)
            // Fixed
            $stmt = $pdo->prepare("INSERT INTO churches (church_name, location) VALUES (?, ?)");
            $stmt->execute([$form_data['church_name'], $form_data['location']]); // note: variable name ok ra

            $church_id = $pdo->lastInsertId();

            // Insert user with full_name and church_id
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("
                INSERT INTO users (username, full_name, email, password, role, church_id) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $form_data['username'], 
                $form_data['full_name'], 
                $form_data['email'], 
                $hashed_password, 
                $role, 
                $church_id
            ]);

            $user_id = $pdo->lastInsertId();

            $success = "Registration successful! Please login.";
            $_SESSION['success'] = $success;
            header("Location: login.php");
            exit;
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color:#fff; font-family: 'Segoe UI', sans-serif; }
.register-card { max-width:500px; margin:60px auto; padding:30px; border-radius:12px; border:2px solid #FFD700; box-shadow:0 0 15px rgba(255,215,0,0.5);}
.register-card h2 { text-align:center; color:#FFD700; margin-bottom:25px; font-weight:700;}
.form-control { border:1px solid #FFD700; }
.form-control:focus { border-color:#e6c200; box-shadow:0 0 5px #FFD700;}
.btn-primary { background-color:#FFD700; border-color:#FFD700; color:#fff; font-weight:600; width:100%; }
.btn-primary:hover { background-color:#e6c200; border-color:#e6c200; }
.alert-danger { background-color:#ffe6b3; color:#b36b00; border-color:#FFD700;}
.alert-success { background-color:#fff4cc; color:#996600; border-color:#FFD700;}
a { color:#FFD700; } a:hover { color:#e6c200; text-decoration:none; }
.form-text { font-size:0.9rem; text-align:center; color:#FFD700;}
</style>
</head>
<body>

<div class="register-card">
    <h2>Register</h2>

    <?php if(!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach($errors as $err) echo "<p class='mb-0'>{$err}</p>"; ?>
        </div>
    <?php endif; ?>

    <?php if(!empty($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" class="form-control" name="full_name" value="<?php echo htmlspecialchars($form_data['full_name']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Church Name</label>
            <input type="text" class="form-control" name="church_name" value="<?php echo htmlspecialchars($form_data['church_name']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Church Address / Location</label>
            <input type="text" class="form-control" name="location" value="<?php echo htmlspecialchars($form_data['location']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($form_data['username']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($form_data['email']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" class="form-control" name="confirm_password" required>
        </div>
        <button type="submit" class="btn btn-primary">Register</button>
    </form>

    <p class="form-text mt-3">Already have an account? <a href="login.php">Login here</a></p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
