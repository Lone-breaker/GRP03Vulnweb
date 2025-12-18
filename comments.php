<?php
// VULNERABILITY: Stored XSS & CSRF
// 1. Comments are displayed without sanitization (htmlspecialchars).
// 2. No CSRF token protects the form submission.

include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $comment = $_POST['comment'];
    $user_id = $_SESSION['user_id'];
    
    // VULNERABLE: SQL Injection potential + Storing XSS payload
    $sql = "INSERT INTO comments (user_id, comment) VALUES ('$user_id', '$comment')";
    $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Comments - Naweza Student Portal</title>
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
            <h2>Student Discussion Board</h2>
            <p>Share your thoughts with other students.</p>

            <form method="POST" action="" style="margin-bottom: 2rem;">
                <div class="form-group">
                    <textarea name="comment" class="form-control" rows="3" placeholder="Write a comment..."></textarea>
                </div>
                <!-- VULNERABILITY: No CSRF Token -->
                <button type="submit" class="btn btn-primary">Post Comment</button>
            </form>

            <hr>
            <h3>Recent Comments</h3>
            <br>
            
            <?php
            // Fetch comments
            $sql = "SELECT comments.comment, users.username, comments.created_at 
                    FROM comments 
                    JOIN users ON comments.user_id = users.id 
                    ORDER BY comments.created_at DESC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<div class='comment'>";
                    echo "<div class='comment-meta'>Posted by <strong>" . $row['username'] . "</strong> on " . $row['created_at'] . "</div>";
                    // VULNERABLE: Outputting raw HTML/Scripts
                    echo "<div class='comment-body'>" . $row['comment'] . "</div>"; 
                    echo "</div>";
                }
            } else {
                echo "<p>No comments yet.</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>
