<?php
require_once 'config.php';
if (!isset($_SESSION['user'])) header('Location: login.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sub  = trim($_POST['subject']);
    $type = trim($_POST['type']);
    $msg  = trim($_POST['message']);
    if (!$sub || !$type || !$msg) {
        $error = "All fields are required.";
    } else {
        $bulk = new MongoDB\Driver\BulkWrite;
        $bulk->insert([
            'username'   => $_SESSION['user']['username'],
            'subject'    => substr($sub, 0, 255),
            'type'       => substr($type, 0, 100),
            'message'    => substr($msg, 0, 10000),
            'status'     => true,  // active
            'comments'   => [],
            'created_at' => new MongoDB\BSON\UTCDateTime(),
            'updated_at' => new MongoDB\BSON\UTCDateTime(),
        ]);
        $mongoManager->executeBulkWrite($ticketsCollection, $bulk);
        header('Location: dashboard.php'); exit;
    }
}
include 'header.php';
?>
<h2>New Ticket</h2>
<?php if (!empty($error)): ?><p style="color:red;"><?= $error ?></p><?php endif ?>
<form method="post">
  Subject: <input name="subject" required maxlength="255"><br>
  Problem Type: <input name="type" required maxlength="100"><br>
  Message:<br>
  <textarea name="message" required rows="6" cols="60" maxlength="10000"></textarea><br>
  <button type="submit">Submit Ticket</button>
</form>
<?php include 'footer.php'; ?>
