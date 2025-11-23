<?php
session_start();

$Villa_Id = $_GET['Villa_Id'];

$conn = mysqli_connect('localhost:3307', 'root', '', 'project_villa');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_errno());
}

// Delete record from car table
$sql_delete_car = "DELETE FROM villa WHERE Villa_Id = $Villa_Id";
if (mysqli_query($conn, $sql_delete_car)) {
    header('location:villa_display_panel.php');
} else {
    echo "ERROR";
    header('location:villa_display_panel.php');
}

mysqli_close($conn);
?>
