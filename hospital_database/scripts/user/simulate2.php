<?php
// simulate2.php
require_once 'mysql_config.php';

$message = '';
if (isset($_POST['simulate'])) {
    $aid = 100;               // mock appointment ID
    $date = date('Y-m-d');    // today’s date
    $time = date('H:i:s');    // now
    $status = 'Scheduled';
    $pid = 12;                // mock patient
    $did = 1;                 // existing doctor

    // ensure mock patient exists
    $mysqli->query("
      INSERT IGNORE INTO Patient (patient_id, name, contact_info, dob)
      VALUES ($pid, 'Demo Patient', 'demo@demo.com', '2001-02-02')
    ");

    try {
        $stmt = $mysqli->prepare("
          INSERT INTO Appointment
            (appointment_id, appointment_date, appointment_time, status, patient_id, doctor_id)
          VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param('isssii', $aid, $date, $time, $status, $pid, $did);
        $stmt->execute();
        $message = "✅ INSERTED Appointment(id={$aid}, patient={$pid}, doctor={$did}, {$date} {$time}).<br>"
                 . "Trigger fired: a random nurse should have been assigned.";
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
  <title>AssignRandomNurse</title>
</head>
<body>
  <h1>AssignRandomNurse</h1>
  <p>Inserts into <code>Appointment</code>, triggering assignment of a random nurse.</p>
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
