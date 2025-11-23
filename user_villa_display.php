<?php
session_start();
if (!isset($_SESSION["User_Id"])) {
    header("Location: loginpage.php");
    exit();
}
$User_Id = $_SESSION["User_Id"];

$conn = mysqli_connect('localhost:3307', 'root', '', 'project_villa');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "
    SELECT v.*, i.Image1, i.Image2, i.Image3, i.Image4, i.Image5
    FROM villa v
    LEFT JOIN images i ON v.Villa_Id = i.Villa_Id
    ORDER BY v.Villa_Id DESC
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Villas</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <style>
    body { background: #F5F5DC; font-family: Arial, sans-serif; padding: 20px; color: #002147; }
    .card-header { background: #002147; color: #fff; }
    .table th { background: #D4AF37; color: #fff; }
    .table img { width: 80px; height: 80px; object-fit: cover; cursor: pointer; }
    .table img:hover { transform: scale(1.1); }
  </style>
</head>
<body>

  <div class="container">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">My Villas </h4>
        <a href="home.php" class="btn btn-sm btn-danger">Back</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-bordered mb-0">
            <thead>
              <tr>
                <th>Photo</th>
                <th>Name</th>
                <th>Location</th>
                <th>Rate</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
            <?php
            $found = false;
            if ($result && $result->num_rows) {
              while ($row = $result->fetch_assoc()) {
                // only show this user's villas that are pending (Status = 0)
                if ($row['User_Id'] == $User_Id && $row['Status'] == 1) {
                  $found = true;
                  echo "<tr>";
                  echo "<td>";
                  if ($row['Image1']) {
                    echo "<a href='uploads/".htmlspecialchars($row['Image1'])."' target='_blank'>
                            <img src='uploads/".htmlspecialchars($row['Image1'])."' alt='Villa'>
                          </a>";
                  } else {
                    echo "—";
                  }
                  echo "</td>";
                  echo "<td>".htmlspecialchars($row['villaname'])."</td>";
                  echo "<td>".htmlspecialchars($row['location'])."</td>";
                  echo "<td>Rs: ".number_format($row['rate'],2)."</td>";
                  
                  echo "<td>
                          <a href='delete_villa_user.php?Villa_Id={$row['Villa_Id']}' 
                             onclick='return confirm(\"Delete this villa?\")' 
                             class='btn btn-danger btn-sm mb-1'>Delete</a>
                          <br>
                          <a href='Villa_edit_form_user.php?Villa_Id={$row['Villa_Id']}' 
                             class='btn btn-success btn-sm'>Edit</a>
                        </td>";
                  echo "</tr>";
                }
              }
            }
            if (!$found) {
              echo "<tr><td colspan='6' class='text-center text-muted'>No  villas found.</td></tr>";
            }
            $conn->close();
            ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
