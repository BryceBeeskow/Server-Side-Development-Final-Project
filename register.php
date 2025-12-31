<?php
/* 
 File: register.php
 Purpose: User-facing registration form for GamePlan 
 Author: Bryce Beeskow
 Date: 11/20/2025
 Note: Form posts to processRegistration.php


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
if ($mysqli->connect_errno) {
    die("DB connect failed: " . $mysqli->connect_error);
}

// Fetch players
$players = [];
if ($res = $mysqli->query("SELECT playerID, CONCAT(firstName,' ',lastName) AS name FROM Players ORDER BY lastName, firstName")) {
    while ($row = $res->fetch_assoc()) $players[] = $row;
    $res->free();
}

// Fetch events
$events = [];
if ($res = $mysqli->query("SELECT eventID, eventName, eventDate FROM Events ORDER BY eventDate")) {
    while ($row = $res->fetch_assoc()) $events[] = $row;
    $res->free();
}

// Fetch registrations for display under the form
$registrations = [];
$sqlReg = "SELECT r.registrationID, p.firstName, p.lastName, e.eventName, r.registrationDate, r.paid
           FROM Registrations r
           JOIN Players p ON r.playerID = p.playerID
           JOIN Events e ON r.eventID = e.eventID
           ORDER BY r.registrationDate DESC";
if ($res = $mysqli->query($sqlReg)) {
    while ($row = $res->fetch_assoc()) $registrations[] = $row;
    $res->free();
}

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>GamePlan - Register for Event</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header><h1>Register for an Event</h1></header>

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
    <form id="frmRegister" name="frmRegister" method="post" action="processRegistration.php">
      <!-- Player selection (dropdown) -->
      <fieldset>
        <legend>Player Info</legend>

        <label for="lstPlayer">Player (choose existing):</label>
        <select id="lstPlayer" name="lstPlayer" >
          <option value="">-- select player --</option>
          <?php foreach($players as $p): ?>
            <option value="<?= htmlspecialchars($p['playerID']) ?>"><?= htmlspecialchars($p['name']) ?></option>
          <?php endforeach; ?>
        </select>
        <br><br>

        <label for="txtNewFirst">Or add new player - First name:</label>
        <input type="text" id="txtNewFirst" name="txtNewFirst" value="" placeholder="First name">
        <label for="txtNewLast">Last name:</label>
        <input type="text" id="txtNewLast" name="txtNewLast" value="" placeholder="Last name">
        <br><br>

        <label for="txtEmail">Email:</label>
        <input type="email" id="txtEmail" name="txtEmail" value="" placeholder="you@example.com" required>

        <label for="txtPhone">Phone:</label>
        <input type="text" id="txtPhone" name="txtPhone" value="" placeholder="123-456-7890">
      </fieldset>

      <!-- Event selection (dropdown) -->
      <fieldset>
        <legend>Event Selection</legend>
        <label for="lstEvent">Event:</label>
        <select id="lstEvent" name="lstEvent" required>
          <option value="">-- select event --</option>
          <?php foreach($events as $e): ?>
            <option value="<?= htmlspecialchars($e['eventID']) ?>"><?= htmlspecialchars($e['eventName'] . ' (' . $e['eventDate'] . ')') ?></option>
          <?php endforeach; ?>
        </select>

        <br><br>
        <label for="dtRegDate">Registration Date:</label>
        <input type="date" id="dtRegDate" name="dtRegDate" value="">
      </fieldset>

      <!-- Role (radio buttons) -->
      <fieldset>
        <legend>Role</legend>

        <!-- hidden default (unique id) -->
        <input type="hidden" id="optRoleDefault" name="optRole" value="">

        <input type="radio" id="optRolePlayer" name="optRole" value="player">
        <label for="optRolePlayer">Player</label>

        <input type="radio" id="optRoleCoach" name="optRole" value="coach">
        <label for="optRoleCoach">Coach</label>

        <input type="radio" id="optRoleOther" name="optRole" value="other">
        <label for="optRoleOther">Other</label>
      </fieldset>

      <!-- Preferences (checkboxes) -->
      <fieldset>
        <legend>Preferences</legend>

        <!-- hidden default (unique id) -->
        <input type="hidden" id="chkUniformDefault" name="chkUniform" value="">

        <input type="checkbox" id="chkUniform" name="chkUniform" value="yes">
        <label for="chkUniform">Need uniform</label>

        <input type="checkbox" id="chkPhoto" name="chkPhoto" value="yes">
        <label for="chkPhoto">Allow photos</label>

        <br><br>
        <label for="clrShirt">Shirt color preference:</label>
        <input type="color" id="clrShirt" name="clrShirt" value="">
      </fieldset>

      <br>
      <button type="submit" id="btnSubmit" name="btnSubmit">Submit Registration</button>
    </form>

    <!-- Registrations preview centered below form -->
    <section style="margin-top:30px;">
      <h2 style="text-align:center;">Recent Registrations</h2>
      <?php if (count($registrations) === 0): ?>
        <p style="text-align:center;">No registrations yet.</p>
      <?php else: ?>
      <table border="1" cellpadding="6" cellspacing="0" style="margin:0 auto;">
        <tr>
          <th>ID</th>
          <th>Player</th>
          <th>Event</th>
          <th>Date</th>
          <th>Paid</th>
        </tr>
        <?php foreach($registrations as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['registrationID']) ?></td>
            <td><?= htmlspecialchars($r['firstName'] . ' ' . $r['lastName']) ?></td>
            <td><?= htmlspecialchars($r['eventName']) ?></td>
            <td><?= htmlspecialchars($r['registrationDate']) ?></td>
            <td><?= $r['paid'] ? 'Yes' : 'No' ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
      <?php endif; ?>
    </section>

  </main>

  <footer>
    <p>&copy; 2025 Bryce Beeskow | CSC235 Term Project</p>
  </footer>
</body>
</html>
