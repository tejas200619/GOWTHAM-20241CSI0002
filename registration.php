<!DOCTYPE html>
<html>
<head>
    <title>Registration Page</title>
</head>
<body style="background-color: #e6ffe6; font-family: Arial, sans-serif;">

    <!-- Logo at top center -->
    <div align="center">
        <img src="logo.jpg" alt="Logo" width="100" height="100">
    </div>

    <h2 align="center" style="color: green;">Registration Form</h2>

    <form action="register.php" method="post">
        <table border="1" cellpadding="10" cellspacing="0" align="center" style="background-color: white;">
            <tr>
                <td>Username:</td>
                <td><input type="text" name="username" required></td>
            </tr>

            <tr>
                <td>Phone Number:</td>
                <td><input type="text" name="phone" required></td>
            </tr>

            <tr>
                <td>Email:</td>
                <td><input type="email" name="email" required></td>
            </tr>

            <tr>
                <td>Password:</td>
                <td><input type="password" name="password" required></td>
            </tr>

            <tr>
                <td>Confirm Password:</td>
                <td><input type="password" name="confirm_password" required></td>
            </tr>

            <tr>
                <td colspan="2" align="center">
                    <input type="submit" value="Register">
                </td>
            </tr>
        </table>
    </form>

</body>
</html>
