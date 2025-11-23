<?php
session_start();

if (!isset($_SESSION["User_Id"])) {
    header("Location: loginpage.php");
    exit();
}

$conn = mysqli_connect('localhost:3307', 'root', '', 'project_villa');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user preferences from POST
$user_location = trim(mysqli_real_escape_string($conn, $_POST['location']));
$user_rate = floatval($_POST['rate']);
$user_rooms = intval($_POST['noRooms']);
$user_bathrooms = intval($_POST['noBathrooms']);
$user_parking = isset($_POST['parking']) ? 1 : 0;
$user_pool = (isset($_POST['pool']) && $_POST['pool'] == 'Yes') ? 1 : 0;
$user_ac = (isset($_POST['ac']) && $_POST['ac'] == 'Yes') ? 1 : 0;

// Kitchen preferences
$kitchen_options = ['Full Kitchen', 'Kitchenette'];
$user_kitchen = array_fill_keys($kitchen_options, 0);
if (!empty($_POST['kitchen'])) {
    foreach ($_POST['kitchen'] as $kit) {
        if (isset($user_kitchen[$kit])) {
            $user_kitchen[$kit] = 1;
        }
    }
}

// Security preferences
$security_options = ['CCTV', 'Alarms', 'Gated Entry'];
$user_security = array_fill_keys($security_options, 0);
if (!empty($_POST['security'])) {
    foreach ($_POST['security'] as $sec) {
        if (isset($user_security[$sec])) {
            $user_security[$sec] = 1;
        }
    }
}

// ✅ Validation
$errors = [];
if (empty($user_location)) {
    $errors[] = "Please select or enter at least one location.";
}
if ($user_rate <= 0) {
    $errors[] = "Rate must be greater than 0.";
}
if ($user_rooms <= 0) {
    $errors[] = "Number of rooms must be greater than 0.";
}
if ($user_bathrooms <= 0) {
    $errors[] = "Number of bathrooms must be greater than 0.";
}
if ($user_bathrooms <= 0) {
    $errors[] = "Number of bathrooms must be greater than 0.";
}


// Optional area validation (only if your form has area input)
if (isset($_POST['area'])) {
    $user_area = intval($_POST['area']);
    if ($user_area <= 0) {
        $errors[] = "Area must be greater than 0.";
    }
}

// If validation fails → stop execution and show errors
if (!empty($errors)) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Validation Errors</title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <style>
            body {
                background-color: #F5F5DC;
                font-family: 'Segoe UI', sans-serif;
            }
            .container {
                margin-top: 50px;
                max-width: 600px;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="alert alert-danger" role="alert">
                <h4 class="alert-heading">Validation Errors</h4>
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="text-center">
                <a href="recommend_form.php" class="btn btn-primary">Go Back</a>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// Cosine similarity function
function cosine_similarity($v1, $v2) {
    $dot = 0;
    $mag1 = 0;
    $mag2 = 0;
    for ($i = 0; $i < count($v1); $i++) {
        $dot += $v1[$i] * $v2[$i];
        $mag1 += $v1[$i] ** 2;
        $mag2 += $v2[$i] ** 2;
    }
    return ($mag1 && $mag2) ? ($dot / (sqrt($mag1) * sqrt($mag2))) : 0;
}

// Fetch villas from same location
$sql = "SELECT * FROM villa WHERE status = 1 AND location = '$user_location'";
$res = $conn->query($sql);

$recommendations = [];

if ($res && $res->num_rows) {
    while ($villa = $res->fetch_assoc()) {
        $location_sim = ($villa['location'] == $user_location) ? 1 : 0;
        $rate_diff = abs(floatval($villa['rate']) - $user_rate);
        $max_rate = max(floatval($villa['rate']), $user_rate);
        $price_similarity = ($max_rate > 0) ? 1 - ($rate_diff / $max_rate) : 0;

        // Villa feature vector
        $villa_vector = [
            $location_sim,
            $price_similarity,
            intval($villa['noRooms']),
            intval($villa['noBathrooms']),
            intval($villa['parking']),
            (strpos($villa['kitchen'], 'Full Kitchen') !== false) ? 1 : 0,
            (strpos($villa['kitchen'], 'Kitchenette') !== false) ? 1 : 0,
            (isset($villa['pool']) && $villa['pool'] == 'Yes') ? 1 : 0,
            (isset($villa['ac']) && $villa['ac'] == 'Yes') ? 1 : 0,
            (strpos($villa['security'], 'CCTV') !== false) ? 1 : 0,
            (strpos($villa['security'], 'Alarms') !== false) ? 1 : 0,
            (strpos($villa['security'], 'Gated Entry') !== false) ? 1 : 0
        ];

        // User feature vector
        $user_vector = [
            $location_sim,
            1,
            $user_rooms,
            $user_bathrooms,
            $user_parking,
            $user_kitchen['Full Kitchen'],
            $user_kitchen['Kitchenette'],
            $user_pool,
            $user_ac,
            $user_security['CCTV'],
            $user_security['Alarms'],
            $user_security['Gated Entry']
        ];

        // Compute similarity
        $similarity = cosine_similarity($user_vector, $villa_vector);
        $villa['similarity'] = $similarity;
        $recommendations[] = $villa;
    }

    usort($recommendations, fn($a, $b) => $b['similarity'] <=> $a['similarity']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Villa Recommendations</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #F5F5DC;
            font-family: 'Segoe UI', sans-serif;
        }

        h2 {
            color: #002147;
            text-align: center;
            margin-top: 20px;
            font-weight: bold;
        }

        .card {
            border: 1px solid #D4AF37;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }

        .card-title {
            color: #002147;
            font-size: 1.25rem;
            font-weight: 600;
        }

        .card-text {
            color: #333;
        }

        .btn-primary {
            background-color: #D4AF37;
            border-color: #D4AF37;
            color: #002147;
            font-weight: bold;
        }

        .btn-primary:hover {
            background-color: #b9922c;
            border-color: #b9922c;
            color: #fff;
        }

        .back-btn {
            color: #002147;
            border: 2px solid #D4AF37;
            font-weight: bold;
            background-color: #fff;
            padding: 8px 20px;
            border-radius: 10px;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .back-btn:hover {
            background-color: #D4AF37;
            color: #fff;
            text-decoration: none;
        }
    </style>
</head>
<body>

<h2>Recommended Villas</h2>

<div class="text-center mb-4">
    <a href="recommend_form.php" class="btn btn-outline-primary back-btn">← Back to Home</a>
</div>

<div class="container">
    <div class="row">
        <?php foreach ($recommendations as $villa): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($villa['villaname']) ?></h5>
                        <p class="card-text">Location: <?= htmlspecialchars($villa['location']) ?></p>
                        <p class="card-text">Rate: Rs<?= number_format($villa['rate'], 2) ?></p>
                        <p class="card-text">Rooms: <?= $villa['noRooms'] ?> | Bathrooms: <?= $villa['noBathrooms'] ?></p>
                        <p class="card-text">Parking: <?= $villa['parking'] ? 'Yes' : 'No' ?></p>
                        <p class="card-text">Kitchen: <?= htmlspecialchars($villa['kitchen']) ?></p>
                        <p class="card-text">Pool: <?= isset($villa['pool']) ? $villa['pool'] : 'No' ?></p>
                        <p class="card-text">AC: <?= isset($villa['ac']) ? $villa['ac'] : 'No' ?></p>
                        <p class="card-text">Security: <?= htmlspecialchars($villa['security']) ?></p>
                        <p class="card-text text-muted">Similarity Score: <?= number_format($villa['similarity'], 8) ?></p>
                        <a href="More_Details_Page.php?id=<?= $villa['Villa_Id'] ?>" class="btn btn-primary">View Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>

<?php $conn->close(); ?>
