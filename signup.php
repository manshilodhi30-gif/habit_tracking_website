<?php
include "db.php";

$username = $_POST['name'];   // matches <input name="name">
$password = $_POST['signupPassword'];

// Check if username exists
$sql = "SELECT * FROM users WHERE username='$username'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "exists";
} else {
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$hashed')";
    if ($conn->query($sql) === TRUE) {
        echo "success";
    } else {
        // ✅ Debugging: print the query + error
        echo "error: " . $conn->error . " | SQL: " . $sql;
    }
}
?>
