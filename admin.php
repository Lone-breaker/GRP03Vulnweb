<?php
session_start();
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check role
if ($_SESSION['role'] !== 'admin') {
    die("<div style='color:red; text-align:center; margin-top:50px;'><h1>403 Forbidden</h1><p>You do not have permission to access this page.</p></div>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Naweza</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="navbar" style="border-bottom: 3px solid #dc3545;">
        <div class="container">
            <a href="index.php" class="navbar-brand">Naweza Admin</a>
            <ul class="nav-links">
                <li><a href="dashboard.php">Back to Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="main-content container">
        <h1>Administrative Panel</h1>
        
        <div class="card">
            <h3>Registered Users</h3>
            <table style="width:100%; text-align:left; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #eee;">
                        <th style="padding:10px;">ID</th>
                        <th style="padding:10px;">Username</th>
                        <th style="padding:10px;">Email</th>
                        <th style="padding:10px;">Role</th>
                        <th style="padding:10px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM users";
                    $result = $conn->query($sql);

                    while($user = $result->fetch_assoc()) {
                        echo "<tr style='border-bottom: 1px solid #eee;'>";
                        echo "<td style='padding:10px;'>" . $user['id'] . "</td>";
                        echo "<td style='padding:10px;'>" . $user['username'] . "</td>";
                        echo "<td style='padding:10px;'>" . $user['email'] . "</td>";
                        echo "<td style='padding:10px;'>" . $user['role'] . "</td>";
                        // VULNERABLE: CSRF in delete
                        echo "<td style='padding:10px;'><a href='?delete=" . $user['id'] . "' style='color:red;'>Delete</a></td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <?php
        if (isset($_GET['delete'])) {
            $id = $_GET['delete'];
            $conn->query("DELETE FROM users WHERE id=$id"); // SQLi potential again
            echo "<script>window.location='admin.php';</script>";
        }
        ?>
    </div>
</body>
</html>
