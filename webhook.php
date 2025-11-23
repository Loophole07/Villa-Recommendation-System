<?php
require 'vendor/autoload.php'; // Ensure Stripe PHP SDK is installed

// Set your secret key. Remember to switch to your live secret key in production.
\Stripe\Stripe::setApiKey('sk_test_XXXXXXX'); // Replace with your Secret API Key

// Get the raw body of the request
$input = @file_get_contents("php://input");
$event = null;

// Handle Webhook Events
try {
    $event = \Stripe\Event::constructFrom(json_decode($input, true));
} catch(\UnexpectedValueException $e) {
    // Invalid payload
    http_response_code(400);
    exit();
}

// Handle the event
switch ($event->type) {
    case 'payment_intent.succeeded':
        $paymentIntent = $event->data->object; // Contains a \Stripe\PaymentIntent
        // Handle the successful payment here (update database, etc.)
        break;
    case 'payment_intent.payment_failed':
        $paymentIntent = $event->data->object; // Contains a \Stripe\PaymentIntent
        // Handle failed payment here
        break;
    // Add other event types if needed
}

// Return a response to acknowledge receipt of the event
http_response_code(200);
?>
