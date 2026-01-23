<?php
require_once '../../../global-library/database.php';
header('Content-Type: application/json');

try {

    /* ===============================
       FETCH SINGLE (EDIT MODAL)
    =============================== */
    if (!empty($_GET['id'])) {

        $id = (int) $_GET['id'];

        $stmt = $conn->prepare("
            SELECT
                eId,
                eventTitle,
                eventDate,
                dateAdded
            FROM upcomingevents
            WHERE eId = ?
            LIMIT 1
        ");

        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => (bool) $data,
            'data'    => $data
        ]);
        exit;
    }

    /* ===============================
       FETCH ALL (TABLE)
    =============================== */
    $stmt = $conn->prepare("
        SELECT
            eId,
            eventTitle,
            eventDate,
            dateAdded
        FROM upcomingevents
        ORDER BY 
            COALESCE(eventDate, dateAdded) DESC
    ");

    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data'    => $rows
    ]);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>