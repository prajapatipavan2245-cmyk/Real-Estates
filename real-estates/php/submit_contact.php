<?php
require_once 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Invalid request method.');
}

// Get form data
$name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
$project_type = filter_input(INPUT_POST, 'project_type', FILTER_SANITIZE_STRING);
$message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);

// Validation
if (empty($name) || empty($email) || empty($phone)) {
    sendResponse(false, 'Please fill all required fields.');
}

if (!$email) {
    sendResponse(false, 'Please provide a valid email address.');
}

try {
    // Insert into database
    $stmt = $db->prepare("
        INSERT INTO contacts (name, email, phone, project_type, message, ip_address, user_agent) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([
        $name,
        $email,
        $phone,
        $project_type,
        $message,
        $_SERVER['REMOTE_ADDR'],
        $_SERVER['HTTP_USER_AGENT']
    ]);

    // Send email notification (you can implement this later)
    // $this->sendContactEmail($name, $email, $phone, $project_type, $message);

    sendResponse(true, 'Thank you for your inquiry! We will contact you soon.', [
        'contact_id' => $db->lastInsertId()
    ]);

} catch(PDOException $exception) {
    error_log("Contact submission error: " . $exception->getMessage());
    sendResponse(false, 'Sorry, there was an error submitting your inquiry. Please try again.');
}
?>