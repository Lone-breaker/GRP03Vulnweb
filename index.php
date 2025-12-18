<?php
// VULNERABILITY: Reflected XSS
// The 'search' parameter is echoed back to the user without sanitization.
// Payload example: <script>alert(1)</script>

include 'config.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Naweza Student Portal</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="navbar-brand">Naweza Portal</a>
            <ul class="nav-links">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php" class="btn-nav">Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <div class="main-content container">
        <div class="card" style="text-align: center; padding: 4rem 2rem;">
            <h1>Welcome to the Student E-Learning System</h1>
            <p>Access your courses, grades, and student profile.</p>
            <br>
            
            <form action="" method="GET" class="search-box" style="justify-content: center; max-width: 500px; margin: 0 auto;">
                <input type="text" name="search" class="form-control" placeholder="Search courses...">
                <button type="submit" class="btn btn-primary">Search</button>
            </form>

            <?php
            if (isset($_GET['search'])) {
                // VULNERABLE CODE: Echoing input directly
                echo "<p class='alert alert-info' style='margin-top: 1rem;'>You searched for: " . $_GET['search'] . "</p>";
            }
            ?>
        </div>

        <div class="dashboard-grid">
            <div class="card">
                <h3>Latest News</h3>
                <p>Welcome to the new semester! Please update your profile.</p>
            </div>
            <div class="card">
                <h3>System Status</h3>
                <p>All systems operational.</p>
            </div>
            <div class="card">
                <h3>Quick Links</h3>
                <a href="login.php">Student Login</a><br>
                <a href="register.php">New Registration</a>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            &copy; <?php echo date("Y"); ?> Naweza University. VULNERABLE LAB ENVIRONMENT.
        </div>
    </footer>
</body>
</html>
