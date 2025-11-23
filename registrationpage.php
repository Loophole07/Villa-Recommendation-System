<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="loginregistration.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        <h2>Register</h2>
        <form name = "register_form" method="POST" action="User_registration_database.php">
            <input type="text" name="username" id="username" placeholder="Username" required>
            <div style="position: relative; display: inline-block; width: 100%;">
                <input type="password" id="password" name="password" placeholder="Password" required>
                <i class="far fa-eye" id="togglePassword" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;"></i>
            </div>
            <input type="email" id="email" name="email" placeholder="Email" required>
            <input type="text" id="address" name="address" placeholder="Address" required>
            <input type="number" id="phone" name="phone" placeholder="Phone" required>
            
            <button type="submit" id="Register" name="register">Register</button>
        </form>
        <p>Already have an account? <a href="loginpage.php">Login</a></p>
    </div>
    <script>
        const togglePassword = document.querySelector("#togglePassword");
        const password = document.querySelector("#password");

        togglePassword.addEventListener("click", function () {
            // Toggle password visibility
            password.type = password.type === "password" ? "text" : "password";

            // Toggle eye icon
            this.classList.toggle("fa-eye");
            this.classList.toggle("fa-eye-slash");
        });
    </script>
</body>
</html>