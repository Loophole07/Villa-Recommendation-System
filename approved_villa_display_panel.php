<?php
session_start();
if (!isset($_SESSION["Admin_Id"])) {
    header("Location: loginadminform.php");
    exit();
}

$Admin_Id = $_SESSION["Admin_Id"];
$conn = mysqli_connect('localhost:3307', 'root', '', 'project_villa');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// JOIN villa and Images table using Villa_Id
$sql = "SELECT v.*, i.Image1, i.Image2, i.Image3, i.Image4, i.Image5 
        FROM villa v 
        LEFT JOIN Images i ON v.Villa_Id = i.Villa_Id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Villa Listings</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-color: #FAFAFA;
        }
        .container {
            margin-top: 30px;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background-color: #002147;
            color: white;
            font-weight: bold;
            padding: 15px;
            text-align: center;
        }
        .table th {
            background-color: #D4AF37;
            color: white;
            text-align: center;
        }
        .table td {
            text-align: center;
            vertical-align: middle;
        }
        .table-hover tbody tr:hover {
            background-color: #F5F5F5;
        }
        .table img {
            max-width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
            transition: transform 0.3s;
            cursor: pointer;
        }
        .table img:hover {
            transform: scale(1.1);
        }
        .btn-custom {
            background-color: #D4AF37;
            color: white;
            border-radius: 20px;
            padding: 5px 12px;
        }
        .btn-custom:hover {
            background-color: #B8860B;
            color: white;
        }
        .btn-danger {
            background-color: #C82333;
            border-color: #C82333;
            border-radius: 0;
            padding: 8px 20px;
            font-weight: bold;
        }
        .btn-danger:hover {
            background-color: #A71D2A;
        }
        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
            border-radius: 0;
            padding: 10px 20px;
            font-weight: bold;
        }
        .btn-success:hover {
            background-color: #218838;
        }
        footer {
            background-color: #002147;
            color: white;
            text-align: center;
            padding: 10px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="m-0">Villa Listings</h4>
            <a href="admindashboard.php" class="btn btn-danger">Back</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Location</th>
                            <th>Description</th>
                            <th>Size</th>
                            <th>Rate</th>
                            <th>Rooms</th>
                            <th>Bathroom</th>
                            <th>Security</th>
                            <th>Parking</th>
                            <th>Kitchen</th>
                            <th>Pool</th>
                            <th>AC</th>
                            <!-- <th>Images</th> -->
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            if($row["Status"]==1){
                            echo "<tr>";
                            echo "<td>{$row['villaname']}</td>";
                            echo "<td>{$row['location']}</td>";
                            echo "<td>{$row['description']}</td>";
                            echo "<td>{$row['size']}</td>";
                            echo "<td>{$row['rate']}</td>";
                            echo "<td>{$row['noRooms']}</td>";
                            echo "<td>{$row['noBathrooms']}</td>";
                            echo "<td>{$row['security']}</td>";
                            echo "<td>{$row['parking']}</td>";
                            echo "<td>{$row['kitchen']}</td>";
                            echo "<td>{$row['pool']}</td>";
                            echo "<td>{$row['ac']}</td>";

                            // Display images
                            // echo "<td>";
                            // for ($i = 1; $i <= 5; $i++) {
                            //     $img = $row["Image$i"];
                            //     if ($img) {
                            //         echo "<a href='uploads/$img' target='_blank'><img src='uploads/$img' alt='Villa Image'></a><br>";
                            //     }
                            // }
                            // echo "</td>";

                            // Actions
                            echo "<td>
                                    <a href='villa_delete_admin.php?Villa_Id={$row['Villa_Id']}' onclick='return confirm(\"Delete this villa?\")' class='btn btn-danger btn-sm'>Delete</a>
                                     <br><br>
                                    
                                    <a href='MoreDetails.php?Villa_Id={$row['Villa_Id']}'  class='btn btn-success btn-sm'>Details</a>
                                  </td>";
                            echo "</tr>";
                        }
                    }
                 } else {
                        echo "<tr><td colspan='14' class='text-center text-danger'>No villas found.</td></tr>";
                    }
                    $conn->close();
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- <footer>
    <p>&copy; 2025 Villa Management System</p>
</footer> -->

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
