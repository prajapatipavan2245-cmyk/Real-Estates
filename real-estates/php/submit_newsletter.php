<?php
require_once 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Invalid request method.');
}

$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);

if (!$email) {
    sendResponse(false, 'Please provide a valid email address.');
}

try {
    $stmt = $db->prepare("
        INSERT INTO newsletter_subscribers (email, name) 
        VALUES (?, ?)
        ON DUPLICATE KEY UPDATE 
            name = VALUES(name),
            is_active = TRUE,
            subscribed_at = CURRENT_TIMESTAMP
    ");
    
    $stmt->execute([$email, $name]);
    
    sendResponse(true, 'Thank you for subscribing to our newsletter!');

} catch(PDOException $exception) {
    error_log("Newsletter subscription error: " . $exception->getMessage());
    sendResponse(false, 'Sorry, there was an error subscribing to our newsletter. Please try again.');
}
?>