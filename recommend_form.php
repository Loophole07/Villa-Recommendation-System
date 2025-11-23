<?php
session_start();

// Check if the User_Id session variable is set
if (!isset($_SESSION["User_Id"])) {
    header("Location: loginpage.php");
    exit();
}
$User_Id = $_SESSION["User_Id"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Villa Preferences</title>
    <style>
        body {
            background: url('images/5.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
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
            overflow-y: auto;
            max-height: 95vh;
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
            margin-bottom: 15px;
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
<body>
    <div class="container">
        <a href="home.php" class="back-btn">Back</a>
        <h2>Villa Preferences</h2>
        
        <form method="POST" action="recommendation.php" enctype="multipart/form-data">
            <div class="form-group">
                <div class="input-box">
                    <label>Location</label>
                    <input type="text" id="location" name="location">
                </div>
                <div class="input-box">
                    <label>No of Rooms</label>
                    <input type="number" id="noRooms" name="noRooms">
                </div>
            </div>

            <div class="form-group">
                <div class="input-box">
                    <label>Rate:</label>
                    <input type="number" id="rate" name="rate">
                </div>
                <div class="input-box">
                    <label>No of Bathrooms</label>
                    <input type="number" id="noBathrooms" name="noBathrooms">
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
                <label><input type="radio" name="kitchen[]" value="Full Kitchen"> Full Kitchen</label>
                <label><input type="radio" name="kitchen[]" value="Kitchenette"> Kitchenette</label>
            </div>

            <label>Swimming Pool</label>
            <div class="radio-group">
                <label><input type="radio" name="pool" value="Yes"> Yes</label>
                <label><input type="radio" name="pool" value="No"> No</label>
            </div>

            <label>Air Conditioning</label>
            <div class="radio-group">
                <label><input type="radio" name="ac" value="Yes"> Yes</label>
                <label><input type="radio" name="ac" value="No"> No</label>
            </div>

            <button type="submit" id="submit" name="submit">Save Preference</button>
        </form>
        <script>

</script>
    </div>
</body>
</html>
