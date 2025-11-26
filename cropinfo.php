<?php
session_start();

// If the user is not logged in, redirect to login page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Crop Information</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      text-align: center;
    }

    table {
      width: 80%;
      margin: 40px auto;
      border-collapse: collapse;
      background-color: white;
      box-shadow: 0 0 5px rgba(0,0,0,0.2);
    }

    td, th {
      border: 1px solid #ddd;
      padding: 15px;
      text-align: left;
      vertical-align: top;
    }

    th {
      background-color: #4CAF50;
      color: white;
      text-align: center;
    }

    a {
      color: #4CAF50;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }

    input[type="button"] {
      background-color: #4CAF50;
      color: white;
      border: none;
      padding: 8px 12px;
      margin: 5px 0;
      cursor: pointer;
      border-radius: 5px;
      width: 100%;
    }

    input[type="button"]:hover {
      background-color: #45a049;
    }
  </style>
</head>
<body>

<!-- Optional: Logout button -->
<div style="text-align:right; margin:20px;">
  <a href="logout.php" style="background:#4CAF50; color:white; padding:8px 12px; border-radius:5px; text-decoration:none;">Logout</a>
</div>

<form>
  <table>
    <tr>
      <th style="width: 30%;">Crops</th>
      <th>Details</th>
    </tr>
    <tr>
      <td>
        <input type="button" value="Rice" onclick="showLinks('rice')">
        <input type="button" value="Coffee" onclick="showLinks('coffee')">
        <input type="button" value="Pepper" onclick="showLinks('pepper')">
      </td>
      <td id="infoCell">
        Click on a crop to see details here.
      </td>
    </tr>
  </table>
</form>

<script>
  function showLinks(crop) {
    let links = "";

    if (crop === "rice") {
      links = `
        <table>
          <tr><th>Rice Details</th></tr>
          <tr><td><a href="https://www.youtube.com/watch?v=kxAEiHCErSA" target="_blank">Initial Planting</a></td></tr>
          <tr><td><a href="https://www.youtube.com/watch?v=BqMv-p2QntM" target="_blank">Harvest</a></td></tr>
          <tr><td><a href="https://www.youtube.com/watch?v=XCmzEEBk5tA" target="_blank">Best Pesticide</a></td></tr>
        </table>`;
    } 
    else if (crop === "coffee") {
      links = `
        <table>
          <tr><th>Coffee Details</th></tr>
          <tr><td><a href="https://www.youtube.com/watch?v=KH-1olJd4po" target="_blank">Initial Planting</a></td></tr>
          <tr><td><a href="https://www.youtube.com/watch?v=evCf7YYZk3w" target="_blank">Harvest</a></td></tr>
          <tr><td><a href="https://www.youtube.com/watch?v=mmsBPFAmSuw" target="_blank">Best Pesticide</a></td></tr>
        </table>`;
    } 
    else if (crop === "pepper") {
      links = `
        <table>
          <tr><th>Pepper Details</th></tr>
          <tr><td><a href="https://www.youtube.com/watch?v=EnInaHMFM7Y" target="_blank">Initial Planting</a></td></tr>
          <tr><td><a href="https://www.youtube.com/watch?v=_HhcXT5RFA8" target="_blank">Harvest</a></td></tr>
          <tr><td><a href="https://www.youtube.com/watch?v=qCJpbNlUfLs" target="_blank">Best Pesticide</a></td></tr>
        </table>`;
    }

    document.getElementById("infoCell").innerHTML = links;
  }
</script>

</body>
</html>
