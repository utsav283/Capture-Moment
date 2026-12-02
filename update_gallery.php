<?php
// Connect to the database
$conn = new mysqli("localhost", "root", "", "captured_moments");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the image ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch existing data
$sql = "SELECT * FROM gallery_images WHERE id = $id";
$result = $conn->query($sql);
if ($result->num_rows == 0) {
    die("Image not found.");
}
$row = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $newImage = $_FILES['image']['name'];

    if (!empty($newImage)) {
        $imagePath = "images/gallery/" . basename($newImage);
        move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
        $updateSql = "UPDATE gallery_images SET title='$title', description='$description', image='$imagePath' WHERE id=$id";
    } else {
        $updateSql = "UPDATE gallery_images SET title='$title', description='$description' WHERE id=$id";
    }

    if ($conn->query($updateSql) === TRUE) {
        echo "<script>alert('Gallery item updated successfully!'); window.location.href='admin_panel.php';</script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Update Gallery | Captured Moments</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #eef2f7;
      padding: 20px;
    }
    header {
      background: #4a90e2;
      color: white;
      padding: 20px;
      text-align: center;
    }
    .form-container {
      background: white;
      padding: 30px;
      border-radius: 8px;
      max-width: 600px;
      margin: 40px auto;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h2 {
      margin-bottom: 20px;
      color: #2c3e50;
    }
    label {
      font-weight: bold;
      margin-top: 10px;
      display: block;
    }
    input[type="text"], textarea, input[type="file"] {
      width: 100%;
      padding: 12px;
      margin-top: 5px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    button {
      background: #4a90e2;
      color: white;
      padding: 10px 20px;
      border: none;
      font-weight: bold;
      border-radius: 5px;
      cursor: pointer;
    }
    button:hover {
      background: #357ab7;
    }
    .preview {
      margin-top: 10px;
    }
    .preview img {
      width: 150px;
      border-radius: 6px;
      box-shadow: 0 0 6px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<header>
  <div class="logo">Captured Moments</div>
</header>

<div class="form-container">
  <h2>Update Gallery Item</h2>
  <form method="POST" enctype="multipart/form-data">
    <label>Title</label>
    <input type="text" name="title" value="<?= htmlspecialchars($row['title']) ?>" required>

    <label>Description</label>
    <textarea name="description" rows="5" required><?= htmlspecialchars($row['description']) ?></textarea>

    <label>Change Image (optional)</label>
    <input type="file" name="image">

    <div class="preview">
      <p>Current Image:</p>
      <img src="<?= htmlspecialchars($row['image']) ?>" alt="Current image">
    </div>

    <button type="submit">Update</button>
  </form>
</div>

</body>
</html>