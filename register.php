<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "crop_management");

// Check connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Collect form data
$username = $_POST['username'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

// Validate passwords
if ($password !== $confirm) {
    echo "<script>alert('Passwords do not match!'); window.location.href='registration.php';</script>";
    exit();
}

// Hash password
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Insert into DB
$sql = "INSERT INTO users (username, phone, email, password)
        VALUES ('$username', '$phone', '$email', '$hashed')";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Registration Successful! Please Login.'); window.location.href='login.php';</script>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
