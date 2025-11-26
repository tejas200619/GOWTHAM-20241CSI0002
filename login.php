<?php
session_start();

// If already logged in → go to homepage
if (isset($_SESSION['user_id'])) {
    header("Location: homepage.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login Page</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background: url('banner.jpg') no-repeat center center fixed;
      background-size: cover;
    }

    .banner {
      width: 100%;
      height: 250px;
    }

    .logo {
      display: block;
      margin: 30px auto 10px auto;
      width: 100px;
      height: 100px;
      border-radius: 50%;
      object-fit: cover;
    }

    .login-container {
      width: 320px;
      margin: 40px auto;
      background-color: rgba(255, 255, 255, 0.95);
      border: 2px solid green;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.4);
      position: relative;
      z-index: 2;
    }

    h2 {
      text-align: center;
      margin: 0;
    }

    label {
      display: block;
      margin-top: 10px;
    }

    input[type="text"],
    input[type="password"] {
      width: 95%;
      padding: 5px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    a {
      color: green;
      font-size: 14px;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }

    input[type="submit"] {
      width: 100%;
      margin-top: 15px;
      background-color: green;
      color: white;
      padding: 8px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    input[type="submit"]:hover {
      background-color: darkgreen;
    }

    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.3);
      z-index: 1;
    }
  </style>
</head>
<body>

  <div class="overlay"></div>

  <div class="banner"></div>

  <!-- FIXED: Removed D:/ path -->
  <img src="logo.jpg" alt="Website Logo" class="logo">

  <div class="login-container">

    <form action="authenticate.php" method="post">
      <h2>Login</h2>

      <label>Username:</label>
      <input type="text" name="username" required>

      <label>Password:</label>
      <input type="password" name="password" required>

      <div style="display: flex; justify-content: space-between; margin-top: 10px;">
        <a href="registration.php">Create Account</a>
        <a href="#">Forgot Password?</a>
      </div>

      <input type="submit" value="Submit">
    </form>
  </div>

</body>
</html>
