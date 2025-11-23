<?php
session_start();



// Check if the Admin_Id session variable is set
if (!isset($_SESSION["Admin_Id"])) {
    header("Location: loginadminform.php");
    exit(); // Make sure to exit after the redirect
}

$Admin_Id = $_SESSION["Admin_Id"];
// $Admin_id = 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" 
    integrity="sha384-DyZ88mC6Up2uqS4h/KRgHuoeGwBcD4Ng9SiP4dIRy0EXTlnuz47vAwmeGwVChigm" crossorigin="anonymous"/>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <title>Villa</title>
    <style>
        .custom-header {
            background-color:  #051821; /* Dark blue color */
            font-family:"Poppins", sans-serif;
        }
        .main {
            font-family:"Poppins", sans-serif;
        }
        .values {
    display: flex;
    justify-content: space-around; /* Adjust spacing */
    flex-wrap: wrap; /* Ensures responsiveness */
    gap: 20px; /* Adds spacing between items */
}

.val-box {
    display: flex;
    align-items: center;
    background: #f4f4f4;
    padding: 15px;
    border-radius: 8px;
    width: 200px; /* Adjust width as needed */
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
}

    </style>
</head>
<body>
    
<section id="menu">
    <div class="logo">
        <h2>Dashboard</h2>
    </div>

    <div class="items">
        <li><i class="fas fa-pie-chart"></i><a href="#">Dashboard</a></li>
        <a href="user_display_panel.php"><li><i class="fas fa-user"></i>User</li></a>
        <a href="villa_display_panel.php"><li><i class="fas fa-home"></i>Villa</li></a>
        <a href="approved_villa_display_panel.php"><li><i class="fa fa-eye"></i>Villa displayed Car</li></a>
        <a href="order_display_panel.php"><li><i class="fas fa-th-list"></i>Orders</li></a>
        <a href="payment_display.php"><li><i class="fas fa-th-list"></i>Payments</li></a>
        <a href="logout_admin.php" onclick="return confirm('Are you sure you want to logout?')"><li><i class="fa fa-outdent"></i>Logout</li></a>
    </div>
</section>

<section id="interface">
    <h3 class="i-name">Admin Dashboard</h3>

    <div class="values">
        <?php
        $conn = new mysqli('localhost:3307', 'root', '', 'project_villa');
        if ($conn->connect_error) {
            die("Connection failed : " . $conn->connect_error);
        }

        // Total Customer
        $sql = "SELECT COUNT(Username) AS total_customers FROM users";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        ?>
        <div class="val-box">
            <i class="fa fa-user"></i>
            <div>
                <h3><?php echo $row['total_customers']; ?></h3>
                <span>Total Customer</span>
            </div>
        </div>

        <?php
        // Available Cars
        $sql = "SELECT COUNT(Villa_id) AS total_villas FROM villa";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        ?>
        <div class="val-box">
            <i class="fas fa-home"></i>
            <div>
                <h3><?php echo $row['total_villas']; ?></h3>
                <span>Available Villa</span>
            </div>
        </div>

        <?php
        // Pending Cars
        $sql = "SELECT COUNT(Villa_id) AS pending_villa FROM villa where Status=0";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        ?>
        <div class="val-box">
            <i class="fas fa-home"></i>
            <div>
                <h3><?php echo $row['pending_villa']; ?></h3>
                <span>Pending Villa</span>
            </div>
        </div>

        <?php
        // Total Orders
        $sql = "SELECT COUNT(Order_id) AS total_orders FROM order_table";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        ?>
        <div class="val-box">
            <i class="fa fa-shopping-cart"></i>
            <div>
                <h3><?php echo $row['total_orders']; ?></h3>
                <span>Total Order</span>
            </div>
        </div>
    </div>

    <?php
    // Fetch customer data
    $sql = "SELECT * FROM users";
    $res = $conn->query($sql);
    $data = [];

    if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            array_unshift($data, $row);
        }
    } else {
        $data = [['User_id' => 'No data Available', 'Username' => '', 'Email' => '', 'Phone' => '', 'Address' => '']];
    }
    ?>

    <div class="board">
        <table width="100%">
            <thead>
                <tr>
                    <th>Customer Id</th>
                    <th style="width:200px">Username</th>
                    <th>E-mail</th>
                    <th>Phone no</th>
                    <th>Address</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $d) { ?>
                <tr>
                    <td><?php echo $d['User_Id']; ?></td>
                    <td><?php echo $d['Username']; ?></td>
                    <td><?php echo $d['Email']; ?></td>
                    <td><?php echo $d['Phone']; ?></td>
                    <td><?php echo $d['Address']; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>
</body>
</html>
