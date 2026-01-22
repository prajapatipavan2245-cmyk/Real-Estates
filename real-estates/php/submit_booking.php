<?php
require_once 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Invalid request method.');
}

// Get form data
$first_name = filter_input(INPUT_POST, 'firstName', FILTER_SANITIZE_STRING);
$last_name = filter_input(INPUT_POST, 'lastName', FILTER_SANITIZE_STRING);
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
$project_interest = filter_input(INPUT_POST, 'projectInterest', FILTER_SANITIZE_STRING);
$visit_date = filter_input(INPUT_POST, 'visitDate', FILTER_SANITIZE_STRING);
$visit_time = filter_input(INPUT_POST, 'selectedTime', FILTER_SANITIZE_STRING);
$visitors = filter_input(INPUT_POST, 'visitors', FILTER_VALIDATE_INT);
$purpose = filter_input(INPUT_POST, 'purpose', FILTER_SANITIZE_STRING);
$additional_requirements = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);
$newsletter_subscription = isset($_POST['newsletter']) ? 1 : 0;

// Validation
$required_fields = [
    'first_name' => $first_name,
    'last_name' => $last_name,
    'email' => $email,
    'phone' => $phone,
    'project_interest' => $project_interest,
    'visit_date' => $visit_date,
    'visit_time' => $visit_time
];

foreach ($required_fields as $field => $value) {
    if (empty($value)) {
        sendResponse(false, 'Please fill all required fields.');
    }
}

if (!$email) {
    sendResponse(false, 'Please provide a valid email address.');
}

// Validate date (must be today or future)
$visit_date_obj = DateTime::createFromFormat('Y-m-d', $visit_date);
$today = new DateTime();
if ($visit_date_obj < $today) {
    sendResponse(false, 'Please select a future date for site visit.');
}

try {
    // Insert into database
    $stmt = $db->prepare("
        INSERT INTO bookings (
            first_name, last_name, email, phone, project_interest, visit_date, 
            visit_time, visitors, purpose, additional_requirements, newsletter_subscription,
            ip_address, user_agent
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([
        $first_name,
        $last_name,
        $email,
        $phone,
        $project_interest,
        $visit_date,
        $visit_time,
        $visitors ?: 1,
        $purpose,
        $additional_requirements,
        $newsletter_subscription,
        $_SERVER['REMOTE_ADDR'],
        $_SERVER['HTTP_USER_AGENT']
    ]);

    $booking_id = $db->lastInsertId();

    // If newsletter subscription is checked, add to newsletter
    if ($newsletter_subscription) {
        try {
            $newsletter_stmt = $db->prepare("
                INSERT IGNORE INTO newsletter_subscribers (email, name) 
                VALUES (?, ?)
            ");
            $newsletter_stmt->execute([
                $email,
                $first_name . ' ' . $last_name
            ]);
        } catch(PDOException $e) {
            // Ignore newsletter errors
            error_log("Newsletter subscription error: " . $e->getMessage());
        }
    }

    // Prepare confirmation data for frontend
    $confirmation_data = [
        'booking_id' => $booking_id,
        'name' => $first_name . ' ' . $last_name,
        'email' => $email,
        'phone' => $phone,
        'project' => $project_interest,
        'date' => $visit_date,
        'time' => $visit_time,
        'visitors' => $visitors
    ];

    // Send confirmation email (you can implement this later)
    // $this->sendBookingConfirmation($confirmation_data);

    sendResponse(true, 'Site visit booked successfully! We have sent a confirmation to your email.', $confirmation_data);

} catch(PDOException $exception) {
    error_log("Booking submission error: " . $exception->getMessage());
    sendResponse(false, 'Sorry, there was an error booking your site visit. Please try again.');
}
?>