<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$prices = [
    "rice" => 55,
    "coffee" => 120,
    "pepper" => 95
];

// If full form submitted → show Thank You
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['quantity'])) {
    $crop = $_POST["crop"];
    $quantity = $_POST["quantity"];
    $address = $_POST["address"];
    $price_per_kg = $prices[$crop] ?? 0;
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Thank You</title>
        <style>
            body { font-family: Arial, sans-serif; background-color: #f2f2f2; text-align: center; }
            table { margin: 40px auto; border-collapse: collapse; width: 50%; background-color: white; border-radius: 10px; box-shadow: 0 0 5px rgba(0,0,0,0.2); }
            td, th { padding: 20px; }
            th { background-color: #4CAF50; color: white; }
            input[type="button"] { background-color: #4CAF50; color: white; border: none; padding: 8px 16px; border-radius: 5px; cursor: pointer; }
            input[type="button"]:hover { background-color: #45a049; }
        </style>
    </head>
    <body>
    <table>
        <tr><th>Message</th></tr>
        <tr>
            <td>
                ✅ <b>Thank you!</b><br><br>
                Your crop request has been submitted.<br>
                <b>Crop:</b> <?= ucfirst($crop) ?><br>
                <b>Quantity:</b> <?= $quantity ?> kg<br>
                <b>Price per kg:</b> ₹<?= $price_per_kg ?><br>
                <b>Address:</b> <?= htmlspecialchars($address) ?><br><br>
                Our drivers will approach you shortly.
            </td>
        </tr>
        <tr>
            <td>
                <input type="button" value="Back" onclick="window.location='sell.php'">
            </td>
        </tr>
    </table>
    </body>
    </html>
    <?php
    exit;
}

// Read selected crop from GET (when user chooses a crop)
$selected_crop = $_GET['crop'] ?? '';
$price_text = "--";
if ($selected_crop && isset($prices[$selected_crop])) {
    $price_text = "₹" . $prices[$selected_crop] . " per kg";
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Crop Price Form</title>
  <style>
    body { font-family: Arial, sans-serif; background-color: #f2f2f2; text-align: center; }
    table { margin: 40px auto; border-collapse: collapse; width: 70%; background-color: white; border: 1px solid #ccc; border-radius: 10px; box-shadow: 0 0 5px rgba(0,0,0,0.2); }
    th, td { padding: 15px; border: 1px solid #ddd; }
    th { background-color: #4CAF50; color: white; }
    select, input[type="text"], input[type="number"] { width: 80%; padding: 5px; }
    input[type="submit"] { background-color: #4CAF50; color: white; border: none; padding: 8px 16px; border-radius: 5px; cursor: pointer; }
    input[type="submit"]:hover { background-color: #45a049; }
  </style>
</head>
<body>

  <h2>Select Crop</h2>

  <form action="sell.php" method="post">
    <table>
      <tr>
        <td><label for="crop">Crop:</label></td>
        <td>
          <select id="crop" name="crop" required onchange="window.location='sell.php?crop='+this.value">
            <option value="">-- Select a Crop --</option>
            <option value="rice" <?= $selected_crop=="rice"?"selected":"" ?>>Rice</option>
            <option value="coffee" <?= $selected_crop=="coffee"?"selected":"" ?>>Coffee</option>
            <option value="pepper" <?= $selected_crop=="pepper"?"selected":"" ?>>Pepper</option>
          </select>
        </td>
      </tr>
      <tr>
        <td><strong>Today's Price:</strong></td>
        <td><?= $price_text ?></td>
      </tr>
      <tr>
        <td><label for="quantity">Quantity (kg):</label></td>
        <td><input type="number" id="quantity" name="quantity" required></td>
      </tr>
      <tr>
        <td><label for="address">Address:</label></td>
        <td><input type="text" id="address" name="address" required></td>
      </tr>
      <tr>
        <td colspan="2">
          <input type="submit" value="Submit">
        </td>
      </tr>
    </table>
  </form>

</body>
</html>
