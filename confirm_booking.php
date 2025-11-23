<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION["User_Id"]) || !isset($_SESSION['pending_booking'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION["User_Id"];
$booking = $_SESSION['pending_booking'];
$villa_id = $booking['villa_id'];
$arrival = $booking['arrival'];
$departure = $booking['departure'];

$conn = mysqli_connect('localhost:3307', 'root', '', 'project_villa');
if (!$conn) {
    echo json_encode(['error' => 'DB connection failed']);
    exit();
}

// Insert booking into the simplified order_table
$stmt = $conn->prepare("INSERT INTO order_table (Arrival_Date, Departure_Date, User_Id, Villa_Id) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssii", $arrival, $departure, $user_id, $villa_id);

if ($stmt->execute()) {
    unset($_SESSION['pending_booking']); // Clear pending booking
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['error' => 'Booking failed: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
