<?php
/*
  File: createStoredProcedures.php
  Purpose: Create stored procedures for GamePlan (Week 5)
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
if ($mysqli->connect_errno) {
    die("Connection failed: " . $mysqli->connect_error);
}

echo "<h2>Connected to DB {$dbName}</h2>";

// Ensure Registrations table has necessary columns
$colsToAdd = [
    'role VARCHAR(20) DEFAULT \'\'',
    'needUniform TINYINT(1) DEFAULT 0',
    'allowPhoto TINYINT(1) DEFAULT 0',
    'colorPref VARCHAR(7) DEFAULT \'\''
];

foreach ($colsToAdd as $definition) {
    $parts = preg_split('/\s+/', trim($definition));
    $col = $parts[0];

    $checkSql = "SELECT COUNT(*) AS cnt FROM information_schema.COLUMNS
                 WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'Registrations' AND COLUMN_NAME = ?";
    $stmt = $mysqli->prepare($checkSql);
    $stmt->bind_param('ss', $dbName, $col);
    $stmt->execute();
    $rs = $stmt->get_result();
    $row = $rs->fetch_assoc();
    $stmt->close();

    if ((int)$row['cnt'] === 0) {
        $alter = "ALTER TABLE Registrations ADD COLUMN $definition";
        if (!$mysqli->query($alter)) {
            echo "<p style='color:red;'>Failed to add column $col: " . htmlentities($mysqli->error) . "</p>";
        } else {
            echo "<p>Added column $col</p>";
        }
    } else {
        echo "<p>Column $col already exists</p>";
    }
}

// Drop existing procedures if present
$dropSql = "
DROP PROCEDURE IF EXISTS spAddRegistration;
DROP PROCEDURE IF EXISTS spGetRegistrations;
DROP PROCEDURE IF EXISTS spGetRegistrationsByPlayer;
";

if (! $mysqli->multi_query($dropSql)) {
    echo "<p style='color:red;'>Warning: could not drop procedures: " . htmlentities($mysqli->error) . "</p>";
} else {
    while ($mysqli->more_results() && $mysqli->next_result()) { /* flush */ }
    echo "<p>Dropped existing procedures (if any).</p>";
}

// Define procedures (no DELIMITER tokens)
$create_spAddRegistration = "
CREATE PROCEDURE spAddRegistration (
  IN p_playerID INT,
  IN p_eventID INT,
  IN p_regDate DATE,
  IN p_paid TINYINT,
  IN p_role VARCHAR(20),
  IN p_needUniform TINYINT,
  IN p_allowPhoto TINYINT,
  IN p_colorPref VARCHAR(7)
)
BEGIN
  INSERT INTO Registrations
    (playerID, eventID, registrationDate, paid, role, needUniform, allowPhoto, colorPref)
  VALUES
    (p_playerID, p_eventID, p_regDate, p_paid, p_role, p_needUniform, p_allowPhoto, p_colorPref);
END;
";

$create_spGetRegistrations = "
CREATE PROCEDURE spGetRegistrations()
BEGIN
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
  ORDER BY r.registrationDate DESC;
END;
";

$create_spGetRegistrationsByPlayer = "
CREATE PROCEDURE spGetRegistrationsByPlayer (IN p_name VARCHAR(100))
BEGIN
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
  WHERE CONCAT(p.firstName, ' ', p.lastName) LIKE p_name
  ORDER BY r.registrationDate DESC;
END;
";

$allCreates = $create_spAddRegistration . "\n" . $create_spGetRegistrations . "\n" . $create_spGetRegistrationsByPlayer;
if (! $mysqli->multi_query($allCreates)) {
    echo "<p style='color:red;'>Error creating procedures: " . htmlentities($mysqli->error) . "</p>";
} else {
    // consume results
    do {
        if ($res = $mysqli->store_result()) {
            $res->free();
        }
    } while ($mysqli->more_results() && $mysqli->next_result());
    echo "<h3>Stored procedures created. Verify with phpMyAdmin.</h3>";
}

echo "<p><a href='showProcedure.php'>Open Procedure Demo</a></p>";
$mysqli->close();
?>