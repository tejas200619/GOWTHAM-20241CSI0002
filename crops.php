<?php
// -----------------------------------------
// SESSION PROTECTION
// -----------------------------------------
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Farming Crops</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      text-align: center;
    }

    table {
      margin: 50px auto;
      border-collapse: separate;
      border-spacing: 20px;
    }

    td {
      background: white;
      border-radius: 15px;
      box-shadow: 0 0 8px rgba(0,0,0,0.2);
      width: 250px;
      padding: 10px;
      text-align: center;
      transition: 0.3s;
    }

    td:hover {
      transform: scale(1.03);
    }

    img {
      width: 100%;
      height: 180px;
      border-radius: 10px;
      object-fit: cover;
    }

    a {
      text-decoration: none;
      color: black;
      font-weight: bold;
    }

    a:hover {
      color: green;
    }
  </style>
</head>
<body>

  <h1>Farming Crops</h1>

  <table>
    <tr>
      <td>
        <a href="rice.php">
          <img src="rice.jpg" alt="Rice">
        </a><br>
        <a href="rice.php">Rice</a>
      </td>

      <td>
       <a href="rice.php">
                <img src="coffee.jpg" alt="Coffee">
            </a><br>
            <a href="rice.php">Coffee</a>
        </td>

      <td>
        <a href="rice.php">
          <img src="pepper.jpg" alt="Pepper">
        </a><br>
        <a href="rice.php">Pepper</a>
      </td>
    </tr>
  </table>

</body>
</html>
