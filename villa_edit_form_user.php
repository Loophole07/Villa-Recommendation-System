<?php
session_start();

// Check if the User_Id session variable is set
if (!isset($_SESSION["User_Id"])) {
    header("Location: loginpage.php");
    exit();
}
$User_Id = $_SESSION["User_Id"];

// Check if Villa_Id is passed and is valid
if (!isset($_GET['Villa_Id']) || !is_numeric($_GET['Villa_Id'])) {
    die("Invalid Villa ID.");
}

$vid = (int)$_GET['Villa_Id']; // Securely cast Villa_Id to an integer
$conn = mysqli_connect('localhost:3307', 'root', '', 'project_villa');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Load villa details
$stmt = $conn->prepare("SELECT * FROM villa WHERE Villa_Id = ?");
$stmt->bind_param("i", $vid);
$stmt->execute();
$villa = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Exploding security features for checkboxes
$security = explode(",", $villa['security']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Villa</title>
    <style>
        body {
            background: url('images/5.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: flex-start;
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
            background-color: #D9534F;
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

        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 2px solid #002147;
            border-radius: 8px;
            font-size: 16px;
            resize: vertical;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #D4AF37;
            outline: none;
            box-shadow: 0 0 8px rgba(212, 175, 55, 0.5);
        }

        .checkbox-group, .radio-group {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            justify-content: flex-start;
            margin-bottom: 15px;
        }

        .checkbox-group label, .radio-group label {
            display: flex;
            align-items: center;
            gap: 5px;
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
            .form-group .input-box {
                width: 100%;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <a href="home.php" class="back-btn">Back</a>
    <h2>Edit Villa</h2>
    <form method="POST" action="villa_update_validation.php" enctype="multipart/form-data">
        <input type="hidden" name="Villa_Id" value="<?=$vid?>">

        <div class="form-group">
            <div class="input-box">
                <label>Villa Name</label>
                <input type="text" name="villaname" value="<?=htmlspecialchars($villa['villaname'])?>">
            </div>
            <div class="input-box">
                <label>Location</label>
                <input type="text" name="location" value="<?=htmlspecialchars($villa['location'])?>">
            </div>
        </div>

        <div class="form-group">
            <div class="input-box">
                <label>Description</label>
                <textarea name="description"><?=htmlspecialchars($villa['description'])?></textarea>
            </div>
            <div class="input-box">
                <label>Size (sqft)</label>
                <input type="text" name="size" value="<?=htmlspecialchars($villa['size'])?>">
            </div>
        </div>

        <div class="form-group">
            <div class="input-box">
                <label>Rate (Rs per night)</label>
                <input type="text" name="rate" value="<?=htmlspecialchars($villa['rate'])?>">
            </div>
            <div class="input-box">
                <label>No of Rooms</label>
                <input type="number" name="norooms" value="<?=$villa['noRooms']?>">
            </div>
        </div>

        <div class="form-group">
            <div class="input-box">
                <label>No of Bathrooms</label>
                <input type="number" name="nobathroom" value="<?=$villa['noBathrooms']?>">
            </div>
        </div>

        <label>Security Features</label>
        <div class="checkbox-group">
            <?php
            foreach (["CCTV", "Alarms", "Gated Entry"] as $option) {
                $checked = in_array($option, $security) ? 'checked' : '';
                echo "<label><input type='checkbox' name='security[]' value='$option' $checked> $option</label>";
            }
            ?>
        </div>

        <label>Parking</label>
        <div class="radio-group">
            <?php foreach (["2", "3", "4"] as $option): ?>
                <label><input type="radio" name="parking" value="<?=$option?>" <?=($villa['parking']==$option)?'checked':''?>> <?=$option?></label>
            <?php endforeach; ?>
        </div>

        <label>Kitchen</label>
        <div class="radio-group">
            <?php foreach (["Full Kitchen", "Kitchenette"] as $option): ?>
                <label><input type="radio" name="kitchen" value="<?=$option?>" <?=($villa['kitchen']==$option)?'checked':''?>> <?=$option?></label>
            <?php endforeach; ?>
        </div>

        <label>Swimming Pool</label>
        <div class="radio-group">
            <label><input type="radio" name="pool" value="Yes" <?=($villa['pool']=='Yes')?'checked':''?>> Yes</label>
            <label><input type="radio" name="pool" value="No" <?=($villa['pool']=='No')?'checked':''?>> No</label>
        </div>

        <label>Air Conditioning</label>
        <div class="radio-group">
            <label><input type="radio" name="air_conditioning" value="Yes" <?=($villa['ac']=='Yes')?'checked':''?>> Yes</label>
            <label><input type="radio" name="air_conditioning" value="No" <?=($villa['ac']=='No')?'checked':''?>> No</label>
        </div>

        <button type="submit" name="submit">Update Villa</button>
    </form>
</div>
</body>
</html>
