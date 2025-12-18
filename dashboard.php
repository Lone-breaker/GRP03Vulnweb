<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Naweza Student Portal</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="navbar-brand">Naweza Portal</a>
            <ul class="nav-links">
                <li><a href="dashboard.php" style="color: var(--primary-blue);">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="main-content container">
        <div class="card">
            <h1>Welcome, <?php echo $_SESSION['full_name']; ?>!</h1>
            <p>You are logged in as: <strong><?php echo $_SESSION['username']; ?></strong></p>
            <hr style="margin: 1.5rem 0; border: 0; border-top: 1px solid #eee;">
            
            <div class="dashboard-grid">
                <!-- VULNERABILITY: IDOR Link -->
                <!-- The ID is directly exposed in the URL -->
                <div class="card" style="box-shadow: none; border: 1px solid #eee;">
                    <h3>My Profile</h3>
                    <p>View and edit your personal information.</p>
                    <a href="profile.php?id=<?php echo $_SESSION['user_id']; ?>" class="btn btn-primary">View Profile</a>
                </div>

                <div class="card" style="box-shadow: none; border: 1px solid #eee;">
                    <h3>Student Discussion</h3>
                    <p>Post feedback or comments.</p>
                    <a href="comments.php" class="btn btn-primary">Go to Forum</a>
                </div>

                <div class="card" style="box-shadow: none; border: 1px solid #eee;">
                    <h3>Upload Assignment/Photo</h3>
                    <p>Update your profile image.</p>
                    <a href="upload.php" class="btn btn-primary">Upload File</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
