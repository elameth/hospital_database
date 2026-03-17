<?php
require_once 'config.php';
if (!isset($_SESSION['user'])) header('Location: login.php');

// Handle ticket deletion (admin only)
if (isset($_SESSION['user'], $_GET['delete']) && $_SESSION['user']['role'] === 'admin') {
    $delId = new MongoDB\BSON\ObjectId($_GET['delete']);
    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->delete(['_id' => $delId]);
    $mongoManager->executeBulkWrite($ticketsCollection, $bulk);
    header('Location: dashboard.php'); exit;
}

// Filtering
$filter = [];
if ($_SESSION['user']['role'] === 'user') {
    $filter['username'] = $_SESSION['user']['username'];
} else {
    if (isset($_GET['filter']) && $_GET['filter'] === 'resolved') {
        $filter['status'] = false;
    } elseif (!isset($_GET['filter']) || $_GET['filter'] === 'active') {
        $filter['status'] = true;
    }
}

$options = ['sort' => ['status' => -1, 'created_at' => -1]];
$q = new MongoDB\Driver\Query($filter, $options);
$tickets = $mongoManager->executeQuery($ticketsCollection, $q)->toArray();

include 'header.php';
?>
<h2>Dashboard</h2>
<p>
  <?php if ($_SESSION['user']['role'] === 'admin'): ?>
    <a href="dashboard.php?filter=active">Active</a> |
    <a href="dashboard.php?filter=resolved">Resolved</a> |
    <a href="dashboard.php?filter=all">All</a>
  <?php else: ?>
    <a href="dashboard.php">My Tickets</a>
  <?php endif ?>
</p>
<?php if (!$tickets): ?>
  <p>No tickets found.</p>
<?php else: foreach ($tickets as $t): ?>
  <div class="ticket-box">
    <strong>[<?= $t->status ? 'Active' : 'Resolved' ?>]</strong>
    <a href="view_ticket.php?id=<?= $t->_id ?>"><?= htmlspecialchars($t->subject) ?></a><br>
    Type: <?= htmlspecialchars($t->type) ?><br>
    By: <?= htmlspecialchars($t->username) ?> at <?= $t->created_at ?><br>
  </div>
<?php endforeach; endif ?>
<?php include 'footer.php'; ?>
