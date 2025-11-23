<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="loginregistration.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        <form name="register_form" method="POST" action="adminlogincheck.php">
            <input type="text" name="email" id="email" placeholder="Email" required>

            <!-- Password Input with Toggle Icon -->
            <div style="position: relative; display: inline-block; width: 100%;">
                <input type="password" id="password" name="password" placeholder="Password" required>
                <i class="far fa-eye" id="togglePassword" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;"></i>
            </div>

            <button type="submit" id="login" name="login">Login</button>
        </form>
        <!-- <p>Already have an account? <a href="registrationpage.php">register</a></p> -->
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
