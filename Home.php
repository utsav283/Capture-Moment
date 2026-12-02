<?php
// Start the session to check if the user is logged in and if they are an admin
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Captured Moments | Home</title>
  <link rel="stylesheet" href="Home.css">
</head>
<body>
  <header>
    <div class="logo">Captured Moments</div>
    <nav>
      <ul>
        <li><a href="Home.php" class="active">Home</a></li>
        <li><a href="portfolio.php">Portfolio</a></li>
        <li><a href="gallery.php">Gallery</a></li>
        <li><a href="Experience.php">Experience</a></li>
        <li><a href="ContactUs.php">Contact</a></li>
        
        <!-- Conditionally display Admin Page link if user is logged in as admin -->
        <?php
        if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] == true) {
            echo '<li><a href="admin_panel.php">Admin Page</a></li>';
        }
        ?>
      </ul>
    </nav>
  </header>

  <section class="hero">
    <h1>Welcome to Captured Moments</h1>
    <p>We are a team of passionate photographers capturing stories through our lens.</p>
    <a href="portfolio.html" class="btn">View Portfolio</a>
  </section>

  <section class="testimonials">
    <h2>What Our Clients Say</h2>
    <div class="testimonial-box">
      <p>"Absolutely stunning photos! They perfectly captured the essence of our wedding day. Highly recommended!"</p>
      <h4>- Priya Sharma</h4>
    </div>
    <div class="testimonial-box">
      <p>"Professional, punctual, and super friendly. Loved how they made our event memories so special!"</p>
      <h4>- Anil Thapa</h4>
    </div>
  </section>

  <section class="about">
    <h2>About Us</h2>
    <p>Captured Moments is a team of skilled and creative photographers with years of experience in capturing the perfect shot. From weddings and events to portraits and landscapes, our mission is to preserve your special moments with elegance and style.</p>
  </section>

  <footer>
    <p>&copy; 2025 Captured Moments. All rights reserved.</p>
  </footer>
</body>
</html>
