<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <script src="https://js.stripe.com/v3/"></script> <!-- Include Stripe.js -->
</head>
<body>
    <h2>Confirm Your Payment</h2>
    
    <div id="total-amount">Total Booking Amount: $0.00</div> <!-- Display calculated total amount -->
    
    <form id="payment-form">
        <div id="card-element"></div> <!-- Stripe's Card Element -->
        <button type="submit" id="submit">Pay</button>
    </form>

    <div id="error-message" style="color: red;"></div> <!-- Error display -->

    <script>
        const stripe = Stripe('pk_test_51RKr1v4IkwIvLOGgwDz99SOhtAVf3FW7BpGu9flWkLMDyirv94owVaR6Lws8basrTfA99GHgu5Apea8QGiTas9AM00Yl0LWLKz'); // Replace with your Publishable API Key
        const elements = stripe.elements();
        const card = elements.create('card'); // Create Stripe's Card Element
        card.mount('#card-element'); // Mount the card element to the div

        const form = document.getElementById('payment-form');
        
        // Fetch the client secret and total amount from the backend (payment_intent.php)
        const villa_id = '<?= $villa_id ?>'; // Get the villa_id passed from the backend
        fetch(`/payment_intent.php?villa_id=${villa_id}`, { method: 'POST' })
            .then(res => res.json())
            .then(data => {
                const clientSecret = data.clientSecret;
                const totalAmount = data.totalAmount;

                // Display total amount on the page
                document.getElementById('total-amount').textContent = `Total Booking Amount: $${totalAmount}`;

                form.addEventListener('submit', async (e) => {
                    e.preventDefault();

                    // Step 2: Confirm the payment using the client secret
                    const result = await stripe.confirmCardPayment(clientSecret, {
                        payment_method: {
                            card: card
                        }
                    });

                    if (result.error) {
                        // Show error message to the user
                        document.getElementById('error-message').textContent = result.error.message;
                    } else {
                        if (result.paymentIntent.status === 'succeeded') {
                            alert('Payment successful!');
                            // Redirect or update UI as needed
                        }
                    }
                });
            })
            .catch(error => {
                console.error('Error fetching payment intent:', error);
                alert('There was an issue fetching the payment details.');
            });
    </script>
</body>
</html>
