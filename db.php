<?php
$host = "localhost";   // always localhost in XAMPP
$user = "root";        // default MySQL user
$pass = "";            // default password is empty in XAMPP
$db   = "my_login_db"; // your database name

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
} else {
  // Optional: uncomment this line to test
  // echo "Database connected successfully!";
}
?>
