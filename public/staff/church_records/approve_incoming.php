<?php
require_once __DIR__ . '/../../../config/database.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_POST['request_id']) || empty($_POST['request_id'])) {
        die("Invalid Request ID");
    }

    $request_id = $_POST['request_id'];
    $receiver_id = $_SESSION['user_id'];  // Staff/Priest user ID
    $response_message = $_POST['response_message'] ?? '';

    // Update request
    $sql = "
        UPDATE other_church_requests
        SET 
            status = 'approved',
            response_message = :response_message,
            date_responded = NOW(),
            responded_by = :receiver_id
        WHERE id = :request_id
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':response_message' => $response_message,
        ':receiver_id' => $receiver_id,
        ':request_id' => $request_id
    ]);

    // Redirect balik sa incoming requests
    header("Location: incoming_requests.php?success=approved");
    exit;
}
?>
