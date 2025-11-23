<?php
session_start();

// Check if the User_Id session variable is set
if (!isset($_SESSION["User_Id"])) {
    header("Location: loginpage.php");
    exit();
}
$User_Id = $_SESSION["User_Id"];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    $villa_id = $_POST['Villa_Id'];  // Get Villa_Id from the form submission

    $error = 0;
    $message = array();

    // Validate input fields
    $requiredFields = ['villaname', 'location', 'description', 'size', 'rate', 'norooms', 'nobathroom'];
    foreach ($requiredFields as $field) {
        if (empty($_POST[$field])) {
            $error = 1;
            $message[] = ucfirst($field) . " is required.";
        } elseif (in_array($field, ['rate', 'norooms', 'nobathroom']) && !is_numeric($_POST[$field])) {
            $error = 1;
            $message[] = "Valid " . ucfirst($field) . " is required.";
        }
    }

    // Security feature validation
    if (!isset($_POST['security']) || !is_array($_POST['security'])) {
        $error = 1;
        $message[] = "At least one security feature must be selected.";
    }

    if ($error == 0) {
        // DB connection
        $conn = mysqli_connect('localhost:3307', 'root', '', 'project_villa');
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Sanitize inputs
        $villaname = mysqli_real_escape_string($conn, $_POST['villaname']);
        $location = mysqli_real_escape_string($conn, $_POST['location']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        $size = mysqli_real_escape_string($conn, $_POST['size']);
        $rate = mysqli_real_escape_string($conn, $_POST['rate']);
        $norooms = mysqli_real_escape_string($conn, $_POST['norooms']);
        $nobathroom = mysqli_real_escape_string($conn, $_POST['nobathroom']);
        $security = mysqli_real_escape_string($conn, implode(", ", $_POST['security']));
        $parking = mysqli_real_escape_string($conn, $_POST['parking']);
        $kitchen = mysqli_real_escape_string($conn, $_POST['kitchen']);
        $pool = mysqli_real_escape_string($conn, $_POST['pool']);
        $ac = mysqli_real_escape_string($conn, $_POST['air_conditioning']);

        // Update villa details in the database
        $sql = "UPDATE villa 
                SET villaname = '$villaname', location = '$location', description = '$description', 
                    size = '$size', rate = '$rate', noRooms = '$norooms', noBathrooms = '$nobathroom',
                    security = '$security', parking = '$parking', kitchen = '$kitchen', pool = '$pool',
                    ac = '$ac' 
                WHERE Villa_Id = '$villa_id' AND User_Id = '$User_Id'";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Villa details updated successfully.'); window.location.href = 'user_villa_display.php';</script>";
        } else {
            echo "<script>alert('Villa update failed: " . mysqli_error($conn) . "');</script>";
        }

        mysqli_close($conn);
    } else {
        echo "<script>alert('" . implode("\\n", $message) . "'); window.location.href = 'villa_edit.php?Villa_Id=$villa_id';</script>";
    }
}
?>
