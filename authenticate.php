<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "crop_management");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Get login form data
$username = trim($_POST['username']);
$password = $_POST['password'];

// Prepared statement to fetch user
$stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 1) {

    // Bind result (id, hashed password)
    $stmt->bind_result($user_id, $hashed_password);
    $stmt->fetch();

    // Validate password
    if (password_verify($password, $hashed_password)) {

        // Store login data in session
        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $username;

        header("Location: homepage.php");
        exit();
    } else {
        echo "<script>alert('Incorrect Password'); window.location.href='login.php';</script>";
        exit();
    }

} else {
    echo "<script>alert('Username does not exist!'); window.location.href='login.php';</script>";
}

$stmt->close();
$conn->close();
?>
