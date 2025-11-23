<?php

session_start();


if(isset($_POST['login'])){
    $email= $_POST['email'];
    $pass = $_POST['password'];
    $password = md5($pass);
    
//create connection
    $conn=mysqli_connect('localhost:3307','root','','project_villa');
//check connection
if(!$conn){
    die("connection failed:".mysqli_connect_error());
}

//this is the code for login
$sql = "SELECT * FROM users where Email='$email' and Password='$password' ";
// echo $sql;
$result= mysqli_query($conn,$sql);
if(mysqli_num_rows($result)>0){
    $user = mysqli_fetch_assoc($result);
    session_regenerate_id(true); // Prevent session fixation
    $_SESSION['User_Id']=$user['User_Id'];
    header("location:home.php");

} 
else {
    $message = "Invalid Password or Email";
    // header("location:login_form.php");
    ?>
   
    <script>
        // JavaScript code to display the pop-up message
        window.onload = function() {
            var message = "<?php echo $message; ?>";
            alert(message);
            window.location.href = "loginpage.php"; 
            // return false;

            

        };
        </script>
    <?php
    // header("location:login_form.php");
}
}
?>