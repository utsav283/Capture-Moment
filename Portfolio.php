<?php
// db connection
$conn = new mysqli("localhost", "root", "", "captured_moments");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Portfolio | Captured Moments</title>
  <link rel="stylesheet" href="Portfolio.css">
  <style>
    .back-home {
      margin: 20px auto;
      display: inline-block;
      padding: 10px 20px;
      background-color: #333;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      font-size: 16px;
      transition: background 0.3s ease;
    }

    .back-home:hover {
      background-color: #555;
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">Captured Moments</div>
  </header>

  <section class="page-banner">
    <h1>Our Portfolio</h1>
    <p>Explore our most memorable work captured over the years.</p>
    <a href="Home.php" class="back-home">← Back to Home</a>
  </section>

  <section class="portfolio">
    <div class="portfolio-grid">
      <?php
        $sql = "SELECT * FROM portfolio_items";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            echo "
              <div class='portfolio-item'>
                <img src='{$row['image']}' alt='{$row['title']}'>
                <h3>{$row['title']}</h3>
                <p>{$row['description']}</p>
              </div>
            ";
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
