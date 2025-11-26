<?php
session_start();

// ---- PROTECT PAGE ----
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Service</title>
</head>
<body style="background-color: #e6ffe6; font-family: Arial, sans-serif;">

    <h2 style="text-align:center; color: green;">Customer Service</h2>

    <table border="1" cellpadding="10" cellspacing="0" align="center">
        <tr>
            <th>Contact Type</th>
            <th>Details</th>
        </tr>
        <tr>
            <td>Phone Number</td>
            <td><a href="tel:+919876543210">+91 98765 43210</a></td>
        </tr>
        <tr>
            <td>Email</td>
            <td><a href="mailto:support@cropmanagement.com">support@cropmanagement.com</a></td>
        </tr>
    </table>

    <br>

    <!-- Back to Home button -->
    <center>
        <form action="homepage.php" method="get">
            <input type="submit" value="Back to Home" 
                   style="padding: 8px 15px; background: #40916c; color: white; border: none; border-radius: 5px; cursor: pointer;">
        </form>
    </center>

</body>
</html>
