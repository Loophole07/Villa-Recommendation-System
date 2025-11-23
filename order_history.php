<?php
session_start();
if (!isset($_SESSION["User_Id"])) {
    header("Location: loginform.php");
    exit();
}

$User_Id = $_SESSION["User_Id"];
$conn = mysqli_connect('localhost:3307', 'root', '', 'project_villa');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT o.Order_Id, o.Arrival_Date, o.Departure_Date, v.villaname, v.rate ,v.location
        FROM order_table o
        JOIN villa v ON o.Villa_Id = v.Villa_Id
        WHERE o.User_Id = '$User_Id'
        ";
        
$res = mysqli_query($conn, $sql);
$data = [];

if (mysqli_num_rows($res) > 0) {
    while ($row = mysqli_fetch_assoc($res)) {
        $data[] = $row;
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>My Orders</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"/>

    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-color: #F5F5DC;
        }

        .custom-header {
            background-color: #002147;
            color: white;
            padding: 15px;
        }

        .container {
            margin-top: 20px;
        }

        .card-header {
            background-color: #002147;
            color: white;
            font-weight: bold;
        }

        .table th {
            background-color: #002147;
            color: white;
            text-align: center;
        }

        .table td {
            text-align: center;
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
            background-color: #D4AF37;
            color: white;
        }

        .btn-custom:hover {
            background-color: #B8860B;
            color: white;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card">
        <div class="card-header custom-header d-flex justify-content-between align-items-center">
            <h4 class="m-0">My Orders</h4>
            <a href="home.php" class="btn btn-danger">Back</a>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Location</th>
                        <th>Villa Name</th>
                        <th>Arrival Date</th>
                        <th>Departure Date</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($data) > 0): ?>
                        <?php foreach ($data as $d): ?>
                            <tr>
                                <td><?php echo $d['location']; ?></td>
                                <td><?php echo $d['villaname']; ?></td>
                                <td><?php echo $d['Arrival_Date']; ?></td>
                                <td><?php echo $d['Departure_Date']; ?></td>
                                <td><?php echo $d['rate']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-danger">No orders found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<footer>
    <p>&copy; <a href="#">Villa</a></p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

</body>
</html>
