<?php
// Database connection
$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "test_db"; // Change as needed

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$username = $_POST['user'];
$email = $_POST['email'];
$password = $_POST['pass'];

// Basic validation
if (empty($username) || empty($email) || empty($password)) {
    echo "All fields are required.";
    exit();
}

// Insert into database (plain text password)
$sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $email, $password);

if ($stmt->execute()) {
    echo "Signup successful. <a href='login.html'>Login here</a>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>

