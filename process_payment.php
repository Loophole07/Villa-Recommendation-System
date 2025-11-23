<?php
session_start();
require_once('vendor/autoload.php'); // Include Stripe PHP library

// Check for form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve POST data
    $order_id = $_POST['order_id'];
    $amount = $_POST['amount'] * 100; // Convert to cents
    $payment_method_id = $_POST['payment_method_id'];
    $user_id = $_SESSION["User_Id"];
    $status = 'Pending'; // Default status
    $mode = 'Stripe'; // Payment mode

    // Stripe API Keys
    $stripe_secret_key = 'sk_test_51RKr1v4IkwIvLOGgZFnhdCxdk0IlbCXeuTIu4m3xF2A8hiejV4ITV7cIoA2ZX5aifmuSTBIoVHOLSIROoRxJCdup003gy1UFhI'; // Replace with your Stripe Secret Key
    \Stripe\Stripe::setApiKey($stripe_secret_key);

    try {
        // Create PaymentIntent
        $paymentIntent = \Stripe\PaymentIntent::create([
            'amount' => $amount,
            'currency' => 'inr',
            'payment_method' => $payment_method_id,
            'confirmation_method' => 'manual',
            'confirm' => true,
        ]);

        // Check if payment is successful
        if ($paymentIntent->status == 'succeeded') {
            // Payment was successful, insert payment into database

            $conn = mysqli_connect('localhost:3307', 'root', '', 'project_villa');
            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            }

            $payment_date = date("Y-m-d H:i:s");

            // Insert payment record into payment table
            $insert_sql = "INSERT INTO payment (Status, Mode, Amount, Payment_Date, User_Id, Order_Id) 
                           VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_sql);
            $stmt->bind_param("ssdsii", $status, $mode, $amount, $payment_date, $user_id, $order_id);

            if ($stmt->execute()) {
                // Update the order status to 'Paid'
                $update_sql = "UPDATE order_table SET Status = 'Paid' WHERE Order_Id = ?";
                $stmt = $conn->prepare($update_sql);
                $stmt->bind_param("i", $order_id);
                $stmt->execute();

                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to insert payment record']);
            }

            $stmt->close();
            $conn->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Payment failed']);
        }
    } catch (\Stripe\Exception\CardException $e) {
        echo json_encode(['success' => false, 'message' => $e->getError()->message]);
    } catch (\Stripe\Exception\RateLimitException $e) {
        echo json_encode(['success' => false, 'message' => 'Too many requests made to the API too quickly']);
    } catch (\Stripe\Exception\InvalidRequestException $e) {
        echo json_encode(['success' => false, 'message' => 'Invalid parameters were supplied']);
    } catch (\Stripe\Exception\AuthenticationException $e) {
        echo json_encode(['success' => false, 'message' => 'Authentication with Stripe failed']);
    } catch (\Stripe\Exception\ApiConnectionException $e) {
        echo json_encode(['success' => false, 'message' => 'Network communication with Stripe failed']);
    } catch (\Stripe\Exception\ApiErrorException $e) {
        echo json_encode(['success' => false, 'message' => 'Stripe API error']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'An unexpected error occurred']);
    }
}
