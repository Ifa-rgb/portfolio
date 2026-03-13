<?php
/**
 * Contact Form Handler
 */

require_once 'config.php';
require_once 'database.php';
require_once 'functions.php';

header('Content-Type: application/json');

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Get and sanitize input
$name = sanitize($_POST['name'] ?? '');
$email = sanitize($_POST['email'] ?? '');
$subject = sanitize($_POST['subject'] ?? '');
$message = sanitize($_POST['message'] ?? '');

// Validate input
$errors = [];

if(empty($name)) {
    $errors[] = 'Name is required';
} elseif(strlen($name) < 2 || strlen($name) > 50) {
    $errors[] = 'Name must be between 2 and 50 characters';
}

if(empty($email)) {
    $errors[] = 'Email is required';
} elseif(!validateEmail($email)) {
    $errors[] = 'Invalid email format';
}

if(empty($subject)) {
    $errors[] = 'Subject is required';
} elseif(strlen($subject) < 3 || strlen($subject) > 100) {
    $errors[] = 'Subject must be between 3 and 100 characters';
}

if(empty($message)) {
    $errors[] = 'Message is required';
} elseif(strlen($message) < 10 || strlen($message) > 5000) {
    $errors[] = 'Message must be between 10 and 5000 characters';
}

// Honeypot for spam prevention
if(!empty($_POST['website']) || !empty($_POST['url'])) {
    echo json_encode(['success' => false, 'message' => 'Spam detected']);
    exit();
}

// Rate limiting
session_start();
$ip = $_SERVER['REMOTE_ADDR'];
$time = time();

if(isset($_SESSION['last_message_time']) && ($time - $_SESSION['last_message_time'] < 60)) {
    echo json_encode(['success' => false, 'message' => 'Please wait 1 minute before sending another message']);
    exit();
}

if(!empty($errors)) {
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit();
}

// Save to database
$data = [
    'name' => $name,
    'email' => $email,
    'subject' => $subject,
    'message' => $message
];

if(saveMessage($data)) {
    $_SESSION['last_message_time'] = $time;
    
    // Send email notification to admin
    $to = ADMIN_EMAIL;
    $emailSubject = "New Contact Form Message: $subject";
    $emailMessage = "Name: $name\nEmail: $email\n\nMessage:\n$message";
    $headers = "From: $email";
    
    mail($to, $emailSubject, $emailMessage, $headers);
    
    echo json_encode(['success' => true, 'message' => 'Message sent successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error sending message. Please try again.']);
}
?>
