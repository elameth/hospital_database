<?php
// index.php
require_once 'mysql_config.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Hospital DB Home</title>
  <style>
    body { font-family: Arial, sans-serif; max-width:800px; margin:2em auto; }
    h1,h2 { border-bottom:1px solid #ccc; padding-bottom:.3em; }
    ul { list-style:none; padding:0; }
    li { margin:.8em 0; }
    a.button {
      display:inline-block; padding:.4em .8em;
      background:#007bff; color:#fff;
      text-decoration:none; border-radius:4px;
      font-size:90%;
    }
  </style>
</head>
<body>
  <h1>Hospital DB Home</h1>

  <!-- Triggers Section -->
  <h2>Trigger Simulations</h2>
  <ul>
    <li>
      <strong>1. MarkRoomUnavailable</strong><br>
      (AFTER INSERT AllocatedTo → mark Occupied)
      <a class="button" href="simulate1.php">Simulate 1</a>
    </li>
    <li>
      <strong>2. AssignRandomNurse</strong><br>
      (AFTER INSERT Appointment → assign random nurse)
      <a class="button" href="simulate2.php">Simulate 2</a>
    </li>
    <li>
      <strong>3. MarkRoomAvailable</strong><br>
      (AFTER DELETE AllocatedTo → mark Available)
      <a class="button" href="simulate3.php">Simulate 3</a>
    </li>
  </ul>

  <!-- Stored Procedures Section -->
  <h2>Stored Procedures</h2>
  <ul>
    <?php
    $procs = $mysqli->query("
      SELECT ROUTINE_NAME
      FROM information_schema.ROUTINES
      WHERE ROUTINE_SCHEMA = 'hospital_db'
        AND ROUTINE_TYPE = 'PROCEDURE'
      ORDER BY ROUTINE_NAME
    ");
    while ($row = $procs->fetch_assoc()) {
        $name = htmlspecialchars($row['ROUTINE_NAME']);
        echo "<li><a href=\"procedure.php?name={$name}\">{$name}</a></li>";
    }
    ?>
  </ul>

  <!-- Link to Support Tickets -->
  <h2>Support</h2>
  <p>
    <?php if (isset($_SESSION['user'])): ?>
      <a href="dashboard.php" class="button">Go to Support Tickets &raquo;</a>
    <?php else: ?>
      <a href="login.php" class="button">Login to Access Support &raquo;</a>
    <?php endif; ?>
  </p>
</body>
</html>
