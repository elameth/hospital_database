<?php
require_once 'mysql_config.php';

$name = $_GET['name'] ?? '';
if (!$name) {
    die("No procedure specified.");
}

// Fetch IN-parameters
$stmt = $mysqli->prepare("
  SELECT PARAMETER_NAME
  FROM information_schema.PARAMETERS
  WHERE SPECIFIC_SCHEMA = 'hospital_db'
    AND SPECIFIC_NAME = ?
    AND PARAMETER_MODE = 'IN'
  ORDER BY ORDINAL_POSITION
");
$stmt->bind_param('s', $name);
$stmt->execute();
$res = $stmt->get_result();

$params = [];
while ($row = $res->fetch_assoc()) {
    // drop the leading '@' if any
    $params[] = ltrim($row['PARAMETER_NAME'], '@');
}
$stmt->close();

// Handle submission
$results = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_log("⚠️ Raw POST data: " . json_encode($_POST));
    foreach ($_POST as $key => $value) {
        error_log("Field [$key] = [$value]");
    }

    $types = str_repeat('s', count($params));
    $lookup = array_change_key_case($_POST, CASE_LOWER);
    $values = [];
    foreach ($params as $p) {
        $values[] = $lookup[strtolower($p)] ?? null;
    }

    error_log("📦 Final bound values for CALL `$name`: " . json_encode($values));
    $callSql = "CALL `$name`(" . implode(',', array_fill(0, count($params), '?')) . ")";
    $callStmt = $mysqli->prepare($callSql);
    $callStmt->bind_param($types, ...$values);
    $callStmt->execute();
    $results = $callStmt->get_result();
    $callStmt->close();
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Procedure: <?= htmlspecialchars($name) ?></title>
</head>
<body>
  <h1>Stored Procedure: <?= htmlspecialchars($name) ?></h1>
  <form method="post">
    <?php foreach ($params as $p): ?>
      <label><?= htmlspecialchars($p) ?>:
        <input name="<?= htmlspecialchars($p) ?>" required>
      </label><br>
    <?php endforeach; ?>
    <button type="submit">Execute</button>
  </form>

  <?php if ($results): ?>
    <h2>Results</h2>
    <?php if ($results->num_rows): ?>
      <table border="1" cellpadding="5" cellspacing="0">
        <tr>
          <?php // header row
          $fields = $results->fetch_fields();
          foreach ($fields as $f) {
              echo '<th>' . htmlspecialchars($f->name) . '</th>';
          }
          echo '</tr>';
          $results->data_seek(0);
          while ($row = $results->fetch_assoc()) {
              echo '<tr>';
              foreach ($row as $cell) {
                  echo '<td>' . htmlspecialchars($cell) . '</td>';
              }
              echo '</tr>';
          }
          ?>
      </table>
    <?php else: ?>
      <p>No rows returned.</p>
    <?php endif; ?>
  <?php endif; ?>

  <p><a href="index.php">&laquo; Back to Home</a></p>
</body>
</html>
