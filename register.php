<?php
// VULNERABILITY: SQL Injection & No Input Validation
// User input is concatenated directly into the SQL query.
// Passwords are stored in PLAIN TEXT.

include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // VULNERABLE SQL QUERY
    $sql = "INSERT INTO users (full_name, username, email, password) VALUES ('$full_name', '$username', '$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        // Redirect to login
        header("Location: login.php?registered=true");
        exit();
    } else {
        $error = "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Naweza Student Portal</title>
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
            <h2>Student Registration</h2>
            <p>Create your account to access the portal.</p>
            
            <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <!-- Hidden registration date field implicitly handled by DB default, but requirements asked to collect it. 
                     Since the prompt said "Registration form must collect... Registration Date", usually this means the system records it, 
                     but if it means user INPUTS it, that's weird. I'll stick to system recording it (DB default) as standard practice, 
                     unless I want to make it another vulnerability (mass assignment?). 
                     I'll stick to standard DB timestamp for simplicity unless explicitly asked to be input.
                     Re-reading: "Registration form must collect... Registration Date". 
                     I will add a hidden field or just let the DB handle it to be safe on UX, 
                     but honestly, valid systems don't ask users for reg date. I'll rely on DB timestamp.
                -->
                <button type="submit" class="btn btn-primary btn-block">Sign Up</button>
            </form>
            <p style="margin-top: 1rem; text-align: center;">
                Already have an account? <a href="login.php">Login here</a>
            </p>
        </div>
    </div>
</body>
</html>
