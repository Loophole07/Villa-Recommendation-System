<?php
session_start();
if (!isset($_SESSION["User_Id"]) || !isset($_SESSION['pending_booking'])) {
    header("Location: home.php");
    exit();
}

$user_id = $_SESSION["User_Id"];
$booking = $_SESSION['pending_booking'];
$villa_id = $booking['villa_id'];
$arrival = $booking['arrival'];
$departure = $booking['departure'];

$conn = mysqli_connect('localhost:3307', 'root', '', 'project_villa');
if (!$conn) die("Connection failed: " . mysqli_connect_error());

// Fetch villa details
$stmt = $conn->prepare("SELECT * FROM villa WHERE Villa_Id=?");
$stmt->bind_param("i", $villa_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) die("Villa not found.");
$row = $result->fetch_assoc();

// Calculate amount
$arrival_date = new DateTime($arrival);
$departure_date = new DateTime($departure);
$interval = $arrival_date->diff($departure_date);
$no_of_nights = $interval->days;
$total_amount = $no_of_nights * $row['rate'];

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Villa Payment</title>
    <script src="https://js.stripe.com/v3/"></script>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(to right, #e0eafc, #cfdef3); display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .payment-container { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 450px; text-align: center; }
        h2 { margin-bottom: 10px; color: #333; }
        p { margin: 10px 0 30px; font-size: 16px; color: #666; }
        #card-element { border: 1px solid #ccc; border-radius: 8px; padding: 12px; margin-bottom: 20px; }
        #submit { background: #D4AF37; color: white; border: none; padding: 12px 24px; border-radius: 8px; font-size: 16px; cursor: pointer; }
        #submit:hover { background: #b9922c; }
        #error-message { margin-top: 15px; color: red; font-size: 14px; }
        .back-button { display: inline-block; margin-top: 25px; color: #4a90e2; text-decoration: none; font-size: 15px; font-weight: 500; }
        .back-button:hover { color: #357ab7; }
    </style>
</head>
<body>
<div class="payment-container">
    <h2>Payment for <?= htmlspecialchars($row['villaname']) ?></h2>
    <p>Amount (Rs): <?= number_format($total_amount, 2) ?></p>

    <form id="payment-form">
        <div id="card-element"></div>
        <button id="submit" type="button">Pay Now</button>
        <div id="error-message"></div>
    </form>

    <a href="order.php?id=<?= $villa_id ?>" class="back-button">← Back</a>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const stripe = Stripe('pk_test_51RKr1v4IkwIvLOGgwDz99SOhtAVf3FW7BpGu9flWkLMDyirv94owVaR6Lws8basrTfA99GHgu5Apea8QGiTas9AM00Yl0LWLKz'); 
    const elements = stripe.elements();
    const card = elements.create('card');
    card.mount('#card-element');

    const errorDisplay = document.getElementById('error-message');

    document.getElementById('submit').addEventListener('click', async () => {
        errorDisplay.textContent = '';

        try {
            // 1. Call stripe_payment.php to create PaymentIntent
            const res = await fetch('stripe_payment.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    villa_id: <?= $villa_id ?>,
                    arrival: "<?= $arrival ?>",
                    departure: "<?= $departure ?>",
                    amount: <?= $total_amount ?>
                })
            });

            const data = await res.json();
            if (data.error) {
                errorDisplay.textContent = data.error;
                return;
            }

            // 2. Confirm card payment
            const result = await stripe.confirmCardPayment(data.clientSecret, { payment_method: { card: card } });

            if (result.error) {
                errorDisplay.textContent = result.error.message;
            } else if (result.paymentIntent.status === 'succeeded') {
                // 3. Insert booking into order_table
                const bookingRes = await fetch('confirm_booking.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        villa_id: <?= $villa_id ?>,
                        arrival: "<?= $arrival ?>",
                        departure: "<?= $departure ?>",
                        user_id: <?= $user_id ?>
                    })
                });

                const bookingData = await bookingRes.json();
                if (bookingData.success) {
                    alert('Payment successful! Booking confirmed.');
                    window.location.href = 'home.php';
                } else {
                    errorDisplay.textContent = bookingData.error || 'Booking failed.';
                }
            }
        } catch (err) {
            errorDisplay.textContent = 'Payment failed. Try again.';
            console.error(err);
        }
    });
});
</script>
</body>
</html>
