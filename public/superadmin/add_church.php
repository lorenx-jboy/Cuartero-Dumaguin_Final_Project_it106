<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('superadmin');
require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: manage_churches.php');
    exit;
}

$church_name = trim($_POST['church_name'] ?? '');
$location    = trim($_POST['location'] ?? '');
$priest_id   = !empty($_POST['priest_id']) ? intval($_POST['priest_id']) : null;

if ($church_name === '' || $location === '') {
    $_SESSION['error'] = "Church name and location are required.";
    header('Location: manage_churches.php');
    exit;
}

// Insert new church
$stmt = $pdo->prepare("INSERT INTO churches (church_name, location, priest_id, created_at) VALUES (?, ?, ?, NOW())");
$stmt->execute([$church_name, $location, $priest_id]);

$_SESSION['success'] = "Church added successfully.";
header('Location: manage_churches.php');
exit;
