<?php
// ----------------------
// File: view_ticket.php
// ----------------------
require_once 'config.php';
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'] ?? '';
if (!$id) {
    die('No ticket specified.');
}

try {
    $objId = new MongoDB\BSON\ObjectId($id);
} catch (Exception $e) {
    die('Invalid ticket ID.');
}

// Handle admin close action
if (
    isset($_SESSION['user'], $_GET['action']) &&
    $_SESSION['user']['role'] === 'admin' &&
    $_GET['action'] === 'close'
) {
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->update(
        ['_id' => $objId],
        ['$set' => ['status' => false, 'updated_at' => new MongoDB\BSON\UTCDateTime()]]
    );
    $mongoManager->executeBulkWrite($ticketsCollection, $bulk);
    header("Location: view_ticket.php?id=$id");
    exit;
}

// Fetch ticket
$q  = new MongoDB\Driver\Query(['_id' => $objId]);
$rs = $mongoManager->executeQuery($ticketsCollection, $q)->toArray();
if (!count($rs)) {
    die('Ticket not found.');
}
$ticket = $rs[0];
$me     = $_SESSION['user'];

// Handle comment (both user and admin)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $ticket->status) {
    $msg = trim($_POST['comment'] ?? '');
    if ($msg) {
        $comment = [
            'author'     => $me['username'],
            'message'    => substr($msg, 0, 5000),
            'created_at' => new MongoDB\BSON\UTCDateTime()
        ];
        $bulk = new MongoDB\Driver\BulkWrite;
        $bulk->update(
            ['_id' => $objId],
            [
                '$push' => ['comments'   => $comment],
                '$set'  => ['updated_at' => new MongoDB\BSON\UTCDateTime()]
            ]
        );
        $mongoManager->executeBulkWrite($ticketsCollection, $bulk);
        header("Location: view_ticket.php?id=$id");
        exit;
    }
}

include 'header.php';
?>
<h2><?= htmlspecialchars($ticket->subject) ?></h2>
<p>
  Type: <?= htmlspecialchars($ticket->type) ?><br>
  Status: <?= $ticket->status ? 'Active' : 'Resolved' ?><br>
  By <?= htmlspecialchars($ticket->username) ?> at <?= $ticket->created_at ?>
</p>
<blockquote><?= nl2br(htmlspecialchars($ticket->message)) ?></blockquote>

<h3>Comments</h3>
<?php if (!empty($ticket->comments)): ?>
  <?php foreach ($ticket->comments as $c): ?>
    <div class="ticket-box">
      <em><?= htmlspecialchars($c->author) ?> @ <?= $c->created_at ?></em><br>
      <?= nl2br(htmlspecialchars($c->message)) ?>
    </div>
  <?php endforeach; ?>
<?php else: ?>
  <p>No comments yet.</p>
<?php endif; ?>

<?php if ($ticket->status): ?>
  <h3>Add Comment</h3>
  <form method="post">
    <textarea name="comment" rows="4" cols="60" required maxlength="5000"></textarea><br>
    <button type="submit">Comment</button>
  </form>
<?php endif; ?>

<?php if ($me['role'] === 'admin' && $ticket->status): ?>
  <form method="get" action="view_ticket.php">
    <input type="hidden" name="id" value="<?= $id ?>">
    <input type="hidden" name="action" value="close">
    <button onclick="return confirm('Are you sure you want to close this ticket?')">Close Ticket</button>
  </form>
<?php endif; ?>

<?php include 'footer.php'; ?>
