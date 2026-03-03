<?php
/**
 * API: Handle contact form submissions
 */
require_once dirname(__DIR__) . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../contact.php');
    exit;
}

$token  = $_POST['csrf_token'] ?? '';
$name   = trim($_POST['name'] ?? '');
$phone  = trim($_POST['phone'] ?? '');
$email  = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? 'استفسار عام');
$message = trim($_POST['message'] ?? '');
$carId  = (int)($_POST['car_id'] ?? 0);

// Validate CSRF
if (!verifyCsrf($token)) {
    $redirect = $carId > 0 ? '../buy.php?id=' . $carId . '&error=csrf' : '../contact.php?error=csrf';
    header('Location: ' . $redirect);
    exit;
}

// Basic validation
if (!$name || !$phone || !$message) {
    $redirect = $carId > 0 ? '../buy.php?id=' . $carId . '&error=validation' : '../contact.php?error=validation';
    header('Location: ' . $redirect);
    exit;
}

// Sanitize
$name    = mb_substr($name, 0, 100);
$phone   = mb_substr($phone, 0, 30);
$email   = filter_var($email, FILTER_SANITIZE_EMAIL);
$subject = mb_substr($subject, 0, 200);
$message = mb_substr($message, 0, 2000);

try {
    $stmt = getDB()->prepare("
        INSERT INTO messages (name, phone, email, subject, message, car_id, status)
        VALUES (?, ?, ?, ?, ?, ?, 'new')
    ");
    $stmt->execute([$name, $phone, $email, $subject, $message, $carId ?: null]);

    // Determine redirect
    if ($carId > 0) {
        header('Location: ../buy.php?id=' . $carId . '&success=1');
    } else {
        header('Location: ../contact.php?success=1');
    }
} catch (Exception $e) {
    $redirect = $carId > 0 ? '../buy.php?id=' . $carId . '&error=db' : '../contact.php?error=db';
    header('Location: ' . $redirect);
}
exit;
