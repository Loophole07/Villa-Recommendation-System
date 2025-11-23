<?php
session_start();

if (!isset($_SESSION["User_Id"])) {
    header("Location: loginpage.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid villa ID.");
}

$villa_id = (int)$_GET['id'];
$user_id = $_SESSION["User_Id"];
$booking_message = "";

// Connect to the database
$conn = mysqli_connect('localhost:3307', 'root', '', 'project_villa');
if (!$conn) die("Connection failed: " . mysqli_connect_error());

// Fetch villa details
$villa_sql = "SELECT * FROM villa WHERE Villa_Id = ?";
$stmt = $conn->prepare($villa_sql);
$stmt->bind_param("i", $villa_id);
$stmt->execute();
$villa_result = $stmt->get_result();

if ($villa_result && $villa_result->num_rows > 0) {
    $villa = $villa_result->fetch_assoc();
} else {
    die("Villa not found.");
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $arrival = $_POST['arrival_date'];
    $departure = $_POST['departure_date'];

    $arrival_ts = strtotime($arrival);
    $departure_ts = strtotime($departure);
    $today = strtotime(date("Y-m-d"));

    if ($arrival_ts < $today || $departure_ts < $today) {
        $booking_message = "You cannot book for past dates.";
    } elseif ($arrival_ts >= $departure_ts) {
        $booking_message = "Departure must be after arrival.";
    } else {
        // Check overlap
        $check_sql = "SELECT * FROM order_table 
                      WHERE Villa_Id=? AND (Arrival_Date < ? AND Departure_Date > ?)";
        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("iss", $villa_id, $departure, $arrival);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $booking_message = "This villa is already booked during the selected dates.";
        } else {
            // ✅ Store booking details in session and go to payment page
            $_SESSION['pending_booking'] = [
                'villa_id' => $villa_id,
                'arrival' => $arrival,
                'departure' => $departure
            ];
            header("Location: villa_payment.php");
            exit();
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book Villa</title>
  <style>
    body { font-family: sans-serif; background: #f0f0f0; padding: 2rem; }
    form { background: #fff; padding: 1.5rem; border-radius: 8px; max-width: 400px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    label { display: block; margin-bottom: 0.5rem; font-weight: bold; }
    input[type="datetime-local"] { width: 100%; padding: 0.5rem; margin-bottom: 1rem; }
    input[type="submit"] { background-color: #28a745; color: white; border: none; padding: 0.5rem 1rem; border-radius: 4px; cursor: pointer; }
    input[type="submit"]:hover { background-color: #218838; }
    a { display: inline-block; margin-top: 1rem; text-decoration: none; color: #007bff; }
    .btn-danger { position: fixed; top: 1rem; left: 1rem; z-index: 1000; background-color: #dc3545; color: white; padding: 0.75rem 1.5rem; font-size: 1rem; text-align: center; border-radius: 5px; text-decoration: none; }
    .btn-danger:hover { background-color: #c82333; }
  </style>
</head>
<body>

<a href="More_Details_Page.php?id=<?= $villa_id ?>" class="btn-danger">← Back to Villa</a>

<?php if (!empty($booking_message)): ?>
<script>window.onload = function() { alert("<?= addslashes($booking_message) ?>"); }</script>
<?php endif; ?>

<form method="post">
  <label for="arrival_date">Arrival Date:</label>
  <input type="datetime-local" name="arrival_date" required>
  <label for="departure_date">Departure Date:</label>
  <input type="datetime-local" name="departure_date" required>
  <input type="submit" value="Proceed to Payment">
</form>

</body>
</html>
