<?php

session_start();
$Villa_Id = $_GET["Villa_Id"];

$conn = mysqli_connect('localhost:3307','root','','project_villa');
if(!$conn){
    die("Connection failed :".mysqli_connect_errno());
}
    $approv=1;
    $sql = "update villa set Status = '$approv' where Villa_Id = '$Villa_Id'";
    mysqli_query($conn,$sql);
    if(mysqli_affected_rows($conn)==1){
        header('location:villa_display_panel.php');
    }
    else{
        header('location:villa_display_panel.php');
    }



?>