<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Support Ticket System</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 800px; margin: auto; padding: 1em; }
    nav a { margin-right: 1em; }
    .ticket-box { border: 1px solid #ccc; padding: 1em; margin: 1em 0; }
  </style>
</head>
<body>
<nav>
  <?php if (isset($_SESSION['user'])): ?>
    Hello, <?= htmlspecialchars($_SESSION['user']['username']) ?> |
    <a href="dashboard.php">Dashboard</a> |
    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
      <a href="dashboard.php?filter=all">All Tickets</a> |
    <?php endif ?>
    <a href="create_ticket.php">New Ticket</a> |
    <a href="logout.php">Logout</a>
  <?php else: ?>
    <a href="login.php">Login</a> |
    <a href="admin_login.php">Admin Login</a> |
    <a href="register.php">Register</a>
  <?php endif ?>
</nav>
<hr>
