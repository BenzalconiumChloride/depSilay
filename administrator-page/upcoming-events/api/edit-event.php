<?php
require_once '../../../global-library/database.php';
header('Content-Type: application/json');
session_start();

try {

    if (empty($_SESSION['user_id'])) {
        throw new Exception('Unauthorized');
    }

    // ✅ MUST MATCH JS
    $id = (int)($_POST['eId'] ?? 0);
    if ($id <= 0) {
        throw new Exception('Invalid ID');
    }

    $eventTitle = trim($_POST['eventTitle'] ?? '');
    $eventDate  = trim($_POST['eventDate'] ?? '');

    if (!$eventTitle || !$eventDate) {
        throw new Exception('Required fields missing');
    }

    $stmt = $conn->prepare("
        UPDATE upcomingevents
        SET
            eventTitle = ?,
            eventDate  = ?
        WHERE eId = ?
    ");

    $stmt->execute([
        $eventTitle,
        $eventDate,
        $id
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Event updated successfully'
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>