<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION["User_Id"])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

require 'vendor/autoload.php';
\Stripe\Stripe::setApiKey('sk_test_51RKr1v4IkwIvLOGgZFnhdCxdk0IlbCXeuTIu4m3xF2A8hiejV4ITV7cIoA2ZX5aifmuSTBIoVHOLSIROoRxJCdup003gy1UFhI');

$input = json_decode(file_get_contents('php://input'), true);
$amount = isset($input['amount']) ? intval(floatval($input['amount']) * 100) : 0;

if ($amount <= 0) {
    echo json_encode(['error' => 'Invalid amount']);
    exit();
}

try {
    $paymentIntent = \Stripe\PaymentIntent::create([
        'amount' => $amount,
        'currency' => 'usd'
    ]);
    echo json_encode(['clientSecret' => $paymentIntent->client_secret]);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
