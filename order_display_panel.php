<?php
session_start();
if (!isset($_SESSION["Admin_Id"])) {
    header("Location: loginadminform.php");
    exit(); // Exit after redirect
}

// Database connection
$conn = mysqli_connect('localhost:3307', 'root', '', 'project_villa');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM order_table";
$res = mysqli_query($conn, $sql);
$data = [];

if (mysqli_num_rows($res) > 0) {
    while ($row = mysqli_fetch_assoc($res)) {
        array_unshift($data, $row);
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Villa Orders</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-color: #F5F5DC; /* Soft Beige */
        }

        .custom-header {
            background-color: #002147; /* Deep Blue */
            color: white;
            padding: 15px;
            text-align: left;
        }

        .navbar {
            background-color: #002147;
        }

        .navbar-brand, .navbar-nav .nav-link {
            color: white;
        }

        .navbar-brand:hover, .navbar-nav .nav-link:hover {
            color: #D4AF37; /* Gold */
        }

        .container {
            margin-top: 20px;
        }

        .card {
            margin-top: 20px;
        }

        .card-header {
            background-color: #002147; /* Deep Blue */
            color: white;
            font-weight: bold;
        }

        .table img {
            max-width: 100px;
            height: auto;
            margin-right: 5px;
        }

        footer {
            background-color: #002147;
            color: white;
            text-align: center;
            padding: 10px;
            position: fixed;
            width: 100%;
            bottom: 0;
        }

        .btn-custom {
            background-color: #D4AF37; /* Gold */
            color: white;
        }

        .btn-custom:hover {
            background-color: #B8860B; /* Darker Gold */
            color: white;
        }
        
        .table th {
            background-color: #002147;
            color: white;
            text-align: center;
        }

        .table td {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card">
        <div class="card-header custom-header d-flex justify-content-between align-items-center">
            <h4 class="m-0">Orders</h4>
            <a href="admindashboard.php" class="btn btn-danger">Back</a>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Order Id</th>
                        <!-- <th>Order Date</th> -->
                        <th>Arrival Date</th>
                        <th>Departure Date</th>
                        <th>Villa Id</th>
                        <th>Customer Id</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($data) > 0): ?>
                        <?php foreach ($data as $d): ?>
                            <tr>
                                <td><?php echo isset($d['Order_Id']) ? $d['Order_Id'] : '-'; ?></td>
                                <!-- <td><?php echo isset($d['Order_Date']) ? $d['Order_Date'] : '-'; ?></td> -->
                                <td><?php echo isset($d['Arrival_Date']) ? $d['Arrival_Date'] : '-'; ?></td>
                                <td><?php echo isset($d['Departure_Date']) ? $d['Departure_Date'] : '-'; ?></td>
                                <td><?php echo isset($d['Villa_Id']) ? $d['Villa_Id'] : '-'; ?></td>
                                <td><?php echo isset($d['User_Id']) ? $d['User_Id'] : '-'; ?></td>
                                <td>
                                    <a href="order_delete_admin.php?Order_Id=<?php echo isset($d["Order_Id"]) ? $d["Order_Id"] : ''; ?>"
                                       onclick="return confirm('Are you sure you want to delete?')"
                                       class="btn btn-danger btn-sm">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-danger">No data available</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

</body>
</html>
