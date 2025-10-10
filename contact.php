<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(['status'=>'error','message'=>'Only POST allowed']);
    exit;
}

// DB credentials
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'portfolio_db'; // তোমার তৈরি করা ডাটাবেসের নাম

// Connect
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(['status'=>'error','message'=>'DB connection failed']);
    exit;
}

// Get and sanitize
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

// Basic validation (optional)
if ($name === '' || $email === '' || $message === '') {
    echo json_encode(['status'=>'error','message'=>'Please fill required fields']);
    $conn->close();
    exit;
}

// Prepared statement to avoid SQL injection
$stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    echo json_encode(['status'=>'error','message'=>'Prepare failed: '.$conn->error]);
    $conn->close();
    exit;
}
$stmt->bind_param("ssss", $name, $email, $subject, $message);

if ($stmt->execute()) {
    echo json_encode(['status'=>'success']);
} else {
    echo json_encode(['status'=>'error','message'=>$stmt->error]);
}

$stmt->close();
$conn->close();
?>
