<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username']);
    $p = $_POST['password'];
    // fetch user
    $q   = new MongoDB\Driver\Query(['username' => $u]);
    $res = $mongoManager->executeQuery($usersCollection, $q)->toArray();

    // check password and ensure role is 'admin'
    if (count($res) &&
        password_verify($p, $res[0]->password) &&
        $res[0]->role === 'admin'
    ) {
        $_SESSION['user'] = ['username' => $u, 'role' => 'admin'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Invalid admin credentials.";
    }
}

include 'header.php';
?>
<h2>Admin Login</h2>
<?php if (!empty($error)): ?>
  <p style="color:red;"><?= $error ?></p>
<?php endif ?>
<form method="post">
  Username: <input name="username" required><br>
  Password: <input type="password" name="password" required><br>
  <button type="submit">Login as Admin</button>
</form>
<?php include 'footer.php'; ?>
