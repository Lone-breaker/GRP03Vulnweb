<?php
// VULNERABILITY: Information Disclosure
// Database credentials are exposed in this file.
// In a real scenario, this file might be accessible or committed to version control.
// Additionally, display_errors is ON, leaking path information and stack traces.

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$servername = "localhost";
$username = "root";
$password = ""; // Default XAMPP password, empty often.
$dbname = "naweza_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
