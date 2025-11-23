<?php
session_start();

// Check if the User_Id session variable is set
if (!isset($_SESSION["User_Id"])) {
    header("Location: loginpage.php");
    exit();
}
$User_Id = $_SESSION["User_Id"];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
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

    // File validation
    $allowed_types = ['pdf', 'jpg', 'jpeg', 'png'];
    $max_file_size = 2 * 1024 * 1024; // 2MB
    $upload_dir = "uploads/";

    // Ownership
    if (!isset($_FILES['ownership']) || empty($_FILES['ownership']['name'])) {
        $error = 1;
        $message[] = "Ownership document is required.";
    } else {
        $ownership = $_FILES['ownership'];
        $ownership_extension = strtolower(pathinfo($ownership['name'], PATHINFO_EXTENSION));
        if (!in_array($ownership_extension, $allowed_types)) {
            $error = 1;
            $message[] = "Invalid file type for Ownership document.";
        }
        if ($ownership['size'] > $max_file_size) {
            $error = 1;
            $message[] = "Ownership document exceeds size limit.";
        }
    }

    // Citizenship
    if (!isset($_FILES['citizenship']) || empty($_FILES['citizenship']['name'])) {
        $error = 1;
        $message[] = "Citizenship document is required.";
    } else {
        $citizenship = $_FILES['citizenship'];
        $citizenship_extension = strtolower(pathinfo($citizenship['name'], PATHINFO_EXTENSION));
        if (!in_array($citizenship_extension, $allowed_types)) {
            $error = 1;
            $message[] = "Invalid file type for Citizenship document.";
        }
        if ($citizenship['size'] > $max_file_size) {
            $error = 1;
            $message[] = "Citizenship document exceeds size limit.";
        }
    }

    // Images
    $image_filenames = [];
    for ($i = 1; $i <= 5; $i++) {
        if (!isset($_FILES["img$i"]) || empty($_FILES["img$i"]['name'])) {
            $error = 1;
            $message[] = "Image $i is required.";
        } else {
            $img = $_FILES["img$i"];
            $img_extension = strtolower(pathinfo($img['name'], PATHINFO_EXTENSION));
            if (!in_array($img_extension, ['jpg', 'jpeg', 'png'])) {
                $error = 1;
                $message[] = "Invalid image type for Image $i.";
            }
            if ($img['size'] > $max_file_size) {
                $error = 1;
                $message[] = "Image $i exceeds size limit.";
            }
        }
    }

    // Security feature
    if (!isset($_POST['security']) || !is_array($_POST['security'])) {
        $error = 1;
        $message[] = "At least one security feature must be selected.";
    }

    if ($error == 0) {
        // Unique filenames
        $ownership_filename = uniqid() . '_' . basename($_FILES['ownership']['name']);
        $citizenship_filename = uniqid() . '_' . basename($_FILES['citizenship']['name']);

        move_uploaded_file($_FILES['ownership']['tmp_name'], $upload_dir . $ownership_filename);
        move_uploaded_file($_FILES['citizenship']['tmp_name'], $upload_dir . $citizenship_filename);

        for ($i = 1; $i <= 5; $i++) {
            $unique_image = uniqid() . '_' . basename($_FILES["img$i"]['name']);
            move_uploaded_file($_FILES["img$i"]['tmp_name'], $upload_dir . $unique_image);
            $image_filenames[] = $unique_image;
        }

        // DB connection
        $conn = mysqli_connect('localhost', 'root', '', 'project_villa', 3307);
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
        $status = 0;

        // Insert into villa
        $sql = "INSERT INTO villa (villaname, location, description, size, rate, noRooms, noBathrooms, security, parking, kitchen, pool, ac, Status, User_id,Admin_Id)
                VALUES ('$villaname', '$location', '$description', '$size', '$rate', '$norooms', '$nobathroom', '$security', '$parking', '$kitchen', '$pool', '$ac', '$status', '$User_Id',1)";

        if (mysqli_query($conn, $sql)) {
            $villa_id = mysqli_insert_id($conn);

            // Insert into Images
            $sql1 = "INSERT INTO Images (Image1, Image2, Image3, Image4, Image5, Citizenship, Ownership, Villa_Id) 
                     VALUES ('" . implode("', '", $image_filenames) . "', '$citizenship_filename', '$ownership_filename', '$villa_id')";

            if (mysqli_query($conn, $sql1)) {
                echo "<script>alert('Registration successful.'); window.location.href = 'home.php';</script>";
            } else {
                echo "<script>alert('Image upload failed: " . mysqli_error($conn) . "');</script>";
            }
        } else {
            echo "<script>alert('Villa registration failed: " . mysqli_error($conn) . "');</script>";
        }

        mysqli_close($conn);
    } else {
        echo "<script>alert('" . implode("\\n", $message) . "'); window.location.href = 'villa_registration.php';</script>";
    }
}
?>