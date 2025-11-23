<?php
session_start();

$Villa_Id = $_GET['Villa_Id'];

$conn = mysqli_connect('localhost:3307', 'root', '', 'project_villa');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_errno());
}

// Delete record from car table
$sql_delete_car = "DELETE FROM villa WHERE Villa_Id = $Villa_Id";
$sql_delete_car1 = "DELETE FROM images WHERE Villa_Id = $Villa_Id";
if (mysqli_query($conn, $sql_delete_car)&&mysqli_query($conn, $sql_delete_car1)) {
    header('location:user_villa_display.php');
} else {
    echo "ERROR";
    header('location:user_villa_display.php');
}

mysqli_close($conn);
?>
