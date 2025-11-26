<?php
session_start();

// ------ PROTECT PAGE ------
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Account Page</title>
</head>
<body style="background-color: #e6ffe6; font-family: Arial, sans-serif;">

    <h2 style="text-align: center; color: green;">Account Information</h2>

    <form action="logout.php" method="post">
        <table border="1" cellpadding="10" cellspacing="0" align="center">
            <tr>
                <td><b>Name:</b></td>
                <!-- Fetching your logged-in username -->
                <td><?php echo htmlspecialchars($_SESSION['username']); ?></td>
            </tr>

            <tr>
                <td><b>Phone Number:</b></td>
                <td>8147495981</td>
            </tr>

            <tr>
                <td><b>Email:</b></td>
                <td>farmerhelper@gmail.com</td>
            </tr>

            <tr>
                <td colspan="2" style="text-align: center;">
                    <input type="submit" value="Logout" 
                           style="background-color: red; color: white; padding: 8px 16px; border: none; cursor: pointer;">
                </td>
            </tr>
        </table>
    </form>

</body>
</html>
