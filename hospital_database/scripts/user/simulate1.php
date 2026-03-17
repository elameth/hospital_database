<?php
// simulate1.php
require_once 'mysql_config.php';

$message = '';
if (isset($_POST['simulate'])) {
    $pid = 11;   // mock patient
    $rid = 111;  // mock room

    // ensure parent rows exist
    $mysqli->query("
      INSERT IGNORE INTO Patient (patient_id, name, contact_info, dob)
      VALUES ($pid, 'Mock Patient', 'mock@demo.com', '2000-01-01')
    ");
    $mysqli->query("
      INSERT IGNORE INTO RoomManagement (room_id, availabilityallocatedto_status)
      VALUES ($rid, 'Available')
    ");

    // now allocate
    try {
        $stmt = $mysqli->prepare(
            "INSERT INTO AllocatedTo (patient_id, room_id) VALUES (?, ?)"
        );
        $stmt->bind_param('ii', $pid, $rid);
        $stmt->execute();
        $message = "✅ INSERTED AllocatedTo(patient_id={$pid}, room_id={$rid}).<br>"
                 . "Trigger fired: room {$rid} should now be 'Occupied'.";
        $stmt->close();
    } catch (mysqli_sql_exception $e) {
        $message = "⚠️ Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>MarkRoomUnavailable</title>
</head>
<body>
  <h1>MarkRoomUnavailable</h1>
  <p>Inserts into <code>AllocatedTo</code>, triggering the room to be marked Occupied.</p>
  <form method="post">
    <button name="simulate">Run Case 1</button>
  </form>
  <?php if ($message): ?>
    <hr>
    <div><?= $message ?></div>
  <?php endif; ?>
  <p><a href="index.php">← Back to Home</a></p>
</body>
</html>
