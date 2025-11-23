<?
session_start();



// Check if the Customer_Id session variable is set
if (!isset($_SESSION["User_Id"])) {
    header("Location:loginpage.php");
    exit(); // Make sure to exit after the redirect
}
$User_Id = $_SESSION["User_Id"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Villa Registration</title>
    <style>
        body {
            background: url('images/5.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            height: auto;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .container {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 800px;
            width: 100%;
            position: relative;
        }

        .back-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: #D9534F; /* Bootstrap Danger Color */
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            border-radius: 6px;
            transition: 0.3s;
        }

        .back-btn:hover {
            background-color: #C9302C;
        }

        h2 {
            color: #D4AF37;
            font-size: 26px;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .form-group {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .form-group .input-box {
            width: 48%;
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 5px;
            color: #002147;
            text-align: left;
        }

        input, select {
            width: 100%;
            padding: 10px;
            border: 2px solid #002147;
            border-radius: 8px;
            font-size: 16px;
        }

        input:focus, select:focus {
            border-color: #D4AF37;
            outline: none;
            box-shadow: 0 0 8px rgba(212, 175, 55, 0.5);
        }

        .checkbox-group, .radio-group {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            justify-content: flex-start;
        }

        .checkbox-group label, .radio-group label {
            display: flex;
            align-items: center;
            gap: 5px;
            width: auto;
            padding: 5px 10px;
        }

        button {
            background-color: #D4AF37;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
            width: 100%;
            font-weight: 600;
            margin-top: 15px;
        }

        button:hover {
            background-color: #B8860B;
            transform: scale(1.05);
        }

        @media (max-width: 600px) {
            .form-group .input-box, .checkbox-group label, .radio-group label {
                width: 100%;
            }
        }
    </style>
</head>
<body><?php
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
        $sql = "INSERT INTO villa (villaname, location, description, size, rate, noRooms, noBathrooms, security, parking, kitchen, pool, ac, Status, User_id)
                VALUES ('$villaname', '$location', '$description', '$size', '$rate', '$norooms', '$nobathroom', '$security', '$parking', '$kitchen', '$pool', '$ac', '$status', '$User_Id')";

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
    <div class="container">
        <a href="home.php" class="back-btn">Back</a>  <!-- Back Button (Top Right) -->
        <h2>Villa Registration</h2>
        
        <form method="POST" action="villa_validation.php" enctype="multipart/form-data">
            <div class="form-group">
                <div class="input-box">
                    <label>Villa Name</label>
                    <input type="text" id="villaname" name="villaname">
                </div>
                <div class="input-box">
                    <label>Location</label>
                    <input type="text" id="location" name="location">
                </div>
            </div>

            <div class="form-group">
                <div class="input-box">
                    <label>Description About Type</label>
                    <input type="text" id="description" name="description">
                </div>
                <div class="input-box">
                    <label>Size</label>
                    <input type="text" id="size" name="size">
                </div>
            </div>

            <div class="form-group">
                <div class="input-box">
                    <label>Price Per Night</label>
                    <input type="text" id="rate" name="rate">
                </div>
                <div class="input-box">
                    <label>No of Rooms</label>
                    <input type="number" id="norooms" name="norooms">
                </div>
            </div>

            <div class="form-group">
                <div class="input-box">
                    <label>No of Bathrooms</label>
                    <input type="number" id="nobathroom" name="nobathroom">
                </div>
                <div class="input-box">
                    <label>Copy of Ownership</label>
                    <input type="file" id="ownership" name="ownership">
                </div>
            </div>

            <div class="form-group">
                <div class="input-box">
                    <label>Copy of Citizenship</label>
                    <input type="file" id="citizenship" name="citizenship">
                </div>
                <div class="input-box">
                    <label>Image of Villa</label>
                    <input type="file" id="img1" name="img1">
                </div>
            </div>
            <div class="form-group">
                <div class="input-box">
                    <label>Image of villa</label>
                    <input type="file" id="img2" name="img2">
                </div>
                <div class="input-box">
                    <label>Image of Villa</label>
                    <input type="file" id="img3" name="img3">
                </div>
            </div>
            <div class="form-group">
                <div class="input-box">
                    <label>Image of villa</label>
                    <input type="file" id="img4" name="img4">
                </div>
                <div class="input-box">
                    <label>Image of Villa</label>
                    <input type="file" id="img5" name="img5">
                </div>
            </div>

            <label>Security Features</label>
            <div class="checkbox-group">
                <label><input type="checkbox" name="security[]" value="CCTV"> CCTV</label>
                <label><input type="checkbox" name="security[]" value="Alarms"> Alarms</label>
                <label><input type="checkbox" name="security[]" value="Gated Entry"> Gated Entry</label>
            </div>

            <label>Parking (No of Cars)</label>
            <div class="radio-group">
                <label><input type="radio" name="parking" value="2"> 2</label>
                <label><input type="radio" name="parking" value="3"> 3</label>
                <label><input type="radio" name="parking" value="4"> 4</label>
            </div>

            <label>Kitchen</label>
            <div class="radio-group">
                <label><input type="radio" name="kitchen" value="Full Kitchen"> Full Kitchen</label>
                <label><input type="radio" name="kitchen" value="Kitchenette"> Kitchenette</label>
            </div>

            <label>Swimming Pool</label>
            <div class="radio-group">
                <label><input type="radio" name="pool" value="Yes"> Yes</label>
                <label><input type="radio" name="pool" value="No"> No</label>
            </div>

            <label>Air Conditioning</label>
            <div class="radio-group">
                <label><input type="radio" name="air_conditioning" value="Yes"> Yes</label>
                <label><input type="radio" name="air_conditioning" value="No"> No</label>
            </div>

            <button type="submit" id="submit" name="submit">Register</button>
        </form>
    </div>
</body>
</html>
