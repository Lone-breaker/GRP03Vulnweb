<?php
// VULNERABILITY: SQL Injection (Auth Bypass)
// The login query is constructed using string concatenation.
// Exploit: ' OR '1'='1' -- 

include 'config.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // VULNERABLE SQL QUERY
    // No prepared statements, direct interpolation
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    
    // Execute query
    $result = $conn->query($sql);

    // If we find a match
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // VULNERABILITY: Weak Session Management
        // Just storing ID and simple data, no regeneration of ID, no secure flags (setup dependent)
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['full_name'] = $row['full_name'];
        $_SESSION['role'] = $row['role'];

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Naweza Student Portal</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="navbar-brand">Naweza Portal</a>
        </div>
    </nav>

    <div class="main-content container">
        <div class="card auth-container">
            <h2>Student Login</h2>
            <p>Please log in to access your dashboard.</p>
            
            <?php 
            if(isset($_GET['registered'])) echo "<div class='alert alert-info'>Registration successful. Please login.</div>";
            if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; 
            ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
            <p style="margin-top: 1rem; text-align: center;">
                Don't have an account? <a href="register.php">Sign Up</a>
            </p>
        </div>
    </div>
</body>
</html>
