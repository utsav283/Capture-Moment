<?php
// signup.php

// Database connection
$servername = "localhost";
$username = "root"; // Your DB username
$password = ""; // Your DB password
$dbname = "captured_moments"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    // Password validation
    if ($password !== $confirm_password) {
        $error = "❌ Passwords do not match.";
    }

    // Password hashing for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $check_email = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $check_email);
    
    if (mysqli_num_rows($result) > 0) {
        $error = "❌ This email is already registered.";
    }

    // Insert user data into the database if no errors
    if (!isset($error)) {
        $sql = "INSERT INTO users (name, email, phone, password) 
                VALUES ('$name', '$email', '$phone', '$hashed_password')";

        if (mysqli_query($conn, $sql)) {
            $success = "✅ Registration successful! <a href='login.php'>Login here</a>";
        } else {
            $error = "❌ Error: " . $sql . "<br>" . mysqli_error($conn);
        }

        // Close the database connection
        mysqli_close($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Signup Page</title>
  <link rel="stylesheet" href="Signup.css">
</head>
<body>

  <div class="signup-box">
    <h2>Signup</h2>

    <?php
      if (isset($error)) {
        echo "<p class='error'>$error</p>";
      }
      if (isset($success)) {
        echo "<p class='success'>$success</p>";
      }
    ?>

    <form action="signup.php" method="POST">
      <label for="name">Name:</label>
      <input type="text" name="name" required>

      <label for="email">Email:</label>
      <input type="email" name="email" required>

      <label for="phone">Phone Number:</label>
      <input type="text" name="phone" required>

      <label for="password">Password:</label>
      <input type="password" name="password" required>

      <label for="confirm-password">Confirm Password:</label>
      <input type="password" name="confirm_password" required>

      <input type="submit" value="Signup">
    </form>

    <div class="login-redirect">
      <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
  </div>

</body>
</html>
