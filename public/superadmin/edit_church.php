<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('superadmin');
require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: manage_churches.php');
    exit;
}

$church_id   = intval($_POST['id'] ?? 0);
$church_name = trim($_POST['church_name'] ?? '');
$location    = trim($_POST['location'] ?? '');
$priest_id   = !empty($_POST['priest_id']) ? intval($_POST['priest_id']) : null;

if ($church_id <= 0 || $church_name === '' || $location === '') {
    $_SESSION['error'] = "Invalid input.";
    header('Location: manage_churches.php');
    exit;
}

// Update church
$stmt = $pdo->prepare("UPDATE churches SET church_name = ?, location = ?, priest_id = ? WHERE id = ?");
$stmt->execute([$church_name, $location, $priest_id, $church_id]);

$_SESSION['success'] = "Church updated successfully.";
header('Location: manage_churches.php');
exit;
