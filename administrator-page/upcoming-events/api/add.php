<?php
require_once '../../../global-library/database.php';
header('Content-Type: application/json');
session_start();

try {

    if (empty($_SESSION['user_id'])) {
        throw new Exception('Unauthorized');
    }

    $eventTitle = trim($_POST['eventTitle'] ?? '');
    $eventDate  = trim($_POST['eventDate'] ?? '');

    if (!$eventTitle || !$eventDate) {
        throw new Exception('Required fields missing');
    }

    $stmt = $conn->prepare("
        INSERT INTO upcomingevents (eventTitle, eventDate, dateAdded)
        VALUES (?, ?, NOW())
    ");

    $stmt->execute([$eventTitle, $eventDate]);

    echo json_encode([
        'success' => true,
        'message' => 'Event added successfully'
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
