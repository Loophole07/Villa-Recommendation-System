<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Villa Recommendation System</title>
    <style>
        body {
            background-color: #F5F5DC;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            text-align: center;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #002147;
        }
        p {
            color: #555;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            margin: 10px;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
        }
        .btn-primary {
            background-color: #D4AF37;
            color: white;
        }
        .btn-primary:hover {
            background-color: #b08e2d;
        }
        .btn-secondary {
            background-color: #002147;
            color: white;
        }
        .btn-secondary:hover {
            background-color: #001530;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to Villa Recommendation System</h1>
        <p>Find the perfect villa tailored just for you.</p>
        <a href="loginpage.php" class="btn btn-primary">Login</a>
        <a href="registrationpage.php" class="btn btn-secondary">Register</a>
        <a href="loginadminform.php" class="btn btn-secondary">Admin</a>
    </div>
</body>
</html>