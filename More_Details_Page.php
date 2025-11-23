<?php
session_start();
if (!isset($_SESSION["User_Id"])) {
    header("Location: loginpage.php");
    exit();
}
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid villa ID.");
}
$vid = (int)$_GET['id'];

$conn = mysqli_connect('localhost:3307', 'root', '', 'project_villa');
if (!$conn) die("Connection failed: " . mysqli_connect_error());

// load villa
$stmt = $conn->prepare("
  SELECT villaname, location, description, size, rate,
         noRooms, noBathrooms, security, parking,
         kitchen, pool, ac, status
  FROM villa
  WHERE Villa_Id = ?
");
$stmt->bind_param("i", $vid);
$stmt->execute();
$v = $stmt->get_result()->fetch_assoc();
$stmt->close();

// load images/docs
$stmt2 = $conn->prepare("
  SELECT Image1, Image2, Image3, Image4, Image5, Ownership, Citizenship
  FROM images WHERE Villa_Id = ?
");
$stmt2->bind_param("i", $vid);
$stmt2->execute();
$imgs = $stmt2->get_result()->fetch_assoc();
$stmt2->close();
$conn->close();

// carousel pics
$pics = array_filter([
  $imgs['Image1'], $imgs['Image2'], $imgs['Image3'],
  $imgs['Image4'], $imgs['Image5']
]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?=htmlspecialchars($v['villaname'])?></title>
  <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:sans-serif; line-height:1.4; color:#333; background:#fafafa; padding:1rem; }
    a { color:#0066cc; text-decoration:none; }
    a:hover { text-decoration:underline; }
    .back { margin-bottom:1rem; display:inline-block; }
    h1 { font-size:1.5rem; margin-bottom:.5rem; }
    p { margin-bottom:.75rem; }
    .rate { color:#b8860b; font-weight:600; }
    .carousel { display:flex; overflow-x:auto; gap:.5rem; margin:1rem 0; }
    .carousel img { height:200px; object-fit:cover; cursor:pointer; border-radius:5px; }
    .docs img { height:100px; margin-right:.5rem; }
    .features { margin-top:1rem; }
    .features span {
      display:inline-block;
      background:#e0e0e0;
      padding:0.25rem .5rem;
      margin-right:.5rem;
      border-radius:4px;
      font-size:.9rem;
    }
    .btn-book {
      display: inline-block;
      background-color: #28a745;
      color: white;
      padding: 0.75rem 1.5rem;
      font-size: 1rem;
      text-align: center;
      border-radius: 5px;
      text-decoration: none;
      margin-top: 2rem;
    }
    .btn-book:hover {
      background-color: #218838;
    }
    #lightbox {
      display:none;
      position:fixed;
      top:0;
      left:0;
      width:100%;
      height:100%;
      background:rgba(0,0,0,0.9);
      justify-content:center;
      align-items:center;
      flex-direction:column;
      z-index:9999;
    }
    #lightbox img {
      max-width:90%;
      max-height:80vh;
      border-radius:10px;
    }
    #lightbox button {
      padding:10px 15px;
      font-size:16px;
      margin:10px 5px;
    }
  </style>
</head>
<body>
<a href="home.php" class="btn btn-danger">Back</a>
<h1><?=htmlspecialchars($v['villaname'])?></h1>

<p><strong>Location:</strong> <?=$v['location']?></p>
<p><strong>Price:</strong> <span class="rate">Rs <?=number_format($v['rate'],2)?>/night</span></p>
<p><strong>Size:</strong> <?=$v['size']?> sq ft</p>
<p><strong>Rooms:</strong> <?=$v['noRooms']?>, <strong>Baths:</strong> <?=$v['noBathrooms']?></p>
<p><strong>Description:</strong><br><?=nl2br(htmlspecialchars($v['description']))?></p>

<p><strong>Images:</strong></p>
<?php if($pics):?>
  <div class="carousel">
    <?php foreach($pics as $index => $img):?>
      <img src="uploads/<?=htmlspecialchars($img)?>" alt="" onclick="openLightbox(<?= $index ?>)">
    <?php endforeach?>
  </div>
<?php endif?>



<div class="features">
  <p><strong>Features:</strong></p>
  <span><?=$v['security']?></span>
  <span><?=$v['parking']?> cars</span>
  <span><?=$v['kitchen']?></span>
  <span>Pool: <?=$v['pool']?></span>
  <span>AC: <?=$v['ac']?></span>
  <span><?= $v['status'] ? 'Active' : 'Inactive' ?></span>
</div>

<div>
  <a href="order.php?id=<?=$vid?>" class="btn-book">Book Now</a>
</div>

<!-- Lightbox Viewer -->
<div id="lightbox">
  <img id="lightbox-img" src="">
  <div>
    <button onclick="prevImage()">⟨ Prev</button>
    <button onclick="closeLightbox()">← Back</button>
    <button onclick="nextImage()">Next ⟩</button>
  </div>
</div>

<script>
  const images = <?= json_encode(array_values($pics)) ?>;
  let currentIndex = 0;

  function openLightbox(index) {
    currentIndex = index;
    document.getElementById('lightbox-img').src = 'uploads/' + images[currentIndex];
    document.getElementById('lightbox').style.display = 'flex';
  }

  function closeLightbox() {
    document.getElementById('lightbox').style.display = 'none';
  }

  function nextImage() {
    currentIndex = (currentIndex + 1) % images.length;
    document.getElementById('lightbox-img').src = 'uploads/' + images[currentIndex];
  }

  function prevImage() {
    currentIndex = (currentIndex - 1 + images.length) % images.length;
    document.getElementById('lightbox-img').src = 'uploads/' + images[currentIndex];
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeLightbox();
    if (e.key === 'ArrowRight') nextImage();
    if (e.key === 'ArrowLeft') prevImage();
  });
</script>

</body>
</html>