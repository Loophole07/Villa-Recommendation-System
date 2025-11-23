<?php
session_start();

// $User_Id = $_GET['User_Id'];
// if (!isset($_SESSION["Admin_Id"])) {
//     header("Location: admin_login_form.php");
//     exit(); // Make sure to exit after the redirect
// }
$conn = mysqli_connect('localhost:3307', 'root', '', 'project');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_errno());
}

// Function to check if User_Id exists in any table
function isCustomerIdUsed($conn, $User_Id) {
    $used = false;
    $sql = "SELECT TABLE_NAME, COLUMN_NAME 
            FROM INFORMATION_SCHEMA.COLUMNS 
            WHERE COLUMN_NAME = 'User_Id' AND TABLE_SCHEMA = 'project'";

    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $table = $row['TABLE_NAME'];
        $column = $row['COLUMN_NAME'];

        $check_sql = "SELECT COUNT(*) AS count FROM $table WHERE $column = $User_Id";
        $check_result = mysqli_query($conn, $check_sql);
        $check_row = mysqli_fetch_assoc($check_result);

        if ($check_row['count'] > 0) {
            $used = true;
            break;
        }
    }

    return $used;
}

if (isCustomerIdUsed($conn, $User_Id)) {
    echo "<script>
            alert('Cannot delete this customer');
            window.location.href='user_display_panel.php';
          </script>";
} else {
    $sql1 = "DELETE FROM users WHERE User_Id = $User_Id";
    if (mysqli_query($conn, $sql1)) {
        header('Location: user_panel_display.php');
    } else {
        echo "ERROR";
        header('Location: user_display_panel.php');
    }
}

mysqli_close($conn);
?>
