<?php
// Contact Form Processing Script
header('Content-Type: application/json');

// Load email configuration
require_once 'config/email-config.php';
$your_email = CONTACT_EMAIL;

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get form data
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$project_type = trim($_POST['project-type'] ?? '');
$location = trim($_POST['location'] ?? '');
$message = trim($_POST['message'] ?? '');
$newsletter = isset($_POST['newsletter']) ? 'Yes' : 'No';

// Validate required fields
if (empty($name) || empty($email) || empty($message)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Name, email, and message are required']);
    exit;
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid email address']);
    exit;
}

// Prepare email content
$subject = "New Contact Form Submission - " . COMPANY_NAME;
$email_content = "
New contact form submission received:

Name: {$name}
Email: {$email}
Phone: {$phone}
Project Type: {$project_type}
Location: {$location}
Newsletter Subscription: {$newsletter}

Message:
{$message}

---
This email was sent from your website contact form.
";

// Email headers
$headers = [
    'From: ' . $email,
    'Reply-To: ' . $email,
    'X-Mailer: PHP/' . phpversion(),
    'Content-Type: text/plain; charset=UTF-8'
];

// Send email
$mail_sent = mail($your_email, $subject, $email_content, implode("\r\n", $headers));

if ($mail_sent) {
    // Send confirmation email to user
    $user_subject = "Thank you for contacting " . COMPANY_NAME;
    $user_content = "
Dear {$name},

Thank you for contacting " . COMPANY_NAME . ". We have received your message and will get back to you within 24 hours.

Your message details:
Project Type: {$project_type}
Location: {$location}

We look forward to helping you with your tile installation project!

Best regards,
The " . COMPANY_NAME . " Team

---
" . COMPANY_NAME . "
Professional Tile Installation Services
";

    $user_headers = [
        'From: ' . $your_email,
        'Reply-To: ' . $your_email,
        'X-Mailer: PHP/' . phpversion(),
        'Content-Type: text/plain; charset=UTF-8'
    ];

    mail($email, $user_subject, $user_content, implode("\r\n", $user_headers));

    echo json_encode([
        'success' => true, 
        'message' => 'Thank you! Your message has been sent successfully. We will get back to you within 24 hours.'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'Sorry, there was an error sending your message. Please try again or contact us directly.'
    ]);
}
?>
