<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "captured_moments");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Gallery | Captured Moments</title>
  <link rel="stylesheet" href="gallery.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
    }
    header .logo {
      font-size: 26px;
      font-weight: bold;
      margin-bottom: 20px;
    }
    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }
    .gallery-images {
      border: 1px solid #ccc;
      padding: 10px;
      border-radius: 10px;
      text-align: center;
      background: #f9f9f9;
    }
    .gallery-images img {
      width: 100%;
      max-height: 200px;
      object-fit: cover;
      border-radius: 5px;
      box-shadow: 0 0 5px #aaa;
    }
    .btn {
      display: inline-block;
      padding: 10px 20px;
      background-color: #2196F3;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      text-align: center;
      margin-top: 20px;
    }
    .btn:hover {
      background-color: #0b7dda;
    }
  </style>
</head>
<body>

  <header>
    <div class="logo">Captured Moments</div>
  </header>

  <section class="gallery">
    <h2>Gallery</h2>
    <div class="gallery-grid">
      <?php
      $sql = "SELECT * FROM gallery_images ORDER BY id DESC";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo '
            <div class="gallery-images">
              <img src="' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['title']) . '">
              <h3>' . htmlspecialchars($row['title']) . '</h3>
              <p>' . htmlspecialchars($row['description']) . '</p>
            </div>
          ';
        }
      } else {
        echo "<p>No gallery images found.</p>";
      }

      $conn->close();
      ?>
    </div>
  </section>

  <!-- Back to Home Button -->
  <section class="back-home">
    <a href="Home.php" class="btn">Back to Home</a>
  </section>

  <footer>
    <p>&copy; 2025 Captured Moments. All rights reserved.</p>
  </footer>

</body>
</html>
