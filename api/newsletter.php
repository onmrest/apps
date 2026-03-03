<?php
/**
 * API: Handle newsletter subscription
 */
require_once dirname(__DIR__) . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$token = $_POST['csrf_token'] ?? '';
$email = trim($_POST['email'] ?? '');

if (!verifyCsrf($token) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    // Return JSON for AJAX or redirect
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'بيانات غير صحيحة']);
        exit;
    }
    header('Location: ../index.php');
    exit;
}

$email = filter_var($email, FILTER_SANITIZE_EMAIL);

try {
    $stmt = getDB()->prepare("INSERT OR IGNORE INTO newsletter (email) VALUES (?)");
    $stmt->execute([$email]);

    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'تم الاشتراك بنجاح!']);
        exit;
    }
} catch (Exception $e) {
    // ignore duplicate
}

$referer = $_SERVER['HTTP_REFERER'] ?? '../index.php';
// Make sure referer is on same domain
if (strpos($referer, $_SERVER['HTTP_HOST'] ?? '') === false) {
    $referer = '../index.php';
}
header('Location: ' . $referer);
exit;
