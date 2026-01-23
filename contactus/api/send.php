<?php
require_once '../../global-library/database.php';
require_once '../../global-library/email-helper.php';

header('Content-Type: application/json');

try {

    // ===============================
    // INPUT VALIDATION
    // ===============================
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Invalid request method");
    }

    // ===============================
    // INPUTS
    // ===============================
    $full_name     = trim($_POST['full_name'] ?? '');
    $email_address = trim($_POST['email_address'] ?? '');
    $phone_number  = trim($_POST['phone_number'] ?? '');
    $message       = trim($_POST['message'] ?? '');

    // ===============================
    // VALIDATION
    // ===============================
    if (empty($full_name)) {
        throw new Exception("Full name is required");
    }

    if (empty($email_address)) {
        throw new Exception("Email address is required");
    }

    if (!filter_var($email_address, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Please enter a valid email address");
    }

    if (empty($message)) {
        throw new Exception("Message is required");
    }

    // ===============================
    // DATABASE INSERT
    // ===============================
    $dateSubmitted = date('Y-m-d H:i:s');

    $conn->beginTransaction();

    $stmt = $conn->prepare("
        INSERT INTO tbl_inquire (
            full_name,
            email_address,
            phone_number,
            message
        )
        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([
        $full_name,
        $email_address,
        $phone_number ?: null,
        $message
    ]);

    $inquiryId = $conn->lastInsertId();

    $conn->commit();

    // ===============================
    // SEND EMAIL CONFIRMATION
    // ===============================
    $emailTemplate = getInquiryEmailTemplate(
        $full_name,
        $email_address,
        $phone_number,
        $message,
        $inquiryId
    );

    $emailResult = sendEmail(
        $email_address,
        $full_name,
        "Thank You for Contacting Schools Division of Silay City",
        $emailTemplate
    );

    // ===============================
    // SUCCESS RESPONSE
    // ===============================
    echo json_encode([
        "success" => true,
        "message" => "Thank you for contacting Schools Division of Silay City. Your message has been received and a confirmation email has been sent to " . $email_address,
        "data" => [
            "inquiry_id" => $inquiryId,
            "email_sent" => $emailResult['success'],
            "email_message" => $emailResult['message']
        ]
    ]);

} catch (Exception $e) {

    if (isset($conn) && $conn->inTransaction()) {
        $conn->rollBack();
    }

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
?>