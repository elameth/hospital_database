<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username']);
    $p = $_POST['password'];
    if (strlen($u) < 3 || strlen($p) < 6) {
        $error = "Username must be ≥3 chars, password ≥6 chars.";
    } else {
        $q = new MongoDB\Driver\Query(['username' => $u]);
        $rows = $mongoManager->executeQuery($usersCollection, $q)->toArray();
        if (count($rows)) {
            $error = "Username already taken.";
        } else {
            $bulk = new MongoDB\Driver\BulkWrite;
            $bulk->insert([
                'username' => $u,
                'password' => password_hash($p, PASSWORD_DEFAULT),
                'role'     => 'user',
                'created_at' => new MongoDB\BSON\UTCDateTime()
            ]);
            $mongoManager->executeBulkWrite($usersCollection, $bulk);
            header('Location: login.php');
            exit;
        }
    }
}

include 'header.php';
?>
<h2>Register</h2>
<?php if (!empty($error)): ?><p style="color:red;"><?= $error ?></p><?php endif ?>
<form method="post">
  Username: <input name="username" required><br>
  Password: <input type="password" name="password" required><br>
  <button type="submit">Register</button>
</form>
<?php include 'footer.php'; ?>
