<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION["User_Id"])) {
    header("Location: loginpage.php");
    exit();
}

if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    die("Invalid order ID.");
}

$order_id = (int)$_GET['order_id'];
$user_id = $_SESSION["User_Id"];
$booking_details = [];

// Connect to the database
$conn = mysqli_connect('localhost:3307', 'root', '', 'project_villa');

// Check if the connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch the booking details from the database
$sql = "SELECT o.*, v.Villa_Name 
        FROM order_table o 
        JOIN villa_table v ON o.Villa_Id = v.Villa_Id 
        WHERE o.Order_Id = ? AND o.User_Id = ?";
        
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $booking_details = $result->fetch_assoc();
} else {
    die("Booking not found or not authorized.");
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Confirmation</title>
    <style>
        body { font-family: sans-serif; background: #f9f9f9; padding: 2rem; }
        .container { background: #fff; padding: 2rem; border-radius: 8px; max-width: 600px; margin: auto; box-shadow: 0 0 15px rgba(0, 0, 0, 0.1); }
        h1 { text-align: center; color: #28a745; }
        table { width: 100%; margin-top: 2rem; border-collapse: collapse; }
        table th, table td { padding: 1rem; border: 1px solid #ddd; }
        table th { background-color: #f8f8f8; }
        .btn { background-color: #28a745; color: white; padding: 0.75rem 1.5rem; font-size: 1rem; text-align: center; border-radius: 5px; text-decoration: none; display: inline-block; margin-top: 1rem; }
        .btn:hover { background-color: #218838; }
        .btn-danger { background-color: #dc3545; }
        .btn-danger:hover { background-color: #c82333; }
    </style>
</head>
<body>

<div class="container">
    <h1>Booking Confirmation</h1>

    <h3>Your booking has been confirmed! Here are the details:</h3>

    <table>
        <tr>
            <th>Villa Name</th>
            <td><?= htmlspecialchars($booking_details['Villa_Name']) ?></td>
        </tr>
        <tr>
            <th>Arrival Date</th>
            <td><?= htmlspecialchars($booking_details['Arrival_Date']) ?></td>
        </tr>
        <tr>
            <th>Departure Date</th>
            <td><?= htmlspecialchars($booking_details['Departure_Date']) ?></td>
        </tr>
        <tr>
            <th>Booking Date</th>
            <td><?= htmlspecialchars($booking_details['Order_Time']) ?></td>
        </tr>
    </table>

    <a href="payment_page.php?order_id=<?= $order_id ?>" class="btn">Proceed to Payment</a>

    <a href="More_Details_Page.php?id=<?= $booking_details['Villa_Id'] ?>" class="btn btn-danger">Back to Villa Details</a>
</div>

</body>
</html>
