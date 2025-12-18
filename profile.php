<?php
// VULNERABILITY: IDOR (Insecure Direct Object Reference)
// User can view any profile by changing the 'id' parameter in the URL.
// No check ensures the logged-in user owns the profile being viewed.

include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get ID from URL or default to current user (but URL overrides)
$id = isset($_GET['id']) ? $_GET['id'] : $_SESSION['user_id'];

// Fetch user data
$sql = "SELECT * FROM users WHERE id = $id"; // Also vulnerable to SQLi here if $id isn't cast to int, but IDOR is the focus logic.
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $user_data = $result->fetch_assoc();
} else {
    die("User not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile - Naweza Student Portal</title>
    <link rel="stylesheet" href="assets/style.css">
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
        <div class="card">
            <div class="profile-header">
                <!-- VULNERABILITY: Path Traversal / XSS potential if file name manipulated?? 
                     Mostly valid src unless uploaded file is evil. -->
                <img src="uploads/<?php echo $user_data['profile_image']; ?>" alt="Profile Image" class="profile-img" onerror="this.src='assets/default.png'"> 
                <!-- Note: Ensure default.png exists or pure alt text is fine. -->
                
                <div>
                    <h1><?php echo $user_data['full_name']; ?></h1>
                    <span style="background: var(--primary-blue); color: white; padding: 2px 8px; border-radius: 12px; font-size: 0.8rem;">
                        <?php echo ucfirst($user_data['role']); ?>
                    </span>
                </div>
            </div>

            <div class="profile-details">
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <div class="form-control" style="background: #eee;"><?php echo $user_data['username']; ?></div>
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <div class="form-control" style="background: #eee;"><?php echo $user_data['email']; ?></div>
                </div>
                <div class="form-group">
                    <label class="form-label">Member Since</label>
                    <div class="form-control" style="background: #eee;"><?php echo $user_data['reg_date']; ?></div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
