<?php
session_start();
if (!isset($_SESSION["User_Id"])) {
    header("Location: loginpage.php");
    exit();
}
$User_Id = $_SESSION["User_Id"];

$conn = mysqli_connect('localhost:3307', 'root', '', 'project_villa');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "
  SELECT
    v.Villa_Id,
    v.villaname,
    v.location,
    v.rate,
    img.Image1
  FROM villa v
  LEFT JOIN (
    SELECT Villa_Id, Image1
    FROM images
    GROUP BY Villa_Id
  ) AS img ON img.Villa_Id = v.Villa_Id
  WHERE v.status = 1 AND v.User_Id != ?
  ORDER BY v.Villa_Id DESC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $User_Id);
$stmt->execute();
$res = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Villa Recommendation System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <style>
    body {
        background-color: #F5F5DC;
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        color: #002147;
    }

    header {
        background-color: #002147;
        padding: 20px;
        text-align: center;
        color: #FFFFFF;
        font-size: 24px;
        font-weight: bold;
    }

    nav {
        display: flex;
        justify-content: center;
        background-color: #D4AF37;
        padding: 10px;
    }

    nav a {
        color: #FFFFFF;
        text-decoration: none;
        padding: 10px 20px;
        font-weight: bold;
    }

    nav a:hover {
        background-color: #FFFFFF;
        color: #002147;
        border-radius: 5px;
    }

    .container {
        padding: 40px 15px;
    }

    .card {
        height: 480px;
        margin-bottom: 20px;
        border: 1px solid #ccc;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .card img {
        height: 250px;
        object-fit: cover;
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
    }

    .card-title {
        font-size: 20px;
        font-weight: bold;
        color: #002147;
    }

    .rate {
        color: #D4AF37;
        font-weight: 700;
    }

    .btn-primary {
        background-color: #D4AF37;
        border-color: #D4AF37;
        font-weight: bold;
        color: #002147;
    }

    .btn-primary:hover {
        background-color: #002147;
        border-color: #002147;
        color: #fff;
    }
  </style>
</head>
<body>

<header>Villa Recommendation System</header>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light">
  <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
    <ul class="navbar-nav">
      <li class="nav-item active">
        <a class="nav-link" href="#">Home</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="user_villa_display.php?Villa_Id=<?= $User_Id ?>">Villas</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="recommend_form">Get Recommendations</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="order_history.php">Order History</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="villa_registration.php?Villa_Id=<?= $User_Id ?>">Add Villas</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="logoutuser.php" onclick="return confirm('Are you sure you want to Logout?')">Logout</a>
      </li>
    </ul>
  </div>
</nav>

<!-- Villas Grid -->
<div class="container mt-4">
  <div class="row">
    <?php if ($res && $res->num_rows): ?>
      <?php while ($v = $res->fetch_assoc()): ?>
        <div class="col-lg-3 col-md-6 mb-4">
          <div class="card h-100">
            <?php if ($v['Image1']): ?>
              <img src="uploads/<?= htmlspecialchars($v['Image1']) ?>" class="card-img-top" alt="Villa Image">
            <?php else: ?>
              <div style="height:250px; background:#ddd;"></div>
            <?php endif; ?>
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($v['villaname']) ?></h5>
              <p class="card-text">
                <strong>Location:</strong> <?= htmlspecialchars($v['location']) ?><br>
                <span class="rate">Rs.<?= number_format($v['rate'], 2) ?>/night</span>
              </p>
              <a href="More_Details_Page.php?id=<?= $v['Villa_Id'] ?>" class="btn btn-primary btn-block">
                View More
              </a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="col-12">
        <div class="alert alert-warning">No villas available.</div>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php $conn->close(); ?>
