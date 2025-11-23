<?php
require 'vendor/autoload.php'; // Ensure Stripe PHP SDK is installed
session_start();

// Set your Stripe Secret API Key
\Stripe\Stripe::setApiKey('sk_test_51RKr1v4IkwIvLOGgZFnhdCxdk0IlbCXeuTIu4m3xF2A8hiejV4ITV7cIoA2ZX5aifmuSTBIoVHOLSIROoRxJCdup003gy1UFhI'); // Replace with your Secret API Key

// Check if the villa ID is passed via GET
if (!isset($_GET['villa_id']) || !is_numeric($_GET['villa_id'])) {
    die("Invalid villa ID.");
}

$villa_id = (int)$_GET['villa_id'];

// Connect to the database to fetch the villa rate
$conn = new mysqli("localhost", "root", "", "project_villa");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$query = "SELECT villa_rate FROM villas WHERE villa_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $villa_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $villa = $result->fetch_assoc();
    $villa_rate = $villa['villa_rate']; // Assuming villa_rate is in your villa table
} else {
    die("Villa not found.");
}
$stmt->close();

// Now calculate the booking amount based on the arrival and departure date
$arrival = $_POST['arrival_date'];
$departure = $_POST['departure_date'];

$arrival_ts = strtotime($arrival);
$departure_ts = strtotime($departure);
$days = ($departure_ts - $arrival_ts) / (60 * 60 * 24); // Calculate number of days

// Calculate the total amount for the booking
$total_amount = $villa_rate * $days; // Total amount for the booking

// Create Payment Intent
$paymentIntent = \Stripe\PaymentIntent::create([
    'amount' => $total_amount * 100, // Amount in cents (Stripe requires it in cents)
    'currency' => 'usd', // Or your local currency like 'inr'
]);

// Return the client secret to the frontend for the next step
echo json_encode(['clientSecret' => $paymentIntent->client_secret, 'totalAmount' => $total_amount]);
?>
