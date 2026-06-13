<?php
include 'db.php';
header('Content-Type: application/json');

$email = isset($_POST['email']) ? $mysqli->real_escape_string(trim($_POST['email'])) : '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
    exit;
}

$checkQuery = $mysqli->query("SELECT id FROM newsletter_subscribers WHERE email = '$email'");
if ($checkQuery->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'You are already subscribed!']);
    exit;
}

$insertQuery = "INSERT INTO newsletter_subscribers (email) VALUES ('$email')";
if ($mysqli->query($insertQuery)) {
    echo json_encode(['success' => true, 'message' => 'Subscribed successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to subscribe. Please try again later.']);
}
