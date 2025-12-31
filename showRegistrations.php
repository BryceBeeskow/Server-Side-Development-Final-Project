<?php
//$dbHost = 'localhost';
//$dbUser = 'u431967787_wmlcjYyNA_gpdbuser';
//$dbPass = 'GamePlan25!!';
//$dbName = 'u431967787_wmlcjYyNA_GamePlanDB';



$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = 'mysql';
$dbName = 'GamePlan';

$mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($mysqli->connect_errno) die('DB connect failed');

$sql = "SELECT r.registrationID, CONCAT(p.firstName,' ',p.lastName) AS playerName, e.eventName, r.registrationDate, r.paid
        FROM Registrations r
        JOIN Players p ON r.playerID = p.playerID
        JOIN Events e ON r.eventID = e.eventID
        ORDER BY r.registrationDate DESC";
$res = $mysqli->query($sql);
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Registrations</title>
<link rel="stylesheet" href="style.css">


<nav>
  <a href="index.html">Home</a> |
  <a href="readMe.html" target="_blank">Project ReadMe</a> |
  <a href="register.php" target="_blank">Register</a> |
  <a href="showRegistrations.php" target="_blank">View Registrations</a> |
  <a href="createStoredProcedures.php">Create Stored Procedures</a> |
  <a href="showProcedure.php">Show Procedures</a> |
  <a href="processRegistration.php">Process Registration</a> |
  <a href="showJSONData.php">Show JSON Data</a> 
</nav>

</head>
<body>
<h1 style="text-align:center;">Registrations</h1>

<table border="1" cellpadding="6" cellspacing="0" style="margin:0 auto;">
<tr><th>ID</th><th>Player</th><th>Event</th><th>Date</th><th>Paid</th></tr>
<?php if ($res && $res->num_rows): while($r = $res->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($r['registrationID']) ?></td>
<td><?= htmlspecialchars($r['playerName']) ?></td>
<td><?= htmlspecialchars($r['eventName']) ?></td>
<td><?= htmlspecialchars($r['registrationDate']) ?></td>
<td><?= $r['paid'] ? 'Yes' : 'No' ?></td>
</tr>
<?php endwhile; else: ?>
<tr><td colspan="5">No registrations found.</td></tr>
<?php endif; ?>
</table>
</body>
</html>
<?php $mysqli->close(); ?>
