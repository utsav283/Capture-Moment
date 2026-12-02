<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "captured_moments");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if an image ID is passed in the URL
$image_id = isset($_GET['id']) ? (int)$_GET['id'] : null;

// If an image ID is passed, fetch only that image
if ($image_id) {
    $sql = "SELECT * FROM portfolio_items WHERE id = $image_id";
    $result = $conn->query($sql);
} else {
    // If no image ID is passed, fetch all portfolio items
    $sql = "SELECT * FROM portfolio_items ORDER BY id DESC";
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Portfolio | Captured Moments</title>
  <link rel="stylesheet" href="portfolio.css">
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
    .portfolio-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }
    .portfolio-item {
      border: 1px solid #ccc;
      padding: 10px;
      border-radius: 10px;
      text-align: center;
      background: #f9f9f9;
    }
    .portfolio-item img {
      width: 100%;
      max-height: 250px;
      object-fit: cover;
      border-radius: 5px;
      box-shadow: 0 0 5px #aaa;
    }
    .portfolio-detail {
      text-align: center;
      margin-top: 20px;
    }
    .portfolio-detail img {
      width: 80%;
      max-height: 500px;
      object-fit: contain;
      border-radius: 5px;
      box-shadow: 0 0 10px #aaa;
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

  <section class="portfolio">
    <h2>Our Portfolio</h2>
    <div class="portfolio-grid">
      <?php
      if ($result->num_rows > 0) {
        // If no image ID is passed, show all items
        if (!$image_id) {
          while ($row = $result->fetch_assoc()) {
            echo '
              <div class="portfolio-item">
                <a href="read_portfolio.php?id=' . $row['id'] . '">
                  <img src="' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['title']) . '">
                </a>
                <h3>' . htmlspecialchars($row['title']) . '</h3>
                <p>' . htmlspecialchars($row['description']) . '</p>
              </div>
            ';
          }
        } else {
          // If image ID is passed, show only that specific image's details
          $row = $result->fetch_assoc();  // Fetch the single record
          echo '
            <div class="portfolio-detail">
              <img src="' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['title']) . '">
              <h3>' . htmlspecialchars($row['title']) . '</h3>
              <p>' . htmlspecialchars($row['description']) . '</p>
              <a href="admin_panel.php" class="btn">Back to Admin</a>
            </div>
          ';
        }
      } else {
        echo "<p>No portfolio items found.</p>";
      }

      $conn->close();
      ?>
    </div>
  </section>

  <footer>
    <p>&copy; 2025 Captured Moments. All rights reserved.</p>
  </footer>

</body>
</html>
