<?php
session_start();
if (!isset($_SESSION["Admin_Id"])) {
    header("Location: loginadminform.php");
    exit();
}
$Villa_Id = $_GET['Villa_Id'];
$conn = mysqli_connect('localhost:3307', 'root', '', 'project_villa');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM Images WHERE Villa_Id = $Villa_Id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Villa Images Gallery</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .back-button {
            display: inline-block;
            margin: 20px auto;
            background-color: #e74c3c;
            color: #fff;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            transition: background-color 0.2s, transform 0.2s;
            text-align: center;
        }
        .back-button:hover {
            background-color: #c0392b;
            transform: scale(1.05);
        }
        .gallery {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }
        .gallery img {
            width: 180px;
            height: 140px;
            object-fit: cover; 
            margin: 10px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            transition: transform 0.2s;
        }
        .gallery img:hover {
            transform: scale(1.05);
        }
        .center {
            text-align: center;
        }
    </style>
</head>
<body>

<h2>All Villa-Related Images</h2>
<div class="center">
    <a href="admindashboard.php" class="back-button">Back</a>
</div>

<div class="gallery">
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $fields = ['Ownership', 'Citizenship', 'Image1', 'Image2', 'Image3', 'Image4', 'Image5'];
            foreach ($fields as $field) {
                if (!empty($row[$field])) {
                    echo '<a href="uploads/' . htmlspecialchars($row[$field]) . '" target="_blank">';
                    echo '<img src="uploads/' . htmlspecialchars($row[$field]) . '" alt="' . htmlspecialchars($field) . '">';
                    echo '</a>';
                }
            }
        }
    } else {
        echo "<p>No images found.</p>";
    }
    $conn->close();
    ?>
</div>

</body>
</html>
