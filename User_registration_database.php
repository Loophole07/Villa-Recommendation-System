<?php
if (isset($_POST['register'])) {
    $Username = $_POST['username'];
    $Pass = $_POST['password'];
    $Password = md5($_POST['password']);
    $Email = $_POST['email'];
    $Phone = $_POST['phone'];
    $Address = $_POST['address'];
    $Admin_Id = 1;
    $error = 0;

    $username_validate = '/^[a-zA-Z ]+$/';
    $password_validate = '/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/';
    $email_validate = '/^\w+([\.]?\w+)*@\w+([\.]?\w+)*(\.\w{2,3})+$/';
    $phone_validate = '/^9[0-9]{9}$/';
    $address_validate = '/^[a-zA-Z0-9\s]+$/';

    // Initialize error messages
    $message1 = $message2 = $message3 = $message4 = $message5 = $message6 = $message7 = "";

    // Perform validation
    if (!preg_match($username_validate, $Username) || empty($Username)) {
        $message1 = "Please enter a valid name.";
        $error = 1;
    }
    if (!preg_match($password_validate, $Pass) || empty($Pass)) {
        $message2 = "Password must be at least 8 characters long with uppercase, lowercase, and a digit.";
        $error = 1;
    }
    if (!preg_match($email_validate, $Email) || empty($Email)) {
        $message3 = "Please enter a valid email.";
        $error = 1;
    }
    if (!preg_match($phone_validate, $Phone) || empty($Phone) || strlen($Phone) != 10) {
        $message4 = "Please enter a valid 10-digit phone number.";
        $error = 1;
    }
    if (!preg_match($address_validate, $Address) || empty($Address)) {
        $message5 = "Please enter a valid address.";
        $error = 1;
    }

    if ($error == 0) {
        $conn = mysqli_connect('localhost', 'root', '', 'project_villa', 3307);
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        $sql_check_email = "SELECT * FROM users WHERE Email = '$Email'";
        $sql_check_phone = "SELECT * FROM users WHERE Phone = '$Phone'";

        $res_email = mysqli_query($conn, $sql_check_email);
        $res_phone = mysqli_query($conn, $sql_check_phone);

        if (mysqli_num_rows($res_email) > 0) {
            $message6 = "The email is already in use.";
            $error = 1;
        }
        if (mysqli_num_rows($res_phone) > 0) {
            $message7 = "The phone number is already in use.";
            $error = 1;
        }

        if ($error == 0) {
            $sql = "INSERT INTO users (Username, Password, Email, Address, Phone, Admin_Id) 
                    VALUES ('$Username', '$Password', '$Email', '$Address', '$Phone', '$Admin_Id')";

            if (mysqli_query($conn, $sql)) {
                echo "<script>
                    alert('Record Created Successfully');
                    window.location.href = 'loginpage.php';
                </script>";
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        } else {
            $error_message_str = implode("\\n", array_filter([$message1, $message2, $message3, $message4, $message5, $message6, $message7]));
            echo "<script>
                alert('$error_message_str');
                window.location.href = 'registrationpage.php';
            </script>";
        }

        mysqli_close($conn);
    } else {
        $error_message_str = implode("\\n", array_filter([$message1, $message2, $message3, $message4, $message5, $message6, $message7]));
        echo "<script>
            alert('$error_message_str');
            window.location.href = 'registrationpage.php';
        </script>";
    }
}
?>
