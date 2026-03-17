<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username']);
    $p = $_POST['password'];
    $q = new MongoDB\Driver\Query(['username' => $u]);
    $res = $mongoManager->executeQuery($usersCollection, $q)->toArray();
    if (count($res) && password_verify($p, $res[0]->password)) {
        $_SESSION['user'] = ['username' => $u, 'role' => $res[0]->role];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}

include 'header.php';
?>
<h2>Login</h2>
<?php if (!empty($error)): ?><p style="color:red;"><?= $error ?></p><?php endif ?>
<form method="post">
  Username: <input name="username" required><br>
  Password: <input type="password" name="password" required><br>
  <button type="submit">Login</button>
</form>
<?php include 'footer.php'; ?>
