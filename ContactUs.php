<?php
$conn = new mysqli("localhost", "root", "", "captured_moments");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$successMsg = $errorMsg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $email = $conn->real_escape_string($_POST['email']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO contact_messages (fullname, email, message) VALUES ('$fullname', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        $successMsg = "✅ Message sent successfully!";
    } else {
        $errorMsg = "❌ Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us | Captured Moments</title>
  <link rel="stylesheet" href="ContactUs.css">
</head>
<body>

  <section class="page-banner">
    <h1>Contact Us</h1>
    <p>We’d love to hear from you! Get in touch with us using the form below.</p>
  </section>

  <section class="contact-section">
    <div class="contact-form">
      <form method="post" action="">
        <label for="fullname">Full Name</label>
        <input type="text" id="fullname" name="fullname" required>

        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" required>

        <label for="message">Message</label>
        <textarea id="message" name="message" rows="5" required></textarea>

        <button type="submit">Send Message</button>

        <?php if ($successMsg): ?>
          <p class="success"><?= $successMsg ?></p>
        <?php endif; ?>
        <?php if ($errorMsg): ?>
          <p class="error"><?= $errorMsg ?></p>
        <?php endif; ?>
      </form>
      <a href="Home.php" class="back-btn">⬅ Back to Home</a>
    </div>

    <div class="contact-info">
      <h2>Contact Information</h2>
      <p><strong>📍 Address:</strong> Kathmandu, Nepal</p>
      <p><strong>📞 Phone:</strong> +977-9857337832</p>
      <p><strong>📧 Email:</strong> info@capturedmoments.com</p>
      <p><strong>🌐 Website:</strong> www.capturedmoments.com</p>
    </div>
  </section>

  <footer>
    <p>&copy; 2025 Captured Moments. All rights reserved.</p>
  </footer>
</body>
</html>
