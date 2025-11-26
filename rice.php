<?php
session_start();

// If user is NOT logged in → redirect to login page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Define month data in PHP
$data = [
    "jan" => ["pesticide" => "Apply Urea (2kg/acre)", "task" => "Field preparation and irrigation check."],
    "feb" => ["pesticide" => "Spray Mancozeb", "task" => "Start sowing early varieties."],
    "mar" => ["pesticide" => "Carbofuran granules", "task" => "Weeding and pest control."],
    "apr" => ["pesticide" => "Neem oil spray", "task" => "Maintain water levels in fields."],
    "may" => ["pesticide" => "No major pesticide", "task" => "Harvest early crop varieties."],
    // add remaining months if needed
];

// Get selected month from GET parameter
$month = $_GET['month'] ?? '';
$info = $data[$month] ?? ["pesticide" => "No data", "task" => "No task recorded."];

// Month names for sidebar
$months = [
    "jan"=>"January","feb"=>"February","mar"=>"March","apr"=>"April",
    "may"=>"May","jun"=>"June","jul"=>"July","aug"=>"August",
    "sep"=>"September","oct"=>"October","nov"=>"November","dec"=>"December"
];
?>
<!DOCTYPE html>
<html>
<head>
  <title>Rice - Monthly Tasks</title>
  <style>
    /* Keep your original CSS unchanged */
    body {
      font-family: Arial, sans-serif;
      background-color: #f9f9f9;
    }

    table {
      width: 100%;
      height: 100vh;
    }

    td {
      vertical-align: top;
      padding: 20px;
    }

    .sidebar {
      background: #e0f2f1;
      width: 20%;
    }

    .content {
      background: white;
      border-radius: 10px;
      box-shadow: 0 0 8px rgba(0,0,0,0.1);
      padding: 30px;
    }

    .month-btn {
      width: 100%;
      padding: 10px;
      margin: 5px 0;
      border: none;
      border-radius: 5px;
      background-color: #4caf50;
      color: white;
      cursor: pointer;
    }

    .month-btn:hover {
      background-color: #45a049;
    }

    .add-note {
      background-color: #2196f3;
      color: white;
      border: none;
      padding: 5px 10px;
      border-radius: 5px;
      cursor: pointer;
    }

    textarea {
      width: 100%;
      margin-top: 10px;
    }

    .logout-btn {
      background-color: red;
      color: white;
      padding: 8px 10px;
      float: right;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
  </style>
</head>
<body>

  <button class="logout-btn" onclick="window.location.href='logout.php'">Logout</button>

  <table>
    <tr>
      <!-- Sidebar -->
      <td class="sidebar">
        <h3>Months</h3>
        <form>
          <?php
          foreach($months as $key => $name) {
              echo "<a href='?month=$key'><input type='button' class='month-btn' value='$name'></a>";
          }
          ?>
        </form>
      </td>

      <!-- Content Area -->
      <td class="content" id="infoArea">
        <?php if ($month): ?>
          <h2><?php echo strtoupper($month); ?></h2>
          <form method="post">
            <p><strong>Pesticide:</strong> <?php echo $info['pesticide']; ?></p>
            <p><strong>Task:</strong> <?php echo $info['task']; ?></p>
            <label><input type="checkbox" name="task_done"> Task Done</label>
            <br><br>
            <textarea name="note" placeholder="Write your note here..."></textarea>
            <br><br>
            <input type="submit" value="+ Add Note" class="add-note">
          </form>
        <?php else: ?>
          <h2>Select a month to view tasks</h2>
        <?php endif; ?>
      </td>
    </tr>
  </table>

</body>
</html>
