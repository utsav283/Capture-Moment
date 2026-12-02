<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: AdminLogin.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "captured_moments");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Portfolio Delete
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $conn->query("DELETE FROM portfolio_items WHERE id = $delete_id");
    header("Location: admin_panel.php");
    exit();
}

// Handle Portfolio Insert
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_portfolio'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $uploadDir = 'images/portfolio/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $imageName = uniqid() . '_' . basename($_FILES['image']['name']);
    $imagePath = $uploadDir . $imageName;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
        $conn->query("INSERT INTO portfolio_items (title, image, description) VALUES ('$title', '$imagePath', '$description')");
        header("Location: admin_panel.php");
        exit();
    } else {
        echo "<p style='color:red;'>❌ Portfolio image upload failed.</p>";
    }
}

// Handle Gallery Delete
if (isset($_GET['delete_gallery_id'])) {
    $delete_id = $_GET['delete_gallery_id'];
    $conn->query("DELETE FROM gallery_images WHERE id = $delete_id");
    header("Location: admin_panel.php");
    exit();
}

// Handle Gallery Insert
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_gallery'])) {
    $galleryTitle = $_POST['gallery_title'];
    $galleryDesc = $_POST['gallery_description'];
    $uploadDir = 'images/gallery/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $imageName = uniqid() . '_' . basename($_FILES['gallery_image']['name']);
    $imagePath = $uploadDir . $imageName;

    if (move_uploaded_file($_FILES['gallery_image']['tmp_name'], $imagePath)) {
        $sql = "INSERT INTO gallery_images (title, description, image) VALUES ('$galleryTitle', '$galleryDesc', '$imagePath')";
        if ($conn->query($sql) === TRUE) {
            header("Location: admin_panel.php");
            exit();
        } else {
            echo "<p style='color:red;'>❌ Error: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color:red;'>❌ Gallery image upload failed.</p>";
    }
}

// Fetch All Items
$portfolioItems = $conn->query("SELECT * FROM portfolio_items ORDER BY id DESC");
$galleryItems = $conn->query("SELECT * FROM gallery_images ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel | Captured Moments</title>
    <link rel="stylesheet" href="admin_panel.css">

</head>

<body>
<header>
    <div class="logo">Captured Moments - Admin Panel</div>
    <div>
        <a href="Home.php" class="btn">🏠 Back to Home</a>
        <a href="AdminLogout.php" class="btn">🚪 Logout</a>
    </div>
</header>

<!-- ========== Portfolio Section ========== -->
<section>
    <h2>Manage Portfolio</h2>
    <table>
        <tr>
            <th>Title</th>
            <th>Image</th>
            <th>Description</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $portfolioItems->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><img src="<?= htmlspecialchars($row['image']) ?>" alt="portfolio image"></td>
                <td><?= htmlspecialchars($row['description']) ?></td>
                <td class="action-links">
                    <a href="read_portfolio.php?id=<?= $row['id'] ?>&type=portfolio">Read</a>
                    <a href="update_portfolio.php?id=<?= $row['id'] ?>&type=portfolio">Update</a>
                    <a href="?delete_id=<?= $row['id'] ?>" onclick="return confirm('Delete this portfolio item?');">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>

    <h3>Add Portfolio Item</h3>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Title" required>
        <textarea name="description" placeholder="Description" required></textarea>
        <input type="file" name="image" accept="image/*" required>
        <button type="submit" name="add_portfolio">Add to Portfolio</button>
    </form>
</section>

<!-- ========== Gallery Section ========== -->
<section>
    <h2>Manage Gallery</h2>
    <table>
        <tr>
            <th>Title</th>
            <th>Image</th>
            <th>Description</th>
            <th>Action</th>
        </tr>
        <?php while ($img = $galleryItems->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($img['title']) ?></td>
                <td><img src="<?= htmlspecialchars($img['image']) ?>" alt="gallery image"></td>
                <td><?= htmlspecialchars($img['description']) ?></td>
                <td class="action-links">
                    <a href="read_gallery.php?id=<?= $img['id'] ?>&type=gallery">Read</a>
                    <a href="update_gallery.php?id=<?= $img['id'] ?>&type=gallery">Update</a>
                    <a href="?delete_gallery_id=<?= $img['id'] ?>" onclick="return confirm('Delete this image?');">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>

    <h3>Add New Gallery Image</h3>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="gallery_title" placeholder="Title" required>
        <textarea name="gallery_description" placeholder="Description" required></textarea>
        <input type="file" name="gallery_image" accept="image/*" required>
        <button type="submit" name="add_gallery">Upload to Gallery</button>
    </form>
</section>

<!-- ========== Contact Messages Section ========== -->
<section>
    <h2>Contact Messages</h2>
    <table>
        <tr>
            <th>Full Name</th>
            <th>Email</th>
            <th>Message</th>
        </tr>
        <?php
        $messages = $conn->query("SELECT * FROM contact_messages ORDER BY id DESC");
        while ($msg = $messages->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($msg['fullname']) ?></td>
                <td><?= htmlspecialchars($msg['email']) ?></td>
                <td><?= nl2br(htmlspecialchars($msg['message'])) ?></td>
            </tr>
        <?php } ?>
    </table>
</section>
</body>
</html>
