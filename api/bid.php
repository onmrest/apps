<?php
/**
 * API: Handle bid submissions
 */
require_once dirname(__DIR__) . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../bid.php');
    exit;
}

$token       = $_POST['csrf_token']    ?? '';
$carId       = (int)($_POST['car_id'] ?? 0);
$name        = trim($_POST['bidder_name']  ?? '');
$phone       = trim($_POST['bidder_phone'] ?? '');
$bidderEmail = trim($_POST['bidder_email'] ?? '');
$bidAmount   = (float)($_POST['bid_amount'] ?? 0);
$notes       = trim($_POST['notes'] ?? '');

if (!verifyCsrf($token)) {
    header('Location: ../bid.php?id=' . $carId . '&error=csrf');
    exit;
}

if (!$carId || !$name || !$phone || $bidAmount <= 0) {
    header('Location: ../bid.php?id=' . $carId . '&error=validation');
    exit;
}

// Verify car exists and is for bidding
$stmt = getDB()->prepare("SELECT * FROM cars WHERE id = ? AND category IN ('bid','all') AND status = 'active'");
$stmt->execute([$carId]);
$car = $stmt->fetch();

if (!$car) {
    header('Location: ../bid.php?error=notfound');
    exit;
}

// Check minimum bid
$minBid = $car['starting_price'];
$highBid = (float)getDB()->prepare("SELECT MAX(bid_amount) FROM bids WHERE car_id = ? AND status != 'rejected'")->execute([$carId]) ?: 0;
if ($bidAmount < $minBid || $bidAmount <= $highBid) {
    header('Location: ../bid.php?id=' . $carId . '&error=lowbid');
    exit;
}

// Sanitize
$name        = mb_substr($name, 0, 100);
$phone       = mb_substr($phone, 0, 30);
$bidderEmail = filter_var($bidderEmail, FILTER_SANITIZE_EMAIL);
$notes       = mb_substr($notes, 0, 500);

try {
    $stmt = getDB()->prepare("
        INSERT INTO bids (car_id, bidder_name, bidder_phone, bidder_email, bid_amount, notes, status)
        VALUES (?, ?, ?, ?, ?, ?, 'pending')
    ");
    $stmt->execute([$carId, $name, $phone, $bidderEmail, $bidAmount, $notes]);

    header('Location: ../bid.php?id=' . $carId . '&success=1');
} catch (Exception $e) {
    header('Location: ../bid.php?id=' . $carId . '&error=db');
}
exit;
