<?php
$servername = "localhost";
$username = "root";   // default in XAMPP
$password = "";       // default empty
$database = "backend_lab";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
// echo "Connected Successfully"; // Uncomment to test
?>
