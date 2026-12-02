<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "captured_moments");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get portfolio item ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle update on form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);

    // Handle image upload if a new image is uploaded
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "images/";
        $image_name = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);

        $update = "UPDATE portfolio_items SET title='$title', description='$description', image='$target_file' WHERE id=$id";
    } else {
        $update = "UPDATE portfolio_items SET title='$title', description='$description' WHERE id=$id";
    }

    if ($conn->query($update) === TRUE) {
        echo "<script>alert('Portfolio item updated successfully.'); window.location.href='admin_panel.php';</script>";
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

// Fetch current data for the form
$sql = "SELECT * FROM portfolio_items WHERE id = $id";
$result = $conn->query($sql);
$item = $result->fetch_assoc();

if (!$item) {
    echo "Portfolio item not found.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Update Portfolio Item</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 30px;
      max-width: 700px;
      margin: auto;
      background-color: #f0f0f0;
    }
    h2 {
      text-align: center;
    }
    form {
      background: white;
      padding: 20px;
      border-radius: 8px;
    }
    input[type="text"], textarea {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    input[type="file"] {
      margin-bottom: 20px;
    }
    .btn {
      background-color: #2196F3;
      color: white;
      padding: 10px 20px;
      text-decoration: none;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    .btn:hover {
      background-color: #0b7dda;
    }
    .preview-img {
      max-width: 100%;
      max-height: 250px;
      margin-top: 10px;
      border-radius: 5px;
      box-shadow: 0 0 5px #aaa;
    }
  </style>
</head>
<body>

  <h2>Update Portfolio Item</h2>

  <form action="update_portfolio.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
    <label>Title:</label>
    <input type="text" name="title" required value="<?php echo htmlspecialchars($item['title']); ?>">

    <label>Description:</label>
    <textarea name="description" rows="5" required><?php echo htmlspecialchars($item['description']); ?></textarea>

    <label>Current Image:</label><br>
    <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="Current Image" class="preview-img"><br><br>

    <label>Upload New Image (optional):</label>
    <input type="file" name="image">

    <button type="submit" class="btn">Update</button>
  </form>

</body>
</html>
