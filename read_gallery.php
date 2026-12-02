<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "captured_moments");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get image ID if passed
$image_id = isset($_GET['id']) ? (int)$_GET['id'] : null;

// SQL Query
$sql = $image_id 
    ? "SELECT * FROM gallery_images WHERE id = $image_id" 
    : "SELECT * FROM gallery_images ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Gallery | Captured Moments</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #eef2f7;
      padding: 20px;
      margin: 0;
    }
    header {
      background: #4a90e2;
      color: white;
      padding: 20px;
      text-align: center;
    }
    header .logo {
      font-size: 30px;
      font-weight: bold;
      letter-spacing: 1px;
    }
    h2, h3 {
      color: #2c3e50;
    }
    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }
    .gallery-item {
      background: #fff;
      padding: 10px;
      border-radius: 10px;
      text-align: center;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .gallery-item img {
      width: 100%;
      max-height: 250px;
      object-fit: cover;
      border-radius: 5px;
      box-shadow: 0 0 5px #aaa;
    }
    .gallery-detail {
      text-align: center;
      margin-top: 30px;
    }
    .gallery-detail img {
      width: 80%;
      max-height: 500px;
      object-fit: contain;
      border-radius: 5px;
      box-shadow: 0 0 10px #aaa;
    }
    .btn-back {
      margin-top: 20px;
      display: inline-block;
      background: #4a90e2;
      color: white;
      padding: 10px 20px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
    }
    .btn-back:hover {
      background: #357ab7;
    }
  </style>
</head>
<body>

<header>
  <div class="logo">Captured Moments</div>
</header>

<section class="gallery">
  <h2>Our Gallery</h2>

  <?php
  if ($result && $result->num_rows > 0) {
    if ($image_id) {
      $row = $result->fetch_assoc();
      echo '
        <div class="gallery-detail">
  <img src="' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['title']) . '">
  <h3>' . htmlspecialchars($row['title']) . '</h3>
  <p>' . htmlspecialchars($row['description']) . '</p>
  <a href="admin_panel.php" class="btn-back">Back to Admin</a>
</div>
      ';
    } else {
      echo '<div class="gallery-grid">';
      while ($row = $result->fetch_assoc()) {
        echo '
          <div class="gallery-item">
            <a href="read_gallery.php?id=' . $row['id'] . '">
              <img src="' . htmlspecialchars($row['images']) . '" alt="' . htmlspecialchars($row['title']) . '">
            </a>
            <h3>' . htmlspecialchars($row['title']) . '</h3>
            <p>' . htmlspecialchars($row['description']) . '</p>
          </div>
        ';
      }
      echo '</div>';
    }
  } else {
    echo "<p>No gallery items found.</p>";
  }

  $conn->close();
  ?>
</section>

<footer>
  <p style="text-align:center; margin-top:30px;">&copy; 2025 Captured Moments. All rights reserved.</p>
</footer>

</body>
</html>