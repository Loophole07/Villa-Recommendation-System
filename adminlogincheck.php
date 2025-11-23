<?php
session_start();

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Create connection
    $conn = mysqli_connect('localhost:3307', 'root', '', 'project_villa');

    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Escape input to prevent SQL injection
    $email = mysqli_real_escape_string($conn, $email);
    $password = mysqli_real_escape_string($conn, $password);

    // Login query
    $sql = "SELECT * FROM admin WHERE Email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        session_regenerate_id(true); // Prevent session fixation
        $_SESSION['Admin_Id'] = $user['Admin_Id'];
        header("Location: admindashboard.php");
        exit();
    } else {
        $message = "Invalid Password or Email";
        ?>
        <script>
            window.onload = function() {
                alert("<?php echo $message; ?>");
                window.location.href = "loginadminform.php";
            };
        </script>
        <?php
    }
}
?>
