<?php
require_once "../../includes/auth.php";
require_role('priest'); // or staff if needed

if (!isset($_GET['file'])) {
    die("No file specified.");
}

$filename = basename($_GET['file']); // sanitize filename
$filepath = __DIR__ . "/../../uploads/$filename";

if (!file_exists($filepath)) {
    die("File does not exist.");
}

// Force browser to download
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($filepath));
readfile($filepath);
exit;
