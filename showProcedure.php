<?php
/*
  File: showProcedure.php
  Purpose: Demonstrate stored procedures + security examples (Week 5)
  Author: Bryce Beeskow
*/

//$dbHost = 'localhost';
//$dbUser = 'u431967787_wmlcjYyNA_gpdbuser';
//$dbPass = 'GamePlan25!!';
//$dbName = 'u431967787_wmlcjYyNA_GamePlanDB';

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = 'mysql';
$dbName = 'GamePlan';

$mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($mysqli->connect_errno) die("DB connect failed: " . $mysqli->connect_error);

// Safe output helper
function safe($s) { return htmlentities($s, ENT_QUOTES, 'UTF-8'); }

// If a player filter is provided via GET, decode and use it
$filterNameRaw = $_GET['player'] ?? '';
$filterName = '';
if ($filterNameRaw !== '') {
    $decoded = urldecode($filterNameRaw);
    // Use mysqli_real_escape_string before using in SQL contexts
    $escaped = $mysqli->real_escape_string($decoded);
    $filterName = '%' . $escaped . '%';
}

// If using the "by player" filter, call spGetRegistrationsByPlayer with a prepared CALL
$results = [];
if ($filterName !== '') {
    // Prepared statement calling stored procedure with parameter
    $stmt = $mysqli->prepare("CALL spGetRegistrationsByPlayer(?)");
    if ($stmt === false) {
        die("Prepare failed: " . safe($mysqli->error));
    }
    $stmt->bind_param('s', $filterName);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res) {
        while ($row = $res->fetch_assoc()) $results[] = $row;
        $res->free();
    }
    // clear multi-results for procedures
    while ($mysqli->more_results() && $mysqli->next_result()) { }
    $stmt->close();
} else {
    if ($res = $mysqli->query("CALL spGetRegistrations()")) {
        while ($row = $res->fetch_assoc()) $results[] = $row;
        $res->free();
    }
    while ($mysqli->more_results() && $mysqli->next_result()) { }
}

// Also fetch a list of players to produce the urlencode links
$players = [];
if ($res = $mysqli->query("SELECT playerID, CONCAT(firstName,' ',lastName) AS name FROM Players ORDER BY lastName, firstName")) {
    while ($r = $res->fetch_assoc()) $players[] = $r;
    $res->free();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Procedure Demo - GamePlan</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header><h1>Stored Procedure Demo</h1></header>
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

<main>
  <section>
    <h2>Demo: All Registrations (via <code>spGetRegistrations</code>)</h2>
    <p>This table is produced by calling the stored procedure <code>spGetRegistrations()</code>.</p>

    <?php if (count($results) === 0): ?>
      <p>No registrations found.</p>
    <?php else: ?>
      <table border="1" cellpadding="6" cellspacing="0" style="margin:0 auto;">
        <tr>
          <th>ID</th><th>Player</th><th>Event</th><th>Date</th><th>Paid</th><th>Role</th><th>Uniform</th><th>Photos</th><th>Color</th>
        </tr>
        <?php foreach($results as $r): ?>
          <tr>
            <td><?= safe($r['registrationID']) ?></td>
            <td><?= safe($r['playerName']) ?></td>
            <td><?= safe($r['eventName']) ?></td>
            <td><?= safe($r['registrationDate']) ?></td>
            <td><?= $r['paid'] ? 'Yes' : 'No' ?></td>
            <td><?= safe($r['role']) ?></td>
            <td><?= $r['needUniform'] ? 'Yes' : 'No' ?></td>
            <td><?= $r['allowPhoto'] ? 'Yes' : 'No' ?></td>
            <td><?= safe($r['colorPref']) ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php endif; ?>
  </section>

  <section style="margin-top:20px;">
    <h2>Demo: Filter by Player (urlencode/urldecode + prepared CALL)</h2>
    <p>Click a player link below to pass the name via URL using <code>urlencode()</code>. The demo page decodes with <code>urldecode()</code> and safely uses <code>mysqli_real_escape_string()</code> before searching via a prepared <code>CALL spGetRegistrationsByPlayer(?)</code>.</p>
    <p>Players:</p>
    <ul>
      <?php foreach ($players as $p): 
         $encoded = urlencode($p['name']); ?>
        <li>
          <a href="showProcedure.php?player=<?= $encoded ?>"><?= safe($p['name']) ?></a>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>

  <section style="margin-top:20px;">
    <h2>Stored Procedure Screenshot (phpMyAdmin)</h2>
    <?php if (file_exists('graphics/sp_screenshot.png')): ?>
      <a href="graphics/sp_screenshot.png" target="_blank">
        <img src="graphics/sp_screenshot.png" alt="Stored procedure screenshot" width="500" style="border:1px solid #ccc;border-radius:4px;">
      </a>
    <?php else: ?>
      <p style="color:darkred;">No screenshot found. Take a screenshot of the stored procedure edit screen in phpMyAdmin and save it as <code>graphics/sp_screenshot.png</code>.</p>
    <?php endif; ?>
  </section>

</main>

<footer><p>&copy; 2025 Bryce Beeskow | CSC235 Term Project</p></footer>
</body>
</html>
