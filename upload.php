<?php
// VULNERABILITY: Unrestricted File Upload
// No check on file extension or MIME type.
// Allows uploading .php files which provides Remote Code Execution (RCE).

include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["fileToUpload"])) {
    $target_dir = "uploads/";
    // VULNERABLE: Using original filename directly
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    
    // VULNERABLE: No validation checks
    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
        $filename = basename($_FILES["fileToUpload"]["name"]);
        $user_id = $_SESSION['user_id'];
        
        // Update DB
        $sql = "UPDATE users SET profile_image = '$filename' WHERE id = $user_id";
        $conn->query($sql);
        
        $message = "<div class='alert alert-info'>File has been uploaded successfully.</div>";
    } else {
        $message = "<div class='alert alert-danger'>Sorry, there was an error uploading your file.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload - Naweza Student Portal</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/script.js"></script>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="navbar-brand">Naweza Portal</a>
            <ul class="nav-links">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="main-content container">
        <div class="card" style="max-width: 600px; margin: 0 auto;">
            <h2>Upload Profile Picture</h2>
            <p>Select an image to upload for your profile.</p>
            
            <?php echo $message; ?>

            <form action="upload.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label class="form-label">Select image to upload:</label>
                    <input type="file" name="fileToUpload" id="fileToUpload" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">Upload Image</button>
            </form>
        </div>
    </div>
</body>
</html>
