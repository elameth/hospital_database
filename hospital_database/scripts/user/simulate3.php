<?php
// simulate3.php
require_once 'mysql_config.php';

$message = '';
if (isset($_POST['simulate'])) {
    $pid = 11;   // same as Case 1
    $rid = 111;  // same as Case 1

    try {
        $stmt = $mysqli->prepare("
          DELETE FROM AllocatedTo
          WHERE patient_id = ? AND room_id = ?
        ");
        $stmt->bind_param('ii', $pid, $rid);
        $stmt->execute();
        $message = "✅ DELETED AllocatedTo(patient_id={$pid}, room_id={$rid}).<br>"
                 . "Trigger fired: room {$rid} should now be 'Available'.";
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
  <title>MarkRoomAvailable</title>
</head>
<body>
  <h1>MarkRoomAvailable</h1>
  <p>Deletes from <code>AllocatedTo</code>, triggering the room to be marked Available.</p>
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
