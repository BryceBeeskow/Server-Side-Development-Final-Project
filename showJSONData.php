<?php
function safe($s) { return htmlentities($s, ENT_QUOTES, 'UTF-8'); }

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = 'mysql';
$dbName = 'GamePlan';

$mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($mysqli->connect_errno) {
    die('<p style="color:red; text-align:center;">DB connection failed: ' . safe($mysqli->connect_error) . '</p>');
}

$data = [];
$sql = "CALL spGetRegistrations()";

if ($res = $mysqli->query($sql)) {
    while ($row = $res->fetch_assoc()) {
        $row['needUniform'] = (int)$row['needUniform'];
        $row['allowPhoto']  = (int)$row['allowPhoto'];
        $row['paid']        = (int)$row['paid'];
        $data[] = $row;
    }
    $res->free();
} else {
    $fallback = "
        SELECT r.registrationID,
               CONCAT(p.firstName, ' ', p.lastName) AS playerName,
               e.eventName,
               r.registrationDate,
               r.paid,
               r.role,
               r.needUniform,
               r.allowPhoto,
               r.colorPref
        FROM Registrations r
        JOIN Players p ON r.playerID = p.playerID
        JOIN Events e ON r.eventID = e.eventID
        ORDER BY r.registrationDate DESC
    ";
    if ($res2 = $mysqli->query($fallback)) {
        while ($row = $res2->fetch_assoc()) {
            $row['needUniform'] = (int)$row['needUniform'];
            $row['allowPhoto']  = (int)$row['allowPhoto'];
            $row['paid']        = (int)$row['paid'];
            $data[] = $row;
        }
        $res2->free();
    } else {
        die('<p style="color:red; text-align:center;">Query failed: ' . safe($mysqli->error) . '</p>');
    }
}

while ($mysqli->more_results() && $mysqli->next_result()) {}
$mysqli->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>GamePlan — JSON Data</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header><h1>GamePlan - Registrations (JSON)</h1></header>

<nav>
  <a href="index.html">Home</a> |
  <a href="readMe.html" target="_blank">Project ReadMe</a> |
  <a href="register.php" target="_blank">Register</a> |
  <a href="showRegistrations.php" target="_blank">View Registrations</a> |
  <a href="createStoredProcedures.php">Create Stored Procedures</a> |
  <a href="showProcedure.php">Show Procedures</a> |
  <a href="processRegistration.php">Process Registration</a>
  <a href="showJSONData.php">Show JSON Data</a> 
</nav>

<main>
<h2>JSON Data Retrieved</h2>

<?php if (empty($data)): ?>
  <p>No registration data found.</p>
<?php else: ?>
  <table border="1" cellpadding="6" cellspacing="0" style="margin:0 auto;">
    <tr>
      <th>ID</th><th>Player</th><th>Event</th><th>Date</th><th>Paid</th>
      <th>Role</th><th>Uniform</th><th>Photos</th><th>Color</th>
    </tr>
    <?php foreach ($data as $r): ?>
    <tr>
      <td><?= safe($r['registrationID']); ?></td>
      <td><?= safe($r['playerName']); ?></td>
      <td><?= safe($r['eventName']); ?></td>
      <td><?= safe($r['registrationDate']); ?></td>
      <td><?= $r['paid'] ? 'Yes' : 'No'; ?></td>
      <td><?= safe($r['role']); ?></td>
      <td><?= $r['needUniform'] ? 'Yes' : 'No'; ?></td>
      <td><?= $r['allowPhoto'] ? 'Yes' : 'No'; ?></td>
      <td><?= safe($r['colorPref']); ?></td>
    </tr>
    <?php endforeach; ?>
  </table>

  <h3 style="text-align:center; margin-top:20px;">Raw JSON</h3>
  <pre style="max-width:900px; margin:10px auto; padding:10px; border:1px solid #ccc; overflow:auto;">
<?= safe(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)); ?>
  </pre>
<?php endif; ?>

<p style="text-align:center; margin-top:20px;">Team: <strong>GamePlan</strong> | 
<a href="https://beeskow.csp-server-class.org/GamePlan/">https://beeskow.csp-server-class.org/GamePlan/</a></p>
</main>

<footer><p>&copy; 2025 Bryce Beeskow | CSC235 Term Project</p></footer>
</body>
</html>
